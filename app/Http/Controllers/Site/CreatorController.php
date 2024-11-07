<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category\Category;
use App\Models\Creator;
use App\Models\FilmingLocation\FilmingLocation;
use App\Models\Order;
use Illuminate\Http\Request;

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
}
