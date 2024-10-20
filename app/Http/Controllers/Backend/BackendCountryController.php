<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CountryRequest;
use App\Models\City\City;
use App\Models\Country\Country;
use Illuminate\Http\Request;

class BackendCountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:countries-create', ['only' => ['create', 'store']]);
        $this->middleware('can:countries-read', ['only' => ['index']]);
        $this->middleware('can:countries-update', ['only' => ['edit', 'update']]);
        $this->middleware('can:countries-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        $countries = Country::with('translations')->where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null) {
                $q->whereHas('translations', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->q . '%');
                });
                $q->orWhere('phone_code', 'LIKE', '%' . $request->q . '%');
            }
        })->orderBy('id', 'DESC')->paginate();

        return view('admin.countries.index',compact('countries'));
    }


    public function create()
    {
        $locales=config('translatable.locales');
        $countries = include database_path('init_data/country.php');
        return view('admin.countries.create',compact('countries','locales'));
    }


    public function store(CountryRequest $countryRequest,Country $country)
    {
        $data=$countryRequest->validated();
        $country->fill($data)->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.countries.index');
    }


    public function show(Request $request,Country $country)
    {
        $cities=City::with('translations')->where('country_id',$country->id)
            ->where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null) {
                $q->whereHas('translations', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->q . '%');
                });
            }
        })->orderBy('id', 'DESC')->paginate();
        return view('admin.countries.show',compact('cities','country'));

    }


    public function edit(Country $country)
    {
        $locales=config('translatable.locales');
        $countries = include database_path('init_data/country.php');
        return view('admin.countries.edit',compact('country','countries','locales'));
    }


    public function update(CountryRequest $countryRequest, Country $country)
    {
        $data=$countryRequest->validated();
        $country->fill($data)->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.countries.index');
    }


    public function destroy(Country $country)
    {
        $country->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.countries.index');
    }
}
