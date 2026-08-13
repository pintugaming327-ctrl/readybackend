<?php
namespace App\Http\Controllers\Backend\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DataTables;
use DB;

class CsvController extends Controller
{

    public static function csv_download($data) {
        header("Content-type: text/csv");
        header("Content-Disposition: attachment; filename=" . $data['name'] . ".csv");
        header("Pragma: no-cache");
        header("Expires: 0");
        $data = array($data['data'], $data['demo_data']);
        $output = fopen("php://output", "w");
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
    }


    public static function csv_to_array($filename = '', $delimiter = ',') {
        $header = NULL;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== FALSE) {
            while (($row = fgetcsv($handle, 2000, $delimiter)) !== FALSE) {
                if (!$header) {
                    $header = $row;
                } else {
                    $data[] = array_combine(array_keys($header), $row);
                }
            }
            fclose($handle);
        }
        // if ($skip_first_row == 1) {
        //     unset($data[0]);
        // }
        $data1 = array_values($data);
        return $data1;
    }

}
