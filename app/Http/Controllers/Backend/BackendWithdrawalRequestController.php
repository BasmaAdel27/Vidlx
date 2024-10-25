<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CreatorWallet;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;

class BackendWithdrawalRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:withdrawal_requests-read', ['only' => ['index']]);
        $this->middleware('can:withdrawal_requests-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $requests=WithdrawalRequest::with('user')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%');
            })->orderBy('id', 'DESC')->paginate();
        return view('admin.withdrawal_requests.index',compact('requests'));
    }


    public function accept($id)
    {
        $request = WithdrawalRequest::findOrFail($id);
        $request->status = 'accepted';
        $request->save();
        $creator_wallet=CreatorWallet::where('user_id',$request->user_id)->first();
        $creator_wallet->amount=($creator_wallet->amount) - ($request->amount);
        $creator_wallet->save();
        toastr()->success(__('utils/toastr.successful_process_accepted'));
        return redirect()->route('admin.withdrawal_requests.index');


    }

    public function decline($id)
    {
        $request = WithdrawalRequest::findOrFail($id);
        $request->status = 'declined';
        $request->save();
        toastr()->success(__('utils/toastr.successful_process_declined'));
        return redirect()->route('admin.withdrawal_requests.index');


    }

    public function destroy(WithdrawalRequest $withdrawalRequest)
    {
        $withdrawalRequest->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.withdrawal_requests.index');
    }
}
