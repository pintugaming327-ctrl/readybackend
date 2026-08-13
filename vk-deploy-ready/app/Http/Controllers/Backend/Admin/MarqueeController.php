<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\FileUploadMaxSize\UpdateFileUploadMaxSizeRequest;
use App\Models\FileUploadMaxSize;
use App\Models\Marquee;
use Illuminate\Http\Request;

class MarqueeController extends Controller
{
    
      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $marqueetitle=Marquee::get()->first();
        
        return view('backend.marquee.edit',compact('marqueetitle'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validate the form data
        $request->validate([
            'showpage' => 'required|in:0,1,2', // Front Page, Dashboard, or Both
            'marquee'  => 'required|string|max:255', // Marquee Text validation
            'status'   => 'required|in:0,1', // 0 = Save, 1 = Save & Publish
            'check_auth'   => 'required|in:0,1', // 0 = No , 1 = Yes
        ]);

        // Find the Marquee record by its ID
        $marqueetitle = Marquee::findOrFail($id);

        // Update the Marquee record with the new values from the form
        $marqueetitle->showpage = $request->input('showpage');
        $marqueetitle->title = $request->input('marquee');
        $marqueetitle->status = $request->input('status');
        $marqueetitle->check_auth = $request->input('check_auth');
        $marqueetitle->save(); // Save the updated record

        // Redirect back with a success message
        return redirect()->route('admin.marquee.index')->with('success', 'Marquee updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
    }
}
