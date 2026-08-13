<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Question;
use App\Models\QuestionsOption;
use App\Models\Test;
use function foo\func;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuestionsRequest;
use App\Http\Requests\Admin\UpdateQuestionsRequest;
use App\Http\Controllers\Traits\FileUploadTrait;
use Yajra\DataTables\Facades\DataTables;
use SpreadsheetReader;
use DB;

class QuestionsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of Question.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index()
    {
        /*
        if (!Gate::allows('question_access')) {
            return abort(401);
        }
        */

        if (request('show_deleted') == 1) {
            if (!Gate::allows('question_delete')) {
                return abort(401);
            }
            $questions = Question::onlyTrashed()->get();
        } else {
            $questions = Question::orderBy('created_at', 'desc')->get();
        }

        $tests = Test::where('published','=',1)->pluck('title','id')->prepend('Please select', '');

        return view('backend.questions.index', compact('questions','tests'));
    }


    /**
     * Display a listing of Questions via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    public function getData(Request $request)
    {
        if(!($request->ajax())){
            abort('404');
        }
          
        $has_view = true;
        $has_delete = true;
        $has_edit = true;

        /*TODO:: Show All questions if Admin, Show related if  Teacher*/
        $questions = Question::orderBy('created_at', 'desc');

        if ($request->test_id != "") {
            $test_id = $request->test_id;
            $questions = Question::whereHas('tests',function ($q) use ($test_id){
                $q->where('test_id',$test_id);
            })->orderBy('created_at', 'desc')->get();
        }

        if (!auth()->user()->role('administrator')) {
            $questions->where('user_id', '=', auth()->user()->id);
        }

        if ($request->show_deleted == 1) {
            if (!Gate::allows('question_delete')) {
                return abort(401);
            }
            $questions->onlyTrashed()->get();
        }


        if (auth()->user()->can('question_view')) {
            $has_view = true;
        }
        if (auth()->user()->can('question_edit')) {
            $has_edit = true;
        }
        if (auth()->user()->can('question_delete')) {
            $has_delete = true;
        }

        return DataTables::of($questions)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.questions', 'label' => 'question', 'value' => $q->id]);
                }
                if ($has_view) {
                    $view = view('backend.datatable.action-view')
                        ->with(['route' => route('admin.questions.show', ['questions_option' => base64_encode($q->id)])])->render();
                }
                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.questions.edit', ['questions_option' => base64_encode($q->id)])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.questions.destroy', ['questions_option' => base64_encode($q->id)])])
                        ->render();
                    $view .= $delete;
                }
                return $view;

            })
            ->editColumn('question_image', function ($q) {
                return ($q->question_image != null) ? '<img height="50px" src="' . asset('storage/uploads/' . $q->question_image) . '">' : 'N/A';
            })
            ->rawColumns(['question_image', 'actions'])
            ->make();
    }

    /**
     * Show the form for creating new Question.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /*
        if (!Gate::allows('question_create')) {
            return abort(401);
        }
       */ 
        $tests = \App\Models\Test::get()->pluck('title', 'id');
        return view('backend.questions.create', compact('tests'));
    }

    /**
     * Store a newly created Question in storage.
     *
     * @param  \App\Http\Requests\StoreQuestionsRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreQuestionsRequest $request)
    {
        /*
        if (!Gate::allows('question_create')) {
            return abort(401);
        }
        */
        $request->validate([
            'question_image' => 'image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        $request = $this->saveFiles($request);
        $question = Question::create($request->all());
        $question->user_id = auth()->user()->id;
        $question->save();
        $question->tests()->sync(array_filter((array)$request->input('tests')));

        for ($q = 1; $q <= 4; $q++) {
            $option = $request->input('option_text_' . $q, '');
            $explanation = $request->input('explanation_' . $q, '');
            if ($option != '') {
                QuestionsOption::create([
                    'question_id' => $question->id,
                    'option_text' => $option,
                    'explanation' => $explanation,
                    'correct' => $request->input('correct_' . $q)
                ]);
            }
        }

        return redirect()->route('admin.questions.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }


    /**
     * Show the form for editing Question.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        /*
        if (!Gate::allows('question_edit')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $question = Question::findOrFail($id);
        $tests = \App\Models\Test::get()->pluck('title', 'id');

        return view('backend.questions.edit', compact('question', 'tests'));
    }

    /**
     * Update Question in storage.
     *
     * @param  \App\Http\Requests\UpdateQuestionsRequest $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateQuestionsRequest $request, $id)
    {
        /*
        if (!Gate::allows('question_edit')) {
            return abort(401);
        }
        */
        $request->validate([
            'question_image' => 'image|mimes:jpeg,png,jpg,gif,svg'
        ]);
        
        $request = $this->saveFiles($request);
        $question = Question::findOrFail($id);
        $question->update($request->all());
        $question->user_id = auth()->user()->id;
        $question->save();
        $question->tests()->sync(array_filter((array)$request->input('tests')));

        for ($q = 1; $q <= 4; $q++) {
            $option = $request->input('option_text_' . $q, '');
            $explanation = $request->input('explanation_' . $q, '');
            $option_id = $request->input('option_id_' . $q, '');
            $correct = ($request->input('correct_' . $q) == 1) ? 1 : 0;
            if ($option != '') {
                $option_data = QuestionsOption::find($option_id);
                if ($option_data) {
                    $option_data->question_id = $question->id;
                    $option_data->option_text = $option;
                    $option_data->explanation = $explanation;
                    $option_data->correct = $correct;
                    $option_data->save();
                }
            }
        }

        return redirect()->route('admin.questions.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


    /**
     * Display Question.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        /*
        if (!Gate::allows('question_view')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $questions_options = \App\Models\QuestionsOption::where('question_id', $id)->get();
        $tests = \App\Models\Test::whereHas('questions',
            function ($query) use ($id) {
                $query->where('id', $id);
            })->get();

        $question = Question::findOrFail($id);

        return view('backend.questions.show', compact('question', 'questions_options', 'tests'));
    }


    /**
     * Remove Question from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        /*
        if (!Gate::allows('question_delete')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->route('admin.questions.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    /**
     * Delete all selected Question at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        /*
        if (!Gate::allows('question_delete')) {
            return abort(401);
        }
        */
        if ($request->input('ids')) {
            $entries = Question::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }


    /**
     * Restore Question from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        /*
        if (!Gate::allows('question_delete')) {
            return abort(401);
        }
        */
        $question = Question::onlyTrashed()->findOrFail($id);
        $question->restore();

        return redirect()->route('admin.questions.index')->withFlashSuccess(trans('alerts.backend.general.restored'));
    }

    /**
     * Permanently delete Question from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function perma_del($id)
    {
        /*
        if (!Gate::allows('question_delete')) {
            return abort(401);
        }
        */
        $question = Question::onlyTrashed()->findOrFail($id);
        $question->forceDelete();

        return redirect()->route('admin.questions.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }
    
    public function bulkUpload()
    {   
        $tests = Test::where('published','=',1)->pluck('title','id');

        return view('backend.questions.bulk-upload', compact('tests'));
    }
    
    public function bulkUploadFile(Request $request)
    {   
        //request()->validate([
            //'file' => 'required|mimes:csv'
        //]);
        
        
        $test = $request->input('tests');
        
        $Filepath = $request->file('file');
        // Excel reader from http://code.google.com/p/php-excel-reader/
        require('excelreader/php-excel-reader/excel_reader2.php');
        require('excelreader/SpreadsheetReader.php');
        
        $StartMem = memory_get_usage();
        
        try
            {
                $Spreadsheet = new SpreadsheetReader($Filepath);
                $BaseMem = memory_get_usage();

                $Sheets = $Spreadsheet -> Sheets();

                $questionid=array();
                    
                foreach ($Sheets as $Index => $Name)
                {

                    $Time = microtime(true);

                    $Spreadsheet -> ChangeSheet($Index);
                    $i=0;
                    foreach ($Spreadsheet as $Key => $Row)
                    {
                        
						if ($Row)
                        {     
                            
                            if(isset($Row[0]) && $Row[0]){
                                $q = $Row[0];
                            }else{
                                return back()->with('error', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[1]) && $Row[1]){
                                $s = $Row[1];                                
                            }else{
                                return back()->with('error', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }

                            if(isset($Row[1]) && $Row[1]){
                                if($Row[1] != 'Question mark')
                                {
                                    if(is_numeric($Row[1])){
                                        $s = $Row[1];
                                    }else{
                                       return back()->with('error', 'Question mark must be in numeric, for option_1 use 1, for option_2 use 2, for option_3 use 3 and for option_4 use 4');
                                    }
                                }
                            }else{
                                return back()->with('error', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }


                            if(isset($Row[2]) && $Row[2]){
                                $o1 = ($Row[2] != NULL && $Row[2] != '')?$Row[2]:'';
                            }else{
                                return back()->with('error', 'Check columns in your csv file option_1 ans option_2 is mandatory, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[3]) && $Row[3]){
                                $oe1 = ($Row[3] != NULL && $Row[3] != '')?$Row[3]:'';
                            }else{
                                $oe1 = NULL;
                                //return back()->with('success', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[4]) && $Row[4]){
                                $o2 = ($Row[4] != NULL && $Row[4] != '')?$Row[4]:'';
                            }else{
                                return back()->with('error', 'Check columns in your csv file option_1 and option_2 is mandatory, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[5]) && $Row[5]){
                                $oe2 = ($Row[5] != NULL && $Row[5] != '')?$Row[5]:'';
                            }else{
                                $oe2 = NULL;
                                //return back()->with('success', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[6]) && $Row[6]){
                                $o3 = ($Row[6] != NULL && $Row[6] != '')?$Row[6]:'';
                            }else{
                                $o3 = NULL;
                                //return back()->with('success', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[7]) && $Row[7]){
                                $oe3 = ($Row[7] != NULL && $Row[7] != '')?$Row[7]:'';
                            }else{
                                $oe3 = NULL;
                                //return back()->with('success', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[8]) && $Row[8]){
                                $o4 = ($Row[8] != NULL && $Row[8] != '')?$Row[8]:'';
                            }else{
                                $o4 = NULL;
                                //return back()->with('success', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                            if(isset($Row[9]) && $Row[9]){
                                $oe4 = ($Row[9] != NULL && $Row[9] != '')?$Row[9]:'';
                            }else{
                                $oe4 = NULL;
                                //return back()->with('success', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                            //$oe1 = $Row[3];
                            //$o2 = $Row[4];
                            //$oe2 = $Row[5];
                            //$o3 = $Row[6];
                            //$oe3 = $Row[7];
                            //$o4 = $Row[8];
                            //$oe4 = $Row[9];
                            if(isset($Row[10]) && $Row[10]){
                                if($Row[10] != 'Correct Answer')
                                {
                                    if(is_numeric($Row[10])){
                                        $c = $Row[10];
                                    }else{
                                       return back()->with('error', 'Correct Answer must be in numeric, for option_1 use 1, for option_2 use 2, for option_3 use 3 and for option_4 use 4');
                                    }
                                }
                            }else{
                                return back()->with('error', 'Check columns in your csv file, compare with Download Sample .csv file.');
                            }
                              
                            //dd($c);
                            $qids="";
                            if($q!="Question"){
                                if($s==""){
                                $score="0";
                                }else{
                                $score=$s;  
                                }
                            $qids = DB::table('questions')->insertGetId(
                                [ 'question' => $q,'question_image' => '','score' => $score,'user_id' => auth()->user()->id ]
                            );
                            }
                        
                          if($o1!=""){  
                                if($o1!="option_1"){
                                    if($c=="1"){
                                    $correct="1";
                                    }else{
                                    $correct="0";   
                                    }
                                    $option = DB::table('questions_options')->insert(
                                    [ 'question_id' => $qids,'option_text' => $o1,'explanation' => $oe1,'correct' => $correct ]
                                );
                                }   
                            }if($o2!=""){
                                if($o2!="option_2"){
                                    if($c=="2"){
                                    $correct="1";
                                    }else{
                                    $correct="0";   
                                    }
                                $option = DB::table('questions_options')->insert(
                                        [ 'question_id' => $qids,'option_text' => $o2,'explanation' => $oe2,'correct' => $correct]
                                    );
                                }   
                            }if($o3!=""){
                              if($o3!="option_3"){
                                if($c=="3"){
                                $correct="1";
                                }else{
                                $correct="0";   
                                }
                                $option = DB::table('questions_options')->insert(
                                        [ 'question_id' => $qids,'option_text' => $o3,'explanation' => $oe3,'correct' => $correct]
                                    );
                              }  
                            }if($o4!=""){
                                if($o4!="option_4"){
                                if($c=="4"){
                                $correct="1";
                                }else{
                                $correct="0";   
                                }
                                    $option = DB::table('questions_options')->insert(
                                        [ 'question_id' => $qids,'option_text' => $o4,'explanation' => $oe4,'correct' => $correct]
                                    );
                            }   
                          }
                            if($qids!=""){
                            foreach($test as $tids){
                                DB::table('question_test')->insert(
                                    [ 'question_id' => $qids,'test_id' => $tids ]
                                );
                            }
                            }
                            
                        }
                        else
                        {
                            
                            //var_dump($Row);
                        }
                        $CurrentMem = memory_get_usage();
                        
                    }
                    $i++;
                }
                
            }
            catch (Exception $E)
            {
                echo $E -> getMessage();
                
            }
                
                if($qids!=""){
                return back()->with('success', 'Excel Data Imported Successfully.');
                }else{
                return back()->with('error', 'Excel Data Not Imported Successfully.');    
                }
                
                

            }
    
}
