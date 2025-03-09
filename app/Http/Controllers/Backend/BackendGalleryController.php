<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Category\Category;
use App\Models\Gallery\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class BackendGalleryController extends Controller
{public function __construct()
{
    $this->middleware('can:galleries-create', ['only' => ['create', 'store']]);
    $this->middleware('can:galleries-read', ['only' => ['show', 'index']]);
    $this->middleware('can:galleries-update', ['only' => ['edit', 'update']]);
    $this->middleware('can:galleries-delete', ['only' => ['delete']]);
}

    public function index(Request $request)
    {
        $galleries = Gallery::with('translations')->where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null) {
                $q->whereHas('translations', function ($query) use ($request) {
                    $query->where('title', 'LIKE', '%' . $request->q . '%');
                });
            }
        })->orderBy('id', 'DESC')->paginate();

        return view('admin.galleries.index', compact('galleries'));
    }


    public function create()
    {
        $locales=config('translatable.locales');
        $categories=Category::where('status',true)->with('translations')->get();
        return view('admin.galleries.create',compact('locales','categories'));
    }

    public function store(GalleryRequest $galleryRequest,Gallery $gallery)
    {

        $data=$galleryRequest->validated();
        $gallery->fill(Arr::except($data,['video','categories']))->save();
        if ($galleryRequest->hasFile('video')){
            $video= $gallery->addMedia($galleryRequest->file('video'))->toMediaCollection('galleries');
            chmod($video->getPath(), 0644);
            $gallery->update(['video' => $video->id . '/' . $video->file_name]);
        }

        $gallery->categories=json_encode($data['categories']);
        $gallery->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.galleries.index');
    }


    public function edit(Gallery $gallery)
    {
        $locales=config('translatable.locales');
        $categories=Category::where('status',true)->with('translations')->get();
        return view('admin.galleries.edit',compact('locales','gallery','categories'));
    }


    public function update(GalleryRequest $galleryRequest,Gallery $gallery)
    {
        $data = $galleryRequest->validated();
        $gallery->fill(Arr::except($data, ['video', 'categories']))->save();
        if ($galleryRequest->hasFile('video')) {
            $oldVideo = $gallery->getFirstMedia('galleries');

            // Delete the old video if it exists
            if ($oldVideo) {
                $oldVideo->delete();
            }
            $video = $gallery->addMedia($galleryRequest->file('video'))->toMediaCollection('galleries');
            chmod($video->getPath(), 0644);
            $gallery->update(['avatar' => $video->id . '/' . $video->file_name]);
        }

        $gallery->categories = json_encode($data['categories']);
        $gallery->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.galleries.index');
    }


    public function destroy(Gallery $gallery)
    {
        $oldVideo = $gallery->getFirstMedia('galleries');

        if ($oldVideo) {
            $oldVideo->delete();
        }
        $gallery->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.galleries.index');
    }

    public function changeStatus(Request $request)
    {
        $gallery = Gallery::where('id', $request->id)->first();
        $gallery->update(['is_active' => !$gallery->is_active]);
        return 1;
    }
}
