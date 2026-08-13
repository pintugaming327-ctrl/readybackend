<?php

namespace App\Aicc\Services;

use App\Aicc\Enums\AiccErrorCode;
use App\Aicc\Enums\AiccRequestType;
use App\Aicc\Models\AiccComment;
use App\Aicc\Models\AiccHacpSession;
use App\Aicc\Requests\AiccFormRequest;
use App\Models\Certificate;
use App\Models\ChapterStudent;
use App\Models\Course;
use App\Models\CourseTimeline;
use App\Models\Lesson;
use App\Models\Test;
use Exception;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AiccHacpService
{
    public function processRequest(AiccFormRequest $request)
    {
        switch (trim(strtolower($request->command))) {
            case AiccRequestType::GetParam->value:
                return $this->getParam($request->session_id);
                break;
            case AiccRequestType::PutParam->value:
                return $this->putParam(aiccData: $request->aicc_data, sessionId: $request->session_id);
                break;
            case AiccRequestType::PutComments->value:
                return $this->putComments(aiccData: $request->aicc_data, sessionId: $request->session_id);
                break;
            case AiccRequestType::PutObjectives->value:
                return $this->putObjectives();
                break;
            case AiccRequestType::PutPath->value:
                return $this->putPath();
                break;
            case AiccRequestType::PutInteractions->value:
                return $this->putInteractions();
                break;
            case AiccRequestType::PutPerformance->value:
                return $this->putPerformance();
                break;
            case AiccRequestType::ExitAu->value:
                return $this->exitAu(sessionId: $request->session_id);
                break;

            default:
                abort(404);
                break;
        }
    }

    public static function parseCmiCsvFormat(string $string): array
    {
        $array = str_getcsv($string, "\r");
        $headers =  str_getcsv(array_shift($array));
        if ($headers) {
            $returnArray = array();

            foreach ($array as $valueCsv) {

                $valueArray = str_getcsv($valueCsv);
                $insertValue = array();
                foreach ($headers as $key => $value) {
                    $insertValue[trim(strtolower($value))] = trim($valueArray[$key]) ?? '';
                }
                $returnArray[] = $insertValue;
            }

            return $returnArray;
        } else {
            throw new Exception("Invalid Data Provided, Require CMIFormatCSV");
        }
    }

    public static function parseCmiCsvFormatHorizontal(string $string): array
    {
        $array = str_getcsv($string, "\r");
        $headers =  str_getcsv(array_shift($array));
        if ($headers) {
            $returnArray = array();

            foreach ($array as $valueCsv) {

                $valueArray = str_getcsv($valueCsv);
                $insertValue = array();
                foreach ($headers as $key => $value) {
                    $insertValue[trim(strtolower($value))][] = trim($valueArray[$key]) ?? '';
                }
                $returnArray[] = $insertValue;
            }

            return $returnArray;
        } else {
            throw new Exception("Invalid Data Provided, Require CMIFormatCSV");
        }
    }

    /**
     * Convert CMI Associative array to Plain Text Ini Format as per AICC Standards
     * @param array $array
     * @return string Aicc Response
     */
    public static function cmiArrayToResponseText(array $array): string
    {
     
        $responseText = "";
        foreach ($array as $key => $value) {
            if(is_array($value)){
                $responseText .= "$key=";
                foreach($value as $index => $parameter)
                {
                    //Ini type groups
                    if(is_array($parameter)){
                        $responseText .= "$index\r\n";
                        foreach($parameter as $name => $attribute)
                        {
                            $responseText .= "$name=$attribute\r\n";
                        }

                    }else{
                        // Free form groups
                        $responseText .= "$index$parameter\r\n";
                    }
                }
            } else {
                //add errors and other to response
                $responseText .=  "$key=$value\r\n";
            }

        }

        return $responseText;
    }

    /**
     * Convert AICC Data Plain Text to associative array
     * @param string $aiccData
     */
    public static function cmiIniToCmiArray(string $aiccData, array $exceptions = ['[core_vendor]', '[core_lesson]', '[comments]']): array
    {
        $array = array();

        /**
         * Trying different separators as some AU's send linux based separators, some send windows based separator and some may send whitespace.
         */
         $explodedArray = explode(string: trim($aiccData), separator: "\r\n");
        if(count($explodedArray) == 1){
            $explodedArray= explode(string: trim($aiccData), separator: "\n");
        }
        if(count($explodedArray) == 1){
            $explodedArray = preg_split('/\s+/', trim($aiccData));
        }
        $explodedArray = array_map(function ($item) {
            return trim($item);
        }, $explodedArray);
        /**
         * Gather Sections
         */
        $sections = array();
        foreach ($explodedArray as $index => $element) {
            if ((trim($element)[0] ?? '') == '[') {
                $sections[strtolower($element)] = $index;
            }
        }
        /**
         * Create Associative array
         */
        foreach ($sections as $section => $index) {
            $nextIndex = next($sections) ?? false;
            $finalIndex = $nextIndex ? $nextIndex : count($explodedArray) - 1;
            $flag = $index + 1;
            if (in_array($section, $exceptions)) {
                $array[$section] = $explodedArray[$flag] ?? '';
                continue;
            } else {
                while ($flag <= $finalIndex && (trim($explodedArray[$flag])[0] ?? '') != '[') {
                    $explodedValue = explode('=', $explodedArray[$flag]);
                    if (!empty($explodedValue[0])) {
                        $array[$section][strtolower($explodedValue[0])] = $explodedValue[1] ?? '';
                    }
                    $flag++;
                }
            }
        }

        return $array;
    }

    private function parseCommentsToCMIComments(AiccHacpSession $session): string
    {
        $output = "";
        $index = 1;
        $session->load('comments');

        foreach ($session->comments as $comment) {
            $output .= "<$index>" . ($comment->location ? "<L.$comment->location>" : "") . $comment->comments . "<e.$index>";
            $index++;
        }
        return $output;
    }

    private function getParam(string $sessionId): string
    {
        $aiccSession = AiccHacpSession::where('session_id', $sessionId)->first();
        // Core
        $core['error'] = AiccErrorCode::Successfull->value;
        $core['error_text'] = AiccErrorCode::Successfull->errorText();
        $core['version'] = "4.0";
        $core['aicc_data']['[Core]'] = array();
        $core['aicc_data']['[Core]']['student_id'] = $aiccSession->user->email;
        $core['aicc_data']['[Core]']['student_name'] = $aiccSession->user->cmiStudentName;
        $core['aicc_data']['[Core]']['lesson_location'] = $aiccSession->lesson_location ?? '';
        $core['aicc_data']['[Core]']['credit'] = $aiccSession->lesson->scrom_test ? 'c' : 'n';
        $core['aicc_data']['[Core]']['lesson_status'] = $aiccSession->lesson_status ?? 'not attempted,ab-initio';
        $core['aicc_data']['[Core]']['score'] = $aiccSession->score;
        $core['aicc_data']['[Core]']['time'] = $aiccSession->time;
        $core['aicc_data']['[Core]']['lesson_mode'] = $aiccSession->lesson_mode;
        // Suspend Data
        $core['aicc_data']['[Core_Lesson]'] = $aiccSession->core_lesson ?? '';
        // Launch Data
        $core['aicc_data']['[Core_Vendor]'] = $aiccSession->core_vendor ?? '';

        $core['aicc_data']['[Comments]'] = $this->parseCommentsToCMIComments($aiccSession);
        // Log::info('Aicc Service Response: ' . print_r($core, true));
        
        // session start track
        $aiccSession->update(['session_status' => 1]);
        
        return self::cmiArrayToResponseText($core);
    }

    private function putParam(string $aiccData, string $sessionId)
    {
       // Log::info('Put Paramenter Service Response: ' . $aiccData);
        
        $cmi_array = self::cmiIniToCmiArray($aiccData);

        $validator = Validator::make($cmi_array, [
            '[core]' => 'required',
            '[core].lesson_location' => 'nullable|string',
            '[core].lesson_status' => 'required|string',
            '[core].score' => 'nullable|string',
            '[core].time' => ['required',"string"],
            // '[core].time' => ['required',"string","regex:/^(\d{1,4}:[0-5]\d:[0-5]\d)$/"],
            '[core_lesson]' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json(['errors' => $validator->errors()], 422));
        }
        
        $updateArr = [
            'lesson_location' => $cmi_array['[core]']['lesson_location'] ?? '',
            'lesson_status' => $cmi_array['[core]']['lesson_status'] ?? '',
            'score' => $cmi_array['[core]']['score'] ?? '',
            'time' => $cmi_array['[core]']['time'] ?? '0000:00:00',
        ];

        if(isset($cmi_array['[core_lesson]']))
        {
            $updateArr['core_lesson'] = $cmi_array['[core_lesson]'];
        }

        $aiccSession = AiccHacpSession::where('session_id', $sessionId)->first();

        $aiccSession->update($updateArr);

		
        if(isset($cmi_array['[core]']['score']) && !empty($cmi_array['[core]']['score']))
        {
            $lesson = $aiccSession->lesson;
            $lesson->load('course');
            self::updateProgressToLMS($lesson,$aiccSession);
            self::generateCertificate($lesson->course, $aiccSession);

        }elseif(empty($cmi_array['[core]']['score'])){
				$lesson = $aiccSession->lesson;
				$lesson->load('course');
		self::updateProgressToLMS($lesson,$aiccSession);
	}
		
   // Log::info(' Put parameter Aicc Service Response: ' . print_r($cmi_array, true));
        return "error=" . AiccErrorCode::Successfull->value . " error_text=" . AiccErrorCode::Successfull->errorText();
    }

    private function putComments(string $aiccData, string $sessionId)
    {
        $aiccSession = AiccHacpSession::where('session_id', $sessionId)->first();
        $array = self::parseCmiCsvFormat(string: $aiccData);


        DB::transaction(function () use ($array, $aiccSession) {
            foreach ($array as $comment) {
                AiccComment::updateOrCreate(
                    [
                        'location' => $comment['location'],
                        'aicc_hacp_sessions_id' => $aiccSession->session_id,
                    ],
                    ['comments' => $comment['comment'], 'date' => $comment['date'], 'time' => $comment['time']]
                );
            }
        });

        return "error=" . AiccErrorCode::Successfull->value . " error_text=" . AiccErrorCode::Successfull->errorText();
    }

    private function putObjectives()
    {
    }

    private function putPath()
    {
    }

    private function putInteractions()
    {
    }

    private function putPerformance()
    {
    }

    private function exitAu(string $sessionId)
    {
        $aiccSession = AiccHacpSession::where('session_id', $sessionId)->first();
        // Log::info('After Exists Aicc Service Response: ' . print_r($aiccSession, true));
        // Add any hook here if it is required 
        $aiccSession->update(['session_status' => 0]);
        $lesson = $aiccSession->lesson;
        $lesson->load('course');
        self::updateProgressToLMS($lesson, $aiccSession);
        self::generateCertificate($lesson->course, $aiccSession);
        return "error=" . AiccErrorCode::Successfull->value . " error_text=" . AiccErrorCode::Successfull->errorText();
    }

    private static function updateProgressToLMS(Lesson $lesson, AiccHacpSession $session)
    {
        $comparisonArray = ['model_type' => Lesson::class, 'model_id' => $lesson->id, 'user_id' => $session->user_id];
        $insertionArray = ['course_id' => $lesson->course->id, 'c_status' => 1];
        // If user has scored more than passing marks in a test based lesson then update chapter student
		       
        if($lesson->lesson_score && $lesson->scrom_test) {
            $score = $session->score ?? '0';
            $score = explode(',',$score)[0];
            if ($lesson->lesson_score > $score) {
                $insertionArray = ['course_id' => $lesson->course->id, 'c_status' => 0];
		
            }
            // date 09-12-2024 ujjwal
            if ($session->lesson_status == 'Completed') {
                $insertionArray = ['course_id' => $lesson->course->id, 'c_status' => 1];
		
            }

        }
		
       $update_staus= ChapterStudent::updateOrCreate($comparisonArray,$insertionArray)->toSql();
    // dd($update_staus,$score,$lesson->lesson_score,$insertionArray);

    }

    private static function generateCertificate(Course $course, AiccHacpSession $session)
    {
        $completedLessons = ChapterStudent::where('course_id', $course->id)->where('user_id', $session->user_id)->where('c_status', 1)->pluck('model_type','model_id');

        $totalLessons = CourseTimeline::where('course_id', $course->id)->whereHasMorph( 'model', [ Lesson::class, Test::class ],function(Builder $query){
            $query->where('published',1);
        })->pluck('model_type','model_id');
        // compare and check completion status
        foreach($totalLessons as $model_id => $model_type)
        {
            if(isset($completedLessons[$model_id]))
            {   
                //continue checking if the model type is App/Model/Lesson or AppModalsScorm
                if($completedLessons[$model_id] == $model_type || $completedLessons[$model_id] == 'AppModalsScorm' ){
                    continue;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }
        Certificate::updateOrCreate(['user_id' => $session->user_id, 'course_id' => $course->id],['status' => 1]);    
    }
}
