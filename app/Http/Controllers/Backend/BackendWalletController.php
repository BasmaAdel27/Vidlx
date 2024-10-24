<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CreatorWallet;
use Illuminate\Http\Request;

class BackendWalletController extends Controller
{

    public function __construct()
    {
        $this->middleware('can:creator_wallets-read', ['only' => ['index']]);
    }


    public function index(Request $request)
    {
        $creator_wallets=CreatorWallet::with('user')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%');
            })->orderBy('id', 'DESC')->paginate();
        return view('admin.creator_wallets.index',compact('creator_wallets'));
    }


}
