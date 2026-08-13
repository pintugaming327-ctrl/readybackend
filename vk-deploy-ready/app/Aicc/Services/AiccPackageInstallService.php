<?php

namespace App\Aicc\Services;

use App\Aicc\Dto\AiccCourseObjectDto;
use App\Aicc\Dto\AiccPackageDto;
use App\Aicc\Dto\AiccZipExtractDto;
use App\Aicc\Enums\AiccFileExtensions;
use App\Aicc\Models\AiccHacpAsignableUnit;
use App\Aicc\Models\AiccHacpContentDescriptor;
use App\Aicc\Models\AiccHacpCourseDescription;
use App\Aicc\Models\AiccHacpCourseStructure;
use App\Aicc\Models\AiccHacpObjectivesRelationship;
use App\Models\Lesson;
use DB;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Request;
use Storage;
use Zip;

class AiccPackageInstallService
{
    /**
     *  Verifies files using name extensions as aicc files do not follow a 
     *  Strict mime type to verify against.
     * 
     * @param array $filesArray Array of file names to be verified
     * @return bool 
     */
    public static function verifyMandatoryFiles(array $filesArray): bool
    {
        $mandatoryFiles = AiccFileExtensions::mandatoryFiles();

        $uploadedFilesDescriptions = array_map(function ($value) {
            return strtolower(substr($value, stripos($value, ".")));
        }, $filesArray);

        foreach ($mandatoryFiles as $file) {
            if (!in_array($file, $uploadedFilesDescriptions)) {
                return false;
            }
        }

        return true;
    }
    /**
     * Extract the uploaded aicc zip file
     * 
     * @param string $pathToFile path to the zip file
     * @return AiccZipExtractDto with relative path to the extracted folder and extracted file names
     */
    private static function extractZip(string $pathToFile, string $extractFolder): AiccZipExtractDto
    {
        
        $is_valid = Zip::check($pathToFile);
        
        if (!$is_valid) throw new Exception("Invalid path to file");

        $zip = Zip::open($pathToFile);
        $files = $zip->listfiles();
        
        $relativePath = "temp/$extractFolder";
        $path = Storage::disk('aicc_courses')->path($relativePath);
        self::verifyMandatoryFiles($files) ? $zip->extract($path) : throw new Exception("All mandatory files not present in the course package");
       
        $zip->close();

        return new AiccZipExtractDto($relativePath, collect($files));
    }
    /**
     * Parse the package files and load them into the database
     * 
     * @param $filesArray with properties files as array and location as path (string)
     * 
     */
    private static function parsePackageFiles(AiccZipExtractDto $filesArray): AiccCourseObjectDto
    {

        $files = $filesArray->files ?? throw new Exception("Unable to parse files properly");

        foreach ($files as $file) {
            $extension = strtolower(substr($file, stripos($file, ".")));
            switch ($extension) {
                case AiccFileExtensions::CourseDescription->value:
                    $courseDescription = Storage::disk('aicc_courses')->get("$filesArray->location/$file");
                    $courseDescription = AiccHacpService::cmiIniToCmiArray($courseDescription, ['[course_description]']);
                    break;
                case AiccFileExtensions::AssignableUnit->value:
                    $assignableUnit = Storage::disk('aicc_courses')->get("$filesArray->location/$file");
                    $assignableUnit = AiccHacpService::parseCmiCsvFormat($assignableUnit);
                    break;
                case AiccFileExtensions::Descriptor->value:
                    $descriptorFile = Storage::disk('aicc_courses')->get("$filesArray->location/$file");
                    $descriptorFile = AiccHacpService::parseCmiCsvFormat($descriptorFile);
                    break;
                case AiccFileExtensions::CourseStructure->value:
                    $courseStructure = Storage::disk('aicc_courses')->get("$filesArray->location/$file");
                    $courseStructure = AiccHacpService::parseCmiCsvFormatHorizontal($courseStructure);
                    break;
                case AiccFileExtensions::ObjectivesRelationship->value:
                    $objectivesRelationship = Storage::disk('aicc_courses')->get("$filesArray->location/$file");
                    $objectivesRelationship = AiccHacpService::parseCmiCsvFormatHorizontal($objectivesRelationship);
                    break;
                default:
                    # code...
                    break;
            }
        }

        $returnData = new AiccCourseObjectDto(courseDescription: $courseDescription, assignableUnit: $assignableUnit, descriptorFile: $descriptorFile, courseStructure: $courseStructure,objectivesRelationship: $objectivesRelationship ?? []);

        return $returnData;
    }

