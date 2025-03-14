<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CreatorWallet;
use App\Models\WithdrawalRequest;
use App\Models\WithdrawRequestUser;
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
        $statusTranslations = [
            'قيد الانتظار' => 'pending',
            'مقبول' => 'accepted',
            'مرفوض' => 'declined',
        ];

        $translatedStatus = $statusTranslations[$request->q] ?? $request->q;

        $requests=WithdrawRequestUser::with('user')
            ->when($request->q, function ($q) use ($request, $translatedStatus) {
                $q->where(function ($subQuery) use ($request, $translatedStatus) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('status', 'LIKE', '%' . $translatedStatus . '%')
                    ->orwhere('withdraw_type','LIKE', '%' . $request->q . '%');
            })->where('user_type','creator')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END") // Prioritize "pending" status
            ->orderBy('id', 'DESC')
            ->paginate();

        return view('admin.withdrawal_requests.index',compact('requests'));
    }


    public function accept($id)
    {
        $request = WithdrawRequestUser::findOrFail($id);
        $creator_wallet=CreatorWallet::where('user_id',$request->user_id)->first();
        if ($creator_wallet && $creator_wallet->amount >= $request->amount) {
            $request->status = 'accepted';
            $request->save();

            $creator_wallet->amount -= $request->amount;
            $creator_wallet->save();

            toastr()->success(__('utils/toastr.successful_process_accepted'));
            return redirect()->route('admin.withdrawal_requests.index');
        }
        toastr()->error(__('utils/toastr.successful_process_not_enough_amount'));
        return redirect()->route('admin.withdrawal_requests.index');
    }

    public function decline($id)
    {
        $request = WithdrawRequestUser::findOrFail($id);
        $request->status = 'rejected';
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
