<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\WithdrawRequestUserRequest;
use App\Models\UserWallet;
use App\Models\WithdrawRequestUser;
use Illuminate\Http\Request;

class BackendWithdrawRequestUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:withdraw_request_users-read', ['only' => ['show', 'index']]);
        $this->middleware('can:withdraw_request_users-delete', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $statusTranslations = [
            'قيد الانتظار' => 'pending',
            'مقبول' => 'accepted',
            'مرفوض' => 'declined',
        ];

        $translatedStatus = $statusTranslations[$request->q] ?? $request->q;

        $requests = WithdrawRequestUser::with('user')->where('status','!=',null)
            ->when($request->q, function ($q) use ($request, $translatedStatus) {
                $q->where(function ($subQuery) use ($request, $translatedStatus) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('status', 'LIKE', '%' . $translatedStatus . '%')
                    ->orwhere('withdraw_type','LIKE', '%' . $request->q . '%');

            })->where('user_type','client')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END") // Prioritize "pending" status
            ->orderBy('id', 'DESC')
            ->paginate();

        return view('admin.withdrawal_users.index', compact('requests'));
    }


    public function show($id)
    {
        $withdrawRequestUser=WithdrawRequestUser::find($id);
        return view('admin.withdrawal_users.show',compact('withdrawRequestUser'));
    }



    public function accept($id)
    {
        $request = WithdrawRequestUser::findOrFail($id);
        $user_wallet=UserWallet::where('user_id',$request->user_id)->first();

        if ($user_wallet && $user_wallet->amount >= $request->amount) {
            $request->status ='accepted';
            $request->save();

            $user_wallet->amount -= $request->amount;
            $user_wallet->save();

            toastr()->success(__('utils/toastr.successful_process_accepted'));
            return redirect()->route('admin.withdrawal_requests_users.index');

        }

        toastr()->success(__('utils/toastr.successful_process_not_enough_amount'));
        return redirect()->route('admin.withdrawal_requests_users.index');


    }

    public function decline($id)
    {
        $request = WithdrawRequestUser::findOrFail($id);
        $request->status = 'rejected';
        $request->save();

        toastr()->success(__('utils/toastr.successful_process_declined'));
        return redirect()->route('admin.withdrawal_requests_users.index');
    }


    public function destroy($id)
    {
        $withdrawRequestUser=WithdrawRequestUser::findOrfail($id);
        $withdrawRequestUser->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.withdrawal_requests_users.index');
    }
}
