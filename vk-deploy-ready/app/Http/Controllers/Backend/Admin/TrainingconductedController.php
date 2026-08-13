<?php

namespace App\Http\Controllers\Backend\Admin;


use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Userdetail;
use App\Models\Track;
use App\Models\Crttraining;
use Carbon\Carbon;
use DateTime;
use DB;
use Response;
use Validator;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ModeTrainging;
use App\Http\Requests\Backend\TrainingReport\StoreDomainWiseReportRequest;
use App\Exports\DomainWiseTrainingPivotExport;

class TrainingconductedController extends Controller
{

    // Start Report
    function officerstrained_list()
    {

        $track = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        $modetraining = DB::table('mode_of_training')->where('status', 1)->orderBy('name', 'ASC')->get();
        return view('backend.trainingconducted.officerstrained', compact('track','modetraining'));
    }

    function get_officerstrained_data(Request $request)
    {
        $track_id = $request->track_id;
        $category_id = $request->category_id;
        $mode_of_training = $request->mode_of_training;
        $crttraining = DB::table('crttrainings')->whereIn('track_id', $track_id)->whereIn('category_id', $category_id)
            ->whereIn('mode_of_training', $mode_of_training)->where('status', 1)->pluck('id');

        $results = DB::table('crttrainings as ct')
            ->selectRaw("
        CONCAT(
            CASE 
                WHEN MONTH(ct.start_date) >= 4 THEN YEAR(ct.start_date)
                ELSE YEAR(ct.start_date) - 1 
            END,
            '-',
            CASE 
                WHEN MONTH(ct.start_date) >= 4 THEN YEAR(ct.start_date) + 1
                ELSE YEAR(ct.start_date) 
            END
        ) as training_financial_year,
        COUNT(DISTINCT ct.id) as total_trainings,
        COUNT(DISTINCT dt.user_id) as total_employees
    ")
            ->joinSub(function ($query) {
                $query->from('attendances as a')
                    ->join('attendances_history as ah', 'a.id', '=', 'ah.attendance_id')
                    ->where('ah.present', 1)
                    ->groupBy('a.training_id', 'ah.user_id')
                    ->select('a.training_id', 'ah.user_id');
            }, 'dt', 'ct.id', '=', 'dt.training_id')
            ->whereIn('ct.id', $crttraining)
            ->whereIn('ct.track_id', $track_id)
            ->whereIn('ct.category_id', $category_id)
            ->groupBy('training_financial_year')
            ->orderBy('training_financial_year')
            ->get();

        if ($request->ajax()) {
            return DataTables::of($results)
                ->addIndexColumn()
                ->addColumn('financial_year', function ($datas) {
                    return $datas->training_financial_year;
                })
                ->addColumn('total_training', function ($datas) {
                    return $datas->total_trainings;
                })
                ->addColumn('officers_trained', function ($datas) {
                    return $datas->total_employees;
                })
                ->rawColumns(['financial_year', 'total_training', 'officers_trained'])
                ->make();
        }
        
    }


    public function allCategory(Request $request)
    {

        $track_id = $request->track_id;

        $qry  = DB::table('categories')
            ->select('name', 'id')
            ->whereIn('track_id', $track_id);

        return $category = $qry->orderBy('name', 'asc')->get();
    }


     /////  get report of no. of trainings and no. of particiapansts domain and financial year wise
    public function getDomainWiseReport()
    {
        $tracks = Track::where('status', 1)->get();
        $mode_of_training = ModeTrainging::where('status', 1)->get();
        return view('backend.training_report.total_trainings_participants_by_domain', compact('tracks', 'mode_of_training'));
    }
    public function getDomainWiseReportData(StoreDomainWiseReportRequest $request)
    {
        $categoryIds = $request->input('category_ids', []);
        $modeOfTraningsIds = $request->input('mode_of_training', []);
        $rawData = DB::table('crttrainings')
            ->join('categories', 'crttrainings.category_id', '=', 'categories.id')
            ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
            ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->select([
                'categories.name as domain_name',
                DB::raw("
                CASE 
                    WHEN MONTH(crttrainings.end_date) >= 4 
                        THEN CONCAT(YEAR(crttrainings.end_date), '-', YEAR(crttrainings.end_date) + 1) 
                    ELSE CONCAT(YEAR(crttrainings.end_date) - 1, '-', YEAR(crttrainings.end_date)) 
                END as financial_year
            "),
                DB::raw('COUNT(DISTINCT crttrainings.id) as total_trainings'),
                DB::raw('COUNT(DISTINCT attendances_history.user_id) as total_participants')
            ])
            ->where('attendances_history.present', 1)
            ->when(!empty($categoryIds) && !empty($modeOfTraningsIds), function ($query) use ($categoryIds, $modeOfTraningsIds) {
                $query->whereIn('crttrainings.category_id', $categoryIds)
                    ->whereIn('crttrainings.mode_of_training', $modeOfTraningsIds);
            })
            ->groupBy('categories.name', DB::raw("
            CASE 
                WHEN MONTH(crttrainings.end_date) >= 4 
                    THEN CONCAT(YEAR(crttrainings.end_date), '-', YEAR(crttrainings.end_date) + 1) 
                ELSE CONCAT(YEAR(crttrainings.end_date) - 1, '-', YEAR(crttrainings.end_date)) 
            END
        "))
            ->orderBy('domain_name')
            ->orderBy('financial_year')
            ->get();
        // Organize into pivot structure
        $financialYears = $rawData->pluck('financial_year')->unique()->sort()->values()->all();
        $pivotData = [];
        $totalsPerYear = [];
        $grandTotalTrainings = 0;
        $grandTotalParticipants = 0;
        foreach ($rawData as $row) {
            $domain = $row->domain_name;
            $year = $row->financial_year;
            if (!isset($pivotData[$domain])) {
                $pivotData[$domain] = [
                    'domain' => $domain,
                    'years' => [],
                    'total_trainings' => 0,
                    'total_participants' => 0
                ];
            }
            $pivotData[$domain]['years'][$year] = [
                'trainings' => $row->total_trainings,
                'participants' => $row->total_participants
            ];
            $pivotData[$domain]['total_trainings'] += $row->total_trainings;
            $pivotData[$domain]['total_participants'] += $row->total_participants;
            $totalsPerYear[$year]['trainings'] = ($totalsPerYear[$year]['trainings'] ?? 0) + $row->total_trainings;
            $totalsPerYear[$year]['participants'] = ($totalsPerYear[$year]['participants'] ?? 0) + $row->total_participants;
            $grandTotalTrainings += $row->total_trainings;
            $grandTotalParticipants += $row->total_participants;
        }
        $tracks = Track::where('status', 1)->get();
        $mode_of_training = ModeTrainging::where('status', 1)->get();
        return view('backend.training_report.total_trainings_participants_by_domain', [
            'pivotData' => $pivotData,
            'financialYears' => $financialYears,
            'totalsPerYear' => $totalsPerYear,
            'grandTotalTrainings' => $grandTotalTrainings,
            'grandTotalParticipants' => $grandTotalParticipants,
            'tracks' => $tracks,
            'mode_of_training'=>$mode_of_training,
            'selectedCategoryIds' => $categoryIds,
            'selectedModeTraining'=> $modeOfTraningsIds
        ]);
    }



    public function downloadExcelDomainWiseReport(StoreDomainWiseReportRequest $request)
    {
        $categoryIds = $request->input('category_ids', []); // array of category_ids if passed
        $modeOfTraningsIds = $request->input('mode_of_training', []);
        $rawData = DB::table('crttrainings')
            ->join('categories', 'crttrainings.category_id', '=', 'categories.id')
            ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
            ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->select([
                'categories.name as domain_name',
                DB::raw("
                CASE 
                    WHEN MONTH(crttrainings.end_date) >= 4 
                        THEN CONCAT(YEAR(crttrainings.end_date), '-', YEAR(crttrainings.end_date) + 1) 
                    ELSE CONCAT(YEAR(crttrainings.end_date) - 1, '-', YEAR(crttrainings.end_date)) 
                END as financial_year
            "),
                DB::raw('COUNT(DISTINCT crttrainings.id) as total_trainings'),
                DB::raw('COUNT(DISTINCT attendances_history.user_id) as total_participants')
            ])
            ->where('attendances_history.present', 1)
           ->when(!empty($categoryIds) && !empty($modeOfTraningsIds), function ($query) use ($categoryIds, $modeOfTraningsIds) {
                $query->whereIn('crttrainings.category_id', $categoryIds)
                    ->whereIn('crttrainings.mode_of_training', $modeOfTraningsIds);
            })
            ->groupBy('categories.name', DB::raw("
            CASE 
                WHEN MONTH(crttrainings.end_date) >= 4 
                    THEN CONCAT(YEAR(crttrainings.end_date), '-', YEAR(crttrainings.end_date) + 1) 
                ELSE CONCAT(YEAR(crttrainings.end_date) - 1, '-', YEAR(crttrainings.end_date)) 
            END
        "))
            ->orderBy('domain_name')
            ->orderBy('financial_year')
            ->get();

        // Pivot Transformation
        $financialYears = $rawData->pluck('financial_year')->unique()->sort()->values()->all();
        $pivotData = [];
        $totalsPerYear = [];
        $grandTotalTrainings = 0;
        $grandTotalParticipants = 0;

        foreach ($rawData as $row) {
            $domain = $row->domain_name;
            $year = $row->financial_year;

            if (!isset($pivotData[$domain])) {
                $pivotData[$domain] = [
                    'domain' => $domain,
                    'years' => [],
                    'total_trainings' => 0,
                    'total_participants' => 0
                ];
            }

            $pivotData[$domain]['years'][$year] = [
                'trainings' => $row->total_trainings,
                'participants' => $row->total_participants
            ];

            $pivotData[$domain]['total_trainings'] += $row->total_trainings;
            $pivotData[$domain]['total_participants'] += $row->total_participants;

            $totalsPerYear[$year]['trainings'] = ($totalsPerYear[$year]['trainings'] ?? 0) + $row->total_trainings;
            $totalsPerYear[$year]['participants'] = ($totalsPerYear[$year]['participants'] ?? 0) + $row->total_participants;

            $grandTotalTrainings += $row->total_trainings;
            $grandTotalParticipants += $row->total_participants;
        }

        // Send data to Excel Export class
        return Excel::download(
            new DomainWiseTrainingPivotExport(
                $pivotData,
                $financialYears,
                $totalsPerYear,
                $grandTotalTrainings,
                $grandTotalParticipants
            ),
            'DomainWiseTrainingReport.xlsx'
        );
    }



    public function downloadPdfDomainWiseReport(StoreDomainWiseReportRequest $request)
    {
        $categoryIds = $request->input('category_ids', []); // array of category_ids if passed
        $modeOfTraningsIds = $request->input('mode_of_training', []);
        $rawData = DB::table('crttrainings')
            ->join('categories', 'crttrainings.category_id', '=', 'categories.id')
            ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
            ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->select([
                'categories.name as domain_name',
                DB::raw("
                CASE 
                    WHEN MONTH(crttrainings.end_date) >= 4 
                        THEN CONCAT(YEAR(crttrainings.end_date), '-', YEAR(crttrainings.end_date) + 1) 
                    ELSE CONCAT(YEAR(crttrainings.end_date) - 1, '-', YEAR(crttrainings.end_date)) 
                END as financial_year
            "),
                DB::raw('COUNT(DISTINCT crttrainings.id) as total_trainings'),
                DB::raw('COUNT(DISTINCT attendances_history.user_id) as total_participants')
            ])
            ->where('attendances_history.present', 1)
           ->when(!empty($categoryIds) && !empty($modeOfTraningsIds), function ($query) use ($categoryIds, $modeOfTraningsIds) {
                $query->whereIn('crttrainings.category_id', $categoryIds)
                    ->whereIn('crttrainings.mode_of_training', $modeOfTraningsIds);
            })
            ->groupBy('categories.name', DB::raw("
            CASE 
                WHEN MONTH(crttrainings.end_date) >= 4 
                    THEN CONCAT(YEAR(crttrainings.end_date), '-', YEAR(crttrainings.end_date) + 1) 
                ELSE CONCAT(YEAR(crttrainings.end_date) - 1, '-', YEAR(crttrainings.end_date)) 
            END
        "))
            ->orderBy('domain_name')
            ->orderBy('financial_year')
            ->get();

        // Pivot Transformation
        $financialYears = $rawData->pluck('financial_year')->unique()->sort()->values()->all();
        $pivotData = [];
        $totalsPerYear = [];
        $grandTotalTrainings = 0;
        $grandTotalParticipants = 0;

        foreach ($rawData as $row) {
            $domain = $row->domain_name;
            $year = $row->financial_year;

            if (!isset($pivotData[$domain])) {
                $pivotData[$domain] = [
                    'domain' => $domain,
                    'years' => [],
                    'total_trainings' => 0,
                    'total_participants' => 0
                ];
            }
            $pivotData[$domain]['years'][$year] = [
                'trainings' => $row->total_trainings,
                'participants' => $row->total_participants
            ];

            $pivotData[$domain]['total_trainings'] += $row->total_trainings;
            $pivotData[$domain]['total_participants'] += $row->total_participants;

            $totalsPerYear[$year]['trainings'] = ($totalsPerYear[$year]['trainings'] ?? 0) + $row->total_trainings;
            $totalsPerYear[$year]['participants'] = ($totalsPerYear[$year]['participants'] ?? 0) + $row->total_participants;

            $grandTotalTrainings += $row->total_trainings;
            $grandTotalParticipants += $row->total_participants;
        }
        // Use view for PDF
        $pdf = Pdf::loadView('backend.training_report.pdf.pdfDomainWiseReport', [
            'pivotData' => $pivotData,
            'financialYears' => $financialYears,
            'totalsPerYear' => $totalsPerYear,
            'grandTotalTrainings' => $grandTotalTrainings,
            'grandTotalParticipants' => $grandTotalParticipants,
        ]);
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('DomainWiseTrainingReport.pdf');
    }
}
