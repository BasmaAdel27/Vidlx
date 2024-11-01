<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilmingLocationRequest;
use App\Models\FilmingLocation\FilmingLocation;
use Illuminate\Http\Request;

class BackendFilmingLocationController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:filming_locations-create', ['only' => ['create', 'store']]);
        $this->middleware('can:filming_locations-read', ['only' => ['index']]);
        $this->middleware('can:filming_locations-update', ['only' => ['edit', 'update']]);
        $this->middleware('can:filming_locations-delete', ['only' => ['delete']]);
    }



    public function index(Request $request)
    {
        $filming_locations= FilmingLocation::with('translations')->where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null) {
                $q->whereHas('translations', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->q . '%');
                });
            }
        })->orderBy('id', 'DESC')->paginate();

        return view('admin.filming_locations.index',compact('filming_locations'));
    }


    public function create()
    {
        $locales=config('translatable.locales');
        return view('admin.filming_locations.create',compact('locales'));
    }


    public function store(FilmingLocationRequest $filmingLocationRequest , FilmingLocation $filmingLocation)
    {
        $data=$filmingLocationRequest->validated();
        $filmingLocation->fill($data)->save();

        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.filming_locations.index');
    }




    public function edit(FilmingLocation $filmingLocation)
    {
        $locales=config('translatable.locales');
        return view('admin.filming_locations.edit',compact('locales','filmingLocation'));
    }


    public function update(FilmingLocationRequest $filmingLocationRequest, FilmingLocation $filmingLocation)
    {
        $data=$filmingLocationRequest->validated();
        $filmingLocation->fill($data)->save();

        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.filming_locations.index');
    }

    public function changeStatus(Request $request)
    {
        $filming_location= FilmingLocation::where('id', $request->id)->first();
        $filming_location->update(['status' => !$filming_location->status]);
        return 1;
    }

    public function destroy(FilmingLocation $filmingLocation)
    {
        $filmingLocation->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.filming_locations.index');
    }
}