    public static function installPackage(AiccPackageDto $package)
    {
        /**
         * Move files to a temporary location
         */

        $filename = $package->zipFile->hashName();
        Storage::disk('aicc_courses')->putFileAs("/temp", $package->zipFile, "$filename");
        $path = Storage::disk('aicc_courses')->path("/temp/$filename");

        $extractDirectory = $package->lesson->lessoncode;
        $files = self::extractZip($path, $extractDirectory);
        $aiccCourseObject = self::parsePackageFiles($files);

        DB::transaction(function () use ($aiccCourseObject, $package) {

            $courseDescription = AiccHacpCourseDescription::updateOrCreate(['lesson_id' => $package->lesson->id, 'course_id' => $package->lesson->course_id], [
                'course_creator' => $aiccCourseObject->courseDescription['[course]']['course_creator'] ?? '',
                'course_system' => $aiccCourseObject->courseDescription['[course]']['course_system'] ?? '',
                'course_title' => $aiccCourseObject->courseDescription['[course]']['course_title'] ?? '',
                'level' => $aiccCourseObject->courseDescription['[course]']['level'] ?? '',
                'max_fields_cst' => $aiccCourseObject->courseDescription['[course]']['max_fields_cst'] ?? '',
                'max_fields_ort' => $aiccCourseObject->courseDescription['[course]']['max_fields_ort'] ?? null,
                'total_aus' => $aiccCourseObject->courseDescription['[course]']['total_aus'] ?? '',
                'total_blocks' => $aiccCourseObject->courseDescription['[course]']['total_blocks'] ?? '',
                'total_objectives' => $aiccCourseObject->courseDescription['[course]']['total_objectives'] ?? null,
                'total_complex_obj' => $aiccCourseObject->courseDescription['[course]']['total_complex_obj'] ?? null,
                'version' => $aiccCourseObject->courseDescription['[course]']['version'] ?? '',
                'max_normal' => $aiccCourseObject->courseDescription['[course_behavior]']['version'] ?? '',
                'course_description' => trim($aiccCourseObject->courseDescription['[course_description]']) ?? '',
            ]);
            /**
             * Delete previous if existing
             */
            $courseDescription->descriptor()->delete();
            $courseDescription->assignableUnits()->delete();
            $courseDescription->structure()->delete();
            $courseDescription->objectivesRelations()->delete();
            // $courseDescription->objectivesRelations()->delete();

            /**
             * Add Descriptor(s) .des
             */
            foreach ($aiccCourseObject->descriptorFile as $descriptor) {
                AiccHacpContentDescriptor::create(array_merge([ 'aicc_hacp_course_description_id' => $courseDescription->id ],$descriptor));
            }
            /**
             * Add AU(s) .au
             */
            foreach ($aiccCourseObject->assignableUnit as $assignableUnit) {
                AiccHacpAsignableUnit::create(array_merge([ 'aicc_hacp_course_description_id' => $courseDescription->id], $assignableUnit));
            }
            /**
             * Add Course Structure(s) .cst
             */
            foreach ($aiccCourseObject->courseStructure as $courseStructure) {
                foreach($courseStructure['member'] as $member) {
                    if(!empty($member)){
                        AiccHacpCourseStructure::create(array_merge([ 'aicc_hacp_course_description_id' => $courseDescription->id ], ['block' => $courseStructure['block'][0],'member' => $member ]));   
                    }
                }
            }
            /**
             * Add Objective Relationship(s) .ort
             */
            foreach ($aiccCourseObject->objectivesRelationship as $objectiveRelationship) {
                foreach($objectiveRelationship['member'] as $member) {
                    if(!empty($member)){
                        AiccHacpObjectivesRelationship::create(array_merge([ 'aicc_hacp_course_description_id' => $courseDescription->id ], ['course_element' => $objectiveRelationship['course_element'][0],'member' => $member ]));   
                    }
                }
            }
        });

        /**
         * Delete File
         */
        Storage::disk('aicc_courses')->deleteDirectory("/temp/$extractDirectory");
        Storage::disk('aicc_courses')->delete("/temp/$filename");
    }
}
