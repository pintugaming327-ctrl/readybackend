<?php
namespace App\Http\Controllers\Backend\Admin;
use App\Models\FeatureFlag;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function index()
    {
        $features = FeatureFlag::all();
        return view('backend.features.index', compact('features'));
    }

    public function update(Request $request, FeatureFlag $feature)
    {
        $feature->update([
            'enabled' => $request->boolean('enabled'),
            'expiry'  => $request->expiry,
        ]);

        return back()->with('success', 'Feature updated successfully');
    }
}
