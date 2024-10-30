<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Gift;
use Illuminate\Http\Request;

class BackendGiftController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:gifts-read', ['only' => ['index']]);
    }


    public function index(Request $request)
    {
        $gifts = Gift::with('user')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%');
            })->latest()->paginate();


        return view('admin.gifts.index', compact('gifts'));
    }

}
