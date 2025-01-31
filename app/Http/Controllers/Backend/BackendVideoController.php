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
        $user = auth()->user();
        $videos = $user->getmedia('videos');
        $orders = Order::where('creator_id', $user->id)->where('status', Order::COMPLETED)
            ->where('add_video_to_creator', true)
            ->with('media')->get();
        return view('admin.videos.index', compact('orders', 'videos'));

    }


    public function store(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'video' => 'required|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime,video/x-matroska,video/x-msvideo,video/x-flv,video/3gpp,video/3gpp2,video/x-ms-wmv,video/webm,video/ogg', // 100MB
        ]);

        if ($request->hasFile('video')) {
            $user->addMedia($request->file('video'))->toMediaCollection('videos');
        }
        toastr()->success(__('utils/toastr.successful_process_message'));

        return redirect()->back();

    }


    public function destroy($video)
    {

        $user = auth()->user();
        $mediaItem = $user->getMedia('videos')->where('id', $video)->first();

        if ($mediaItem) {
            // Delete the media item from the database and storage
            $mediaItem->delete();
        }
        toastr()->success(__('utils/toastr.successful_process_message'));

        return redirect()->back();

    }
}
