<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BackendAdminController extends Controller
{
    public function index(Request $request)
    {
        $creator= auth()->user()->creator?->step;
        if (auth()->user()->hasRole('superadmin') ||  auth()->user()->hasRole('creator') && $creator == '3'
            || auth()->user()->hasRole('editor')){

            return view('admin.index');
        }
        return  redirect()->back();
    }

}
