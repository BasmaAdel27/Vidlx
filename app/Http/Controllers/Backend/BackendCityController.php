<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CityRequest;
use App\Models\City\City;
use Illuminate\Http\Request;

class BackendCityController extends Controller
{

    public function create($country_id)
    {
        $locales=config('translatable.locales');
        return view('admin.cities.create',compact('country_id','locales'));
    }


    public function store(CityRequest $cityRequest,City $city)
    {
        $data=$cityRequest->validated();
        $city->fill($data)->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.countries.show',$data['country_id']);

    }


    public function edit(City $city)
    {
        $locales=config('translatable.locales');
        return view('admin.cities.edit',compact('city','locales'));
    }


    public function update(CityRequest $cityRequest, City $city)
    {
        $data=$cityRequest->validated();
        $city->fill($data)->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.countries.show',$city->country_id);
    }


    public function destroy(City $city)
    {
        $country_id=$city->country_id;
        $city->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.countries.show',$country_id);
    }
}
