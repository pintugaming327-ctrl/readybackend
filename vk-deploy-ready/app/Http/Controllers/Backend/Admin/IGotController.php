<?php

namespace App\Http\Controllers\Backend\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\IGOTcourse;
use App\Models\IGOTcourseCompilation;
use App\Models\IGOTuser;
use App\Models\Userdetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class IGotController extends Controller
{


    public function index()
    {
        return view('backend.igot.igot-user-sync');
    }
    

// *********** Upload CSV **********

    public function storeCSV(Request $request) {
        $csvFile = $request->file('file');

        if($csvFile == ''){
            return array('type' => 'warning', 'msg' => 'Please choose file.');
        }
        
        $records = CsvController::csv_to_array($csvFile);
      
        if (empty($records)) {
            return array('type' => 'warning', 'msg' => 'CSV file is empty.');
        }

        $headarr = array();
        $delimiter = ',';

        if (($handle = fopen($csvFile, 'r')) !== FALSE) {
            $c = 0;
            while (($row1 = fgetcsv($handle, 10000, $delimiter)) !== FALSE) {
                $headarr = $row1;
                $c++;
                if ($c >= 1) {
                    break;
                }
            }
            fclose($handle);
        }

        // Check Header Array Value
        $checkArray = ['Emp Code', 'User Id'];

        // Check if there are no differences between the two arrays
        $differences = array_diff($checkArray, $headarr);

        if (empty($differences)) {

        } else {
            return array('type' => 'warning', 'msg' => 'Values do not exist in the header: ' . implode(', ', $differences).'. Please download the sample CSV file.');
        }

        $row = 1;
        $count = 0;
        $emp_code = $user_id = '';
        foreach ($records as $cnt => $head) {
            $row++;
            $count++;
            foreach ($head as $a => $b) {
                if ($headarr[$a] == 'Emp Code') {
                    $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                } 

                if ($headarr[$a] == 'User Id') {
                    $user_id = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }

            } // End Foreach

            // Validation
            $userDetails = Userdetail::UserDetailsAll($emp_code);
            if ($emp_code == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter Emp Code on row ' . $row);
            } else if(!is_numeric($emp_code)) {
                return array('type' => 'warning', 'msg' => 'Please enter only Numeric value for Emp Code on row : ' . $row);
            } else if($userDetails == null){
                return array('type' => 'warning', 'msg' => 'The employee code is not valid on row : ' . $row);
            }

            if ($user_id == '') {
                return array('type' => 'warning', 'msg' => 'Please Enter User Id on row ' . $row);
            } 

        } // End Foreach


            
        $row = 1;
        $count = 0;
        $user_id = $emp_code = '';
        foreach ($records as $cnt => $head) {
            $row++;
            $count++;
            foreach ($head as $a => $b) {
                if ($headarr[$a] == 'Emp Code') {
                    $emp_code = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }

                if ($headarr[$a] == 'User Id') {
                    $user_id = isset($records[$cnt][$a]) ? trim($records[$cnt][$a]) : '';
                }

            } // End Foreach

            $data = array("user_id" => $user_id, "emp_code" => $emp_code);

            $checkData = IGOTuser::where($data)->get();

            if(count($checkData) > 0){
                return array('type' => 'warning', 'msg' => 'Duplicate entry on row ' . $row);
            }
            // START Insertion
            $insertData = IGOTuser::insert($data);

        } // End Foreach

        if(count($records) == $count){
            return array('type' => 'success', 'msg' => 'Data Sync successfully ');
        }
    }




public function storeTempCSV(Request $request) {
    $csvFile = $request->file('file');

    if (!$csvFile) {
        return ['type' => 'warning', 'msg' => 'Please choose file.'];
    }

    // Convert CSV file to array (assuming this method returns a 2D array)
    $records = CsvController::csv_to_array($csvFile);

    if (empty($records)) {
        return ['type' => 'warning', 'msg' => 'CSV file is empty.'];
    }

    $headarr = [];
    $delimiter = ',';

    // Read header row and convert encoding safely
    if (($handle = fopen($csvFile, 'r')) !== FALSE) {
        $c = 0;
        while (($row1 = fgetcsv($handle, 30000, $delimiter)) !== FALSE) {
            foreach ($row1 as &$cell) {
                $encoding = mb_detect_encoding($cell, ['UTF-8', 'Windows-1252', 'ISO-8859-1'], true);
                if ($encoding) {
                    $cell = mb_convert_encoding($cell, 'UTF-8', $encoding);
                } else {
                    $cell = mb_convert_encoding($cell, 'UTF-8', 'UTF-8');
                }
            }
            $headarr = $row1;
            $c++;
            if ($c >= 1) {
                break;
            }
        }
        fclose($handle);
    }

    $checkArray = ['Course Id','Course Name','Provider Name'];
    $differences = array_diff($checkArray, $headarr);
    if (!empty($differences)) {
        return ['type' => 'warning', 'msg' => 'Values do not exist in the header: ' . implode(', ', $differences) . '. Please download the sample CSV file.'];
    }

    $row = 1;
    $count = 0;

    foreach ($records as $cnt => $head) {
        $row++;
        $count++;

        foreach ($head as &$cell) {
            $encoding = mb_detect_encoding($cell, ['UTF-8', 'Windows-1252', 'ISO-8859-1'], true);
            if ($encoding) {
                $cell = mb_convert_encoding($cell, 'UTF-8', $encoding);
            } else {
                $cell = mb_convert_encoding($cell, 'UTF-8', 'UTF-8');
            }
        }

        $course_id = $course_name = $provider_name = '';

        foreach ($head as $a => $b) {
            $header = $headarr[$a];

            if ($header == 'Course Id') {
                $course_id = trim($b);
            }

            if ($header == 'Course Name') {
                $course_name = trim($b);
            }

            if ($header == 'Provider Name') {
                $provider_name = trim($b);
            }
        }

        if (!$course_id) {
            continue; // skip if no course_id
        }

        // Check if course_id already exists
        $exists = IGOTcourse::where('course_id', $course_id)->exists();

        if ($exists) {
            continue; // skip duplicates
        }

        $data = [
            'course_id'=> $course_id,
            'course_name' => $course_name,
            'course_provider'=> $provider_name
        ];

        IGOTcourse::insert($data);
    }

    if (count($records) == $count) {
        return ['type' => 'success', 'msg' => 'Data Sync successfully'];
    }
}
    // End Import

public function fetchEnrolmentReport(Request $request)
{
    
    $startDate = now()->subYear()->startOfYear()->addMonths(3);
    $endDate = now()->startOfDay();

    ini_set('max_execution_time', 36000); // Extend execution time for long loops

    $chunkSize = 10; // Days per API call
    $totalRecords = 0;
    $samples = [];

    try {
        for ($chunkStart = $startDate->copy(); $chunkStart->lessThanOrEqualTo($endDate); $chunkStart->addDays($chunkSize + 1)) {
            $chunkEnd = $chunkStart->copy()->addDays($chunkSize);
            if ($chunkEnd->greaterThan($endDate)) {
                $chunkEnd = $endDate->copy();
            }
           
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'apikey' => 'NihQinlG049ZS2tfihLIPzb0QbxU8shgxAhyqvzekrgRWJnA',
            ])->timeout(9000)
              ->post('https://api.prod.karmayogibharat.net/kb-reporting/report/org/enrolment/0136080945439539207127', [
                  "isFullReportRequired" => false,
                  "start_date" => $chunkStart->format('Y-m-d'),
                  "end_date" => $chunkEnd->format('Y-m-d'),
                  "required_columns" => [
                      "user_id",
                      "mdo_id",
                      "full_name",
                      "content_id",
                      "content_name",
                      "content_type",
                      "enrolled_on",
                      "content_progress_percentage",
                      "certificate_generated"
                  ]
              ]);             
            if (!$response->successful()) {
                return response()->json([
                    'status' => 'error',
                    'message' => "API call failed for {$chunkStart->format('Y-m-d')} to {$chunkEnd->format('Y-m-d')} — Status: " . $response->status(),
                    'raw_response' => $response->body(),
                ], $response->status());
            }

            // Parse CSV
            $lines = explode("\n", trim($response->body()));
            if (count($lines) < 2) continue;

            $headers = str_getcsv(array_shift($lines), '|');
            
            foreach ($lines as $line) {
                
                if (trim($line) === '') continue;
                $values = str_getcsv($line, '|');
                $record = array_combine($headers, $values);
                if (!$record) continue;

                $totalRecords++;

                // Save first few samples for response
                if (count($samples) < 3) {
                    $samples[] = $record;
                }

                IGOTcourseCompilation::insert(
                    [
                        'user_id' => $record['user_id'],
                        'course_id' => $record['content_id'],
                    ],
                    [
                        'mdo_id' => $record['mdo_id'] ?? null,
                        'course_name' => $record['content_name'] ?? null,
                        'content_type' => $record['content_type'] ?? null,
                        'enrolled_on' => isset($record['enrolled_on']) ? Carbon::parse($record['enrolled_on'])->format('Y-m-d H:i:s') : null,
                        'content_progress_percentage' => $record['content_progress_percentage'] ?? null,
                        'certificate_generated' => $record['certificate_generated'] ?? null,
                    ]
                );
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data fetched and stored in 10-day chunks successfully.',
            'total_records' => $totalRecords,
            'sample_records' => $samples,
        ]);

    } catch (\Illuminate\Http\Client\RequestException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Request error: ' . $e->getMessage(),
        ], 504);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unexpected error: ' . $e->getMessage(),
        ], 500);
    }
}

