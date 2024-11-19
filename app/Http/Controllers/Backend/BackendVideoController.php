<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category\Category;
use App\Models\Creator;
use App\Models\Media;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class BackendVideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user=auth()->user();
        $videos=$user->getmedia('videos');
        $orders=Order::where('creator_id',$user->id)->where('add_video_to_creator',true)
            ->with('media')->get();
        return view('admin.videos.index', compact('orders','videos'));

    }


    public function store(Request $request)
    {
        $user=auth()->user();
        $request->validate([
            'video' => 'required|file|mimes:mp4,avi,mov,wmv,flv,mkv,webm,3gp,ogg',
        ]);

        if ($request->hasFile('video')) {
            $user->addMedia($request->file('video'))->toMediaCollection('videos');
        }
        toastr()->success(__('utils/toastr.successful_process_message'));

        return redirect()->back();

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($video)
    {

        $user=auth()->user();
        $mediaItem = $user->getMedia('videos')->where('id', $video)->first();

        if ($mediaItem) {
            // Delete the media item from the database and storage
            $mediaItem->delete();
        }
        toastr()->success(__('utils/toastr.successful_process_message'));

        return redirect()->back();

    }
}
