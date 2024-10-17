<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreatorRequest;
use App\Models\City\City;
use App\Models\Country\Country;
use App\Models\Creator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BackendCreatorController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:creators-create', ['only' => ['create', 'store']]);
        $this->middleware('can:creators-read', ['only' => ['show', 'index']]);
        $this->middleware('can:creators-update', ['only' => ['edit', 'update']]);
        $this->middleware('can:creators-delete', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $creators = User::where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null)
                $q->where('name', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('phone', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->q . '%');
        })->with(['roles'])->where('type', 'creator')->orderBy('id', 'DESC')->paginate();

        return view('admin.creators.index', compact('creators'));
    }


    public function create()
    {
        $countries = Country::get();
        return view('admin.creators.create', compact('countries'));

    }

    public function getCities($country_id)
    {
        // Fetch cities based on the selected country
        $cities = City::with('translations')
            ->where('country_id', $country_id)->get()
            ->mapWithKeys(function ($city) {
                return [$city->id => $city->translate('ar')->name];
            });
        return response()->json($cities);
    }


    public function store(CreatorRequest $creatorRequest)
    {
        $data = $creatorRequest->validated();
        $password = Str::random(8);

        $user_data = [
            $data['name'], $data['phone'], $data['email'], $data['country_id'],
            $data['city_id'], $data['gender'], $data['birth_of_date'], $data['is_active']
        ];
        $user = User::create($user_data + [
                'password' => $password,
                'type' => 'creator',
            ]);
        $user->assignRole('creator');

        if ($creatorRequest->hasFile('avatar')) {
            $user->addMedia($creatorRequest->avatar)->toMediaCollection('avatar');
        }

        $creator_data = ['user_id', 'method_of_filming', 'filming_locations', 'price', 'followers_num', 'specialization', 'instagram', 'twitter', 'snapchat', 'linkedin'];
        $creator = Creator::create($creator_data + [
                'user_id' => $user->id,
                'step' => 3
            ]);
        $creator->filming_locations = $creatorRequest->input('filming_locations');
        $creator->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.creators.index');
    }


    public function show(User $creator)
    {
        $filming_locations = json_decode($creator->creator->filming_locations, true);
        return view('admin.creators.show', compact('creator', 'filming_locations'));

    }

    public function changeStatus(User $creator)
    {
        $creator->update(['is_active' => !$creator->is_active]);
        return redirect()->back();
    }

    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
