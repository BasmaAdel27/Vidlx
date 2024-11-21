<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreOrderRequest;
use App\Models\Category\Category;
use App\Models\Creator;
use App\Models\FilmingLocation\FilmingLocation;
use App\Models\Gift;
use App\Models\Order;
use App\Models\User;
use App\Notifications\SendGift;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class CreatorController extends Controller
{
    public function show($creator_id)
    {
        $creator=Creator::find($creator_id);
        $categories=Category::wherein('id',json_decode($creator->categories))->get();
        $filming_locations=FilmingLocation::wherein('id',json_decode($creator->filming_locations))->get();
        $videos=$creator->user->getmedia('videos');
        $orders=Order::where('creator_id',$creator->user->id)->where('add_video_to_creator',true)
            ->with('media')->get();
        return view('front.creatorProfile',compact('creator','categories','filming_locations','orders','videos'));
    }

    public function sendGift(Request $request,Gift $gift)
    {
        $validator=Validator::make($request->all(),[
            'gift_details'=>'required|string|min:20'
        ], [
                'gift_details.required' => 'وصف الهدية مطلوب.',
                'gift_details.string' => 'يجب أن يكون وصف الهدية نصًا.',
                'gift_details.min' => 'يجب أن يحتوي وصف الهدية على الأقل 20 حرفًا.',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data=$validator->validated();
        $gift->fill($data);
        $gift->creator_id=$request->user_id;
        $gift->user_id=auth()->id();
        $gift->save();

        $phone= ltrim($gift->creator->phone, '+');
        WhatsappService::sendMessage($phone,'لقد تم إرسال هدية لك من '.$gift->user->name. ' من خلال منصة vidlx ');

        $creator=User::find($gift->creator->id);
        $creator->notify(new SendGift($gift));

        return redirect()->back()->with('send_gift',true);
    }



}
