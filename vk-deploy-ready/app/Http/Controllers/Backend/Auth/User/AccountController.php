<?php

namespace App\Http\Controllers\Backend\Auth\User;

use App\Http\Controllers\Controller;

/**
 * Class AccountController.
 */
class AccountController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
		
        return view('backend.account.index');
    }

    public function residential()
    {
        return view('backend.account.residential');
    }
    public function online()
    {
        return view('backend.account.online');
    }
    
}
