<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class BackendServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:services-create', ['only' => ['create', 'store']]);
        $this->middleware('can:services-read', ['only' => ['index']]);
        $this->middleware('can:services-update', ['only' => ['edit', 'update']]);
        $this->middleware('can:services-delete', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $services= Service::with('translations')->where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null) {
                $q->whereHas('translations', function ($query) use ($request) {
                    $query->where('title', 'LIKE', '%' . $request->q . '%');
                });
            }
        })->orderBy('id', 'DESC')->paginate();

        return view('admin.services.index',compact('services'));
    }


    public function create()
    {
        $locales=config('translatable.locales');
        return view('admin.services.create',compact('locales'));
    }


    public function store(ServiceRequest $serviceRequest , Service $service)
    {
        $data=$serviceRequest->validated();
        $service->fill(Arr::except($data,['service_image']))->save();
        if ($serviceRequest->hasFile('service_image')){
            $image = $service->addMedia($serviceRequest->file('service_image'))->toMediaCollection('service_image');
            $service->update(['service_image' => $image->id . '/' . $image->file_name]);
        }
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.services.index');    }




    public function edit(Service $service)
    {
        $locales=config('translatable.locales');
        return view('admin.services.edit',compact('locales','service'));
    }


    public function update(ServiceRequest $serviceRequest, Service $service)
    {
        $data=$serviceRequest->validated();
        $service->fill(Arr::except($data,['service_image']))->save();
        if ($serviceRequest->hasFile('service_image')){
            $service->clearMediaCollection('service_image');
            $image = $service->addMedia($serviceRequest->file('service_image'))->toMediaCollection('service_image');
            $service->update(['service_image' => $image->id . '/' . $image->file_name]);
        }
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.services.index');
    }

    public function changeStatus(Request $request)
    {
        $service = Service::where('id', $request->id)->first();
        $service->update(['is_active' => !$service->is_active]);
        return 1;
    }

    public function destroy(Service $service)
    {
        $service->clearMediaCollection('service_image');
        $service->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.services.index');
    }
}
