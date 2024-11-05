<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BackendAdminController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('creator')
            || auth()->user()->hasRole('editor')){

            return view('admin.index');
        }
        return redirect()->route('home');
    }

}
