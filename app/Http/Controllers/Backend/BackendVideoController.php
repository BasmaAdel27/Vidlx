<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category\Category;
use App\Models\Creator;
use App\Models\Gallery\Gallery;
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
        if ($user->creator->creator_video_editing == true)
        {
            $videos = $user->getmedia('videos');

        }else
        {
            $videos = null;
        }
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

    public function creatorsVideos(Request $request)
    {
       $creators=Creator::where('publish_video', true)
           ->where('creator_video_editing', false)
           ->where('step',3)
           ->when($request->q, function ($q) use ($request) {
               $q->where(function ($subQuery) use ($request) {
                   $subQuery->whereHas('user', function ($query) use ($request) {
                       $query->where('name', 'LIKE', '%' . $request->q . '%');
                   });});})->paginate(10);
       return view('admin.videos.creatorsVideos', compact('creators'));
    }

    public function creatorVideoUpdate(Request $request, $user_id)
    {
        // Find the user
        $user = User::find($user_id);
        if (!$user) {
            return redirect()->back()->with('error', 'المستخدم غير موجود.');
        }

        // Validate the video input
        $request->validate([
            'video' => 'required|file|mimes:mp4,avi,mov,wmv,flv,mkv,webm,3gp,ogg',
        ], [
            'video.required' => 'حقل الفيديو مطلوب.',
            'video.file' => 'يجب أن يكون الفيديو ملفًا صالحًا.',
            'video.mimes' => 'يجب أن يكون الفيديو بصيغة mp4, avi, mov, wmv, flv, mkv, webm, 3gp أو ogg.',
        ]);

        if ($firstMedia = $user->getFirstMedia('videos')) {
            $firstMedia->forceDelete();
            $user->refresh();
        }

        $user->addMedia($request->file('video'))->toMediaCollection('videos');
        $user->refresh();
        $creator = Creator::where('user_id', $user_id)->first();
        if (!$creator) {
            return redirect()->back()->with('error', 'المُنشئ غير موجود.');
        }
        $creator->update(['creator_video_editing' => true]);

        $gallery = new Gallery();
        $gallery->is_active = true;
        $gallery->categories = $creator->categories;
        $gallery->save();

        $gallery->translations()->createMany([
            ['locale' => 'en', 'title' => 'Sample Gallery EN', 'description' => 'This is a sample gallery description in English.'],
            ['locale' => 'ar', 'title' => 'معرض عينة AR', 'description' => 'هذا هو وصف معرض العينة باللغة العربية.'],
        ]);

        if ($firstVideo = $user->getFirstMedia('videos')) {
            $videoPath = $firstVideo->getPath();
            if (file_exists($videoPath)) {
                $video = $gallery->addMedia($videoPath)
                    ->preservingOriginal()
                    ->toMediaCollection('galleries');


                $gallery->update(['video' => $video->id . '/' . $video->file_name]);
            } else {
                return redirect()->back()->with('error', 'فشل العثور على ملف الفيديو.');
            }
        }

        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->back();
    }


}
