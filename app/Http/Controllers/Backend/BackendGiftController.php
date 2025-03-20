<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Gift;
use App\Services\WhatsappService;
use Illuminate\Http\Request;

class BackendGiftController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:gifts-read', ['only' => ['index']]);
    }


    public function index(Request $request)
    {

        $query = Gift::with('user')
            ->when($request->q, function ($q) use ($request) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->whereHas('user', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    });
                })->orWhere('id', 'LIKE', '%' . $request->q . '%');
            });
        if (auth()->user()->hasRole('creator')){
            $gifts=$query->where('creator_id',auth()->id())->latest()->paginate();
        }
         $gifts=$query->latest()->paginate();
        return view('admin.gifts.index', compact('gifts'));
    }


    public function acceptGift($gift_id)
    {
        $gift=Gift::find($gift_id);
        $gift->update([
            'status'=>'accepted',
        ]);

        $phone= str_replace(' ','',ltrim($gift->user->phone, '+'));
        WhatsappService::sendMessage($phone,'لقد قام '. $gift->creator->name. ' بقبول الهديه التي قمت بإرسالها من خلال منصة vidlx , عنوان صانع المحتوى هو '. $gift->creator->creator->address);

        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.gifts.index');

    }
    public function rejectGift($gift_id)
    {
        $gift=Gift::find($gift_id);
        $gift->update([
            'status'=>'rejected',
        ]);
        $phone= str_replace(' ','',ltrim($gift->user->phone, '+'));
        WhatsappService::sendMessage($phone,'لقد قام '. $gift->creator->name. ' برفض الهديه التي قمت بإرسالها من خلال منصة vidlx ');

        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.gifts.index');
    }



}
