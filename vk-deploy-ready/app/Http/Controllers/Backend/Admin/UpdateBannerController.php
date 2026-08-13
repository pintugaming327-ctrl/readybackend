<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\UpdateBanner;
use Illuminate\Http\Request;

class UpdateBannerController extends Controller
{
   
    public function index()
    {
        $banners = UpdateBanner::orderby('id','desc')->get()->toArray();
        return view('backend.updateBanner.edit', compact('banners'));
    }

    public function store(Request $request)
    {
        // store logic here
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'banner'     => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'img_url'    => 'nullable|url'
        ]);

        $banner = UpdateBanner::findOrFail($id);

        if ($request->hasFile('banner')) {
            $image = $request->file('banner');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('assets/newimg/images/bg'), $filename);
            $banner->banner = $filename;
        }

        $banner->start_date = $request->start_date;
        $banner->end_date   = $request->end_date;
        $banner->img_url    = $request->img_url;
        $banner->save();

        return back()->with('success', 'Banner updated successfully');
    }




}

