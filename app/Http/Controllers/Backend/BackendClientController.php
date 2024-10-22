<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClientRequest;
use App\Models\Country\Country;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class BackendClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:users-create', ['only' => ['create', 'store']]);
        $this->middleware('can:users-read', ['only' => ['index']]);
        $this->middleware('can:users-update', ['only' => ['edit', 'update']]);
        $this->middleware('can:users-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        $clients= User::where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null)
                $q->where('name', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('phone', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->q . '%');
        })->with(['roles'])->where('type', 'client')->orderBy('id', 'DESC')->paginate();

        return view('admin.clients.index', compact('clients'));
    }


    public function create()
    {
        $countries=Country::with('translations')->get();
        $data_countries = include database_path('init_data/country.php');

        return view('admin.clients.create',compact('countries','data_countries'));
    }


    public function store(ClientRequest $clientRequest,User $client)
    {
        $data=$clientRequest->validated();
        $client->fill(Arr::except($data, ['f_name','l_name','password']));
        $client->name=$data['f_name'].' '.$data['l_name'];
        $client->password=bcrypt($data['password']);
        $client->email_verified_at= Carbon::now();
         $client->created_at= Carbon::now();
        $client->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.clients.index');

    }


    public function edit( User $client)
    {
        $countries=Country::with('translations')->get();
        $data_countries = include database_path('init_data/country.php');
        $name = explode(' ', $client->name);

        return view('admin.clients.edit',compact('data_countries','countries','client','name'));
    }


    public function update(ClientRequest $clientRequest, User $client)
    {
        $data=$clientRequest->validated();
        $client->fill(Arr::except($data, ['f_name','l_name','password']));
        $client->name=$data['f_name'].' '.$data['l_name'];
        $client->password=bcrypt($data['password']);

        $client->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.clients.index');
    }


    public function destroy(User $client)
    {
        $client->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.clients.index');
    }
}