public function fetchUserReport(Request $request)
{
    $startDate = now()->subYear()->startOfYear()->addMonths(9);
    $endDate = now()->startOfDay();

    ini_set('max_execution_time', 36000); // Extend PHP execution time
    
    try {
        // \Log::info("Calling API from {$startDate->toDateString()} to {$endDate->toDateString()}");

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'apikey' => 'NihQinlG049ZS2tfihLIPzb0QbxU8shgxAhyqvzekrgRWJnA',
        ])
        ->timeout(9000)
        ->retry(3, 5000)
        ->post('https://api.prod.karmayogibharat.net/kb-reporting/report/org/user/0136080945439539207127', [
            "isFullReportRequired" => false,
            "start_date" => $startDate->format('Y-m-d'),
            "end_date" => $endDate->format('Y-m-d'),
            "required_columns" => [
                "user_id",
                "mdo_id",
                "full_name",
                // "content_id",
                // "content_name",
                // "content_type",
                // "enrolled_on",
                // "content_progress_percentage",
                // "certificate_generated",
                "employee_id"
            ]
        ]);

        if (!$response->successful()) {
            \Log::warning("API call failed — Status: " . $response->status());
            return response()->json([
                'status' => 'error',
                'message' => 'API call failed with status: ' . $response->status()
            ], 500);
        }

        $lines = explode("\n", trim($response->body()));
        if (count($lines) < 2) {
            return response()->json([
                'status' => 'error',
                'message' => 'No data returned from API',
            ], 204);
        }

        // TRUNCATE the table before inserting new data
        IGOTuser::truncate();
        $headers = str_getcsv(array_shift($lines), '|');

        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $values = str_getcsv($line, '|');
            $record = array_combine($headers, $values);
            if (!$record) continue;
            $employee_id = $record['employee_id'];

            // Check if employee_id is 'None' or not a valid integer
            if ($employee_id === 'None' || !ctype_digit($employee_id)) {
                $employee_id = null;
            }

            IGOTuser::insert([
                'user_id' => $record['user_id'],
                'emp_code' => $employee_id,
                'mdo_id' => $record['mdo_id'],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data fetched and stored successfully.',
        ]);

    } catch (\Illuminate\Http\Client\RequestException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Request error: ' . $e->getMessage(),
        ], 504);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unexpected error: ' . $e->getMessage(),
        ], 500);
    }
}




}
