<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\TrainingOfficeOrderMasterMail;
use DataTables;
use Illuminate\Http\Request;

class TrainingOfficeOrderMasterMailController extends Controller
{
    public function index()
    { 
        
        $allmails = TrainingOfficeOrderMasterMail::get();
        
        return view('backend.master_officeorder_mail.index', compact('allmails'));
    }
    
    
            /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    
     public function show(Request $request)
     {
       
         
         $has_view = false;
         $has_delete = false;
         $has_edit = false;
         $has_publish = false;
         $has_unpublish = false;
                     
                 
         
         
         if (auth()->user()->isAdmin() ) {
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }elseif(auth()->user()->is_admin == 1){
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }
         $mail = TrainingOfficeOrderMasterMail::join('users','users.emp_code','training_office_order_master_mails.emp_code')
         ->join('digital_user_details','digital_user_details.empcode','users.emp_code')
         ->select('users.emp_code','users.last_name','users.email','training_office_order_master_mails.id','training_office_order_master_mails.status','digital_user_details.place_of_posting')
         ->orderBy('users.emp_code')
         ->get();
         
         return DataTables::of($mail)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";
                 if ($request->show_deleted == 1) {
                     return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.masterofficeordermail', 'label' => 'masterofficeordermail', 'value' => $q->id]);
                 }          
 
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.masterofficeordermail.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.masterofficeordermail.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                    // dump($q->status);
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.masterofficeordermail.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.masterofficeordermail.publish', ['id' => $q->id])])
                         ->render();
                     $view .= $unpublish;        
                         }
                 }
 
                 return $view;
 
             })
            // ->editColumn('status', function ($q) {
                 
            //     return ($q->status == 1) ? "Enabled" : "Disabled";
            // })
             ->rawColumns(['actions', 'image'])
             ->make();
     }
    
    
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users= User::
        join('user_details', 'users.id', '=', 'user_details.user_id')
        ->join('locations', 'locations.id', '=', 'user_details.office_id')
        ->join('states', 'states.id', '=', 'locations.state_id')
        ->select('users.id', 'users.first_name', 'users.last_name', 'users.emp_code', 'users.email', 'states.state')
        ->where('users.active', 1)
        ->orderBy('last_name','asc')            
        ->get();
        return view('backend.master_officeorder_mail.create',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
	
        $request->request->add(['created_by'=> auth()->user()->id]);
        TrainingOfficeOrderMasterMail::create($request->only(['emp_code','email','status','created_by']));
	
    return redirect()->route('admin.masterofficeordermail.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
  

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $users= User::
        join('user_details', 'users.id', '=', 'user_details.user_id')
        ->join('locations', 'locations.id', '=', 'user_details.office_id')
        ->join('states', 'states.id', '=', 'locations.state_id')
        ->select('users.id', 'users.first_name', 'users.last_name', 'users.emp_code', 'users.email', 'states.state')
        ->where('users.active', 1)
        ->orderBy('last_name','asc')            
        ->get();
        $mail = TrainingOfficeOrderMasterMail::where('id',$id)->first();
       	
        return view('backend.master_officeorder_mail.edit', compact('mail','users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->request->add(['created_by'=> auth()->user()->id]);
        TrainingOfficeOrderMasterMail::where('id', $id)  
         ->update($request->only(['emp_code','email','status','created_by']));
        return redirect()->route('admin.masterofficeordermail.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        TrainingOfficeOrderMasterMail::where('id', $id)->delete(); 
       return redirect()->route('admin.masterofficeordermail.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    //////////////////////////////////////////////////////////////////////unpublish Designations
  
   public function unpublish($id)
   { 
       $status=0;
       TrainingOfficeOrderMasterMail::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.masterofficeordermail.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


///////////////////////////////////////////////////////////////////////publish Designations 
     public function publish($id)
   {
       $status=1;
       TrainingOfficeOrderMasterMail::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.masterofficeordermail.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }

}
