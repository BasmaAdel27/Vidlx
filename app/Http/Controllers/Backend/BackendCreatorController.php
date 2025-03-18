<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreatorRequest;
use App\Mail\AcceptCreator;
use App\Mail\RejectCreator;
use App\Models\Category\Category;
use App\Models\City\City;
use App\Models\Country\Country;
use App\Models\Creator;
use App\Models\CreatorWallet;
use App\Models\FilmingLocation\FilmingLocation;
use App\Models\Gallery\Gallery;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Models\WithdrawalRequest;
use App\Models\WithdrawRequestUser;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\Conversions\ImageGenerators\Video;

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
            if (!empty($request->id)) {
                $q->where('id', $request->id);
            }

            if (!empty($request->q)) {
                $q->where(function ($subQuery) use ($request) {
                    $subQuery->where('name', 'LIKE', '%' . $request->q . '%')
                        ->orWhere('phone', 'LIKE', '%' . $request->q . '%')
                        ->orWhere('email', 'LIKE', '%' . $request->q . '%')
                        ->orWhereHas('country.translations', function ($query) use ($request) {
                            $query->where('name', 'LIKE', '%' . $request->q . '%');
                        })->orWhereHas('city.translations', function ($query) use ($request) {
                            $query->where('name', 'LIKE', '%' . $request->q . '%');
                        });
                });
            }
        })
            ->with(['roles'])
            ->whereHas('creator', function ($query) {
                $query->where('step', '3');
            })
            ->where('type', 'creator')
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('admin.creators.index', compact('creators'));

    }


    public function create()
    {
        $countries = Country::whereHas('cities')->get();
        $data_countries = include database_path('init_data/country.php');
        $filming_locations = FilmingLocation::where('status', true)->with('translations')->get();
        $categories = Category::where('status', true)->with('translations')->get();

        return view('admin.creators.create', compact('countries', 'data_countries', 'filming_locations', 'categories'));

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
        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'country_id' => $data['country_id'],
            'city_id' => $data['city_id'],
            'gender' => $data['gender'],
            'nationality' => $data['nationality'],
            'birth_of_date' => $data['birth_of_date'],
            'blocked' => $data['blocked'],
            'password' => bcrypt($data['password']),
            'type' => 'creator',
            'email_verified_at' => Carbon::now(),
            'created_at' => Carbon::now(),
        ]);
        $user->assignRole('creator');
        if ($creatorRequest->hasFile('avatar')) {
            $tempPath = $creatorRequest->file('avatar')->store('temp_files');
            $image = $user->addMedia(storage_path('app/' . $tempPath))->toMediaCollection('avatar');
            $user->update(['avatar' => $image->id . '/' . $image->file_name]);
        }

        $creator = Creator::create([
            'step' => 3,
            'user_id' => $user->id,
            'method_of_filming' => $data['method_of_filming'],
            'price' => $data['price'],
            'instagram' => $data['instagram'],
            'twitter' => $data['twitter'],
            'snapchat' => $data['snapchat'],
            'facebook' => $data['facebook'],
            'tiktok' => $data['tiktok'],
            'linkedin' => $data['linkedin'],
            'accept_gifts' => $data['accept_gifts'],
            'address' => $data['address'],
        ]);
        $creator->filming_locations = json_encode($creatorRequest->input('filming_locations'));
        $creator->categories = json_encode($creatorRequest->input('categories'));

        $creator->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.creators.index');
    }


    public function show(User $creator)
    {
        $filming_locations = FilmingLocation::whereIn('id', json_decode($creator->creator?->filming_locations))->get();
        $categories = Category::whereIn('id', json_decode($creator->creator?->categories))->get();
        return view('admin.creators.show', compact('creator', 'filming_locations', 'categories'));

    }

    public function changeStatus(Request $request)
    {
        $creator = User::where('id', $request->id)->first();
        $creator->update(['blocked' => !$creator->blocked]);
        return 1;
    }

    public function edit(User $creator)
    {
        $countries = Country::whereHas('cities')->get();
        $data_countries = include database_path('init_data/country.php');
        $filming_locations = FilmingLocation::where('status', true)->with('translations')->get();
        $categories = Category::where('status', true)->with('translations')->get();


        return view('admin.creators.edit', compact('countries', 'data_countries', 'creator', 'filming_locations', 'categories'));

    }


    public function update(CreatorRequest $creatorRequest, User $creator)
    {
        $data = $creatorRequest->validated();
        $creator->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'country_id' => $data['country_id'],
            'city_id' => $data['city_id'],
            'gender' => $data['gender'],
            'nationality' => $data['nationality'],
            'birth_of_date' => $data['birth_of_date'],
            'blocked' => $data['blocked'],
            'password' => bcrypt($data['password']),
            'type' => 'creator',
            'updated_at' => Carbon::now()
        ]);

        if ($creatorRequest->hasFile('avatar')) {
            $creator->clearMediaCollection('avatar');
            $image = $creator->addMedia($creatorRequest->file('avatar'))->toMediaCollection('avatar');
            $creator->update(['avatar' => $image->id . '/' . $image->file_name]);
        }


        $creator->creator->update([
            'method_of_filming' => $data['method_of_filming'],
            'price' => $data['price'],
            'instagram' => $data['instagram'],
            'twitter' => $data['twitter'],
            'snapchat' => $data['snapchat'],
            'facebook' => $data['facebook'],
            'tiktok' => $data['tiktok'],
            'linkedin' => $data['linkedin'],
            'accept_gifts' => $data['accept_gifts'],
            'address' => $data['address'],
        ]);
        $creator->creator->filming_locations = json_encode($creatorRequest->input('filming_locations'));
        $creator->creator->categories = json_encode($creatorRequest->input('categories'));

        $creator->creator->save();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.creators.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $creator)
    {
        if ($creator->getFirstMedia('avatar')) {
            $creator->clearMediaCollection('avatar');
        }
        $creator->delete();
        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.creators.index');
    }

    public function withdrawal_requests(Request $request)
    {
        $requests = WithdrawRequestUser::where('user_id', auth()->id())->with('user')
            ->Where('id', 'LIKE', '%' . $request->q . '%')
            ->orderBy('id', 'DESC')->paginate(10);
        $creator_wallet = CreatorWallet::where('user_id', auth()->id())->first();
        $countries = include database_path('init_data/country.php');

        return view('admin.creators.withdrawal_requests', compact('countries', 'requests', 'creator_wallet'));

    }

//    public function withdrawal_balance(Request $request)
//    {
//        $creator_wallet=CreatorWallet::where('user_id',auth()->id())->first();
//        WithdrawRequestUser::create([
//            'user_id' => auth()->id(),
//            'status' => 'pending',
//            'user_type'=>auth()->user()->type,
//            'amount'=>$creator_wallet->amount
//        ]);
//        toastr()->success(__('utils/toastr.successful_process_request'));
//        return redirect()->route('admin.creator.withdrawal_requests');
//    }

    public function canceled_request($id)
    {
        $withdrawal_request = WithdrawRequestUser::findOrFail($id);
        $withdrawal_request->update([
            'status' => 'canceled',
        ]);

        toastr()->success(__('utils/toastr.successful_process_canceled'));
        return redirect()->route('admin.creator.withdrawal_requests');
    }


    public function creatorsAcceptance(Request $request)
    {
        $creators = User::where(function ($q) use ($request) {
            if ($request->id != null)
                $q->where('id', $request->id);
            if ($request->q != null)
                $q->where('name', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('phone', 'LIKE', '%' . $request->q . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->q . '%');
            if ($request->step != null)
                $q->whereHas('creator', function ($query) use ($request) {
                    $query->where('step', $request->step);
                });
        })->with(['roles'])
            ->whereHas('creator', function ($query) use ($request) {
                $query->whereIn('step', ['2', '4']);
            })
            ->where('type', 'creator')->orderBy('id', 'DESC')->paginate(10);
        return view('admin.creators.creatorsAcceptance', compact('creators'));

    }

    public function creatorsUncompleted(Request $request)
    {
        $creators = User::where('type', 'creator')
            ->where(function ($q) use ($request) {
                if (!empty($request->id)) {
                    $q->where('id', $request->id);
                }
                if (!empty($request->q)) {
                    $q->where(function ($subQuery) use ($request) {
                        $subQuery->where('name', 'LIKE', '%' . $request->q . '%')
                            ->orWhere('phone', 'LIKE', '%' . $request->q . '%')
                            ->orWhere('email', 'LIKE', '%' . $request->q . '%');
                    });
                }
            })
            ->where(function ($q) {
                $q->doesntHave('creator')
                    ->orWhereHas('creator', function ($query) {
                        $query->where('step', '1');
                    });
            })
            ->with(['roles'])
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('admin.creators.creatorsUncompleted', compact('creators'));


    }

    public function acceptCreator($creator_id)
    {
        $user = User::find($creator_id);
        $user->update([
            'blocked' => false,
        ]);
        $creator = Creator::where('user_id', $creator_id)->first();
        $creator->update(['step' => '3']);

        if ($creator->publish_video == true) {
            $gallery = new Gallery();
            $gallery->is_active = true;
            $gallery->categories = $creator->categories;
            $gallery->save();
            $gallery->translations()->createMany([
                [
                    'locale' => 'en',
                    'title' => 'Sample Gallery EN',
                    'description' => 'This is a sample gallery description in English.',
                ],
                [
                    'locale' => 'ar',
                    'title' => 'معرض عينة AR',
                    'description' => 'هذا هو وصف معرض العينة باللغة العربية.',
                ],
            ]);
            $firstVideo = $creator->user->getFirstMedia('videos');
            if ($firstVideo) {
                $videoPath = $firstVideo->getPath();
                $video = $gallery->addMedia($videoPath)
                    ->preservingOriginal()
                    ->toMediaCollection('galleries');

                $gallery->update(['video' => $video->id . '/' . $video->file_name]);
            }

        }
        $email = $user->email;
        $name = $user->name;
        $acceptCreator_message = Setting::where('key', 'acceptCreator_message')->first();
        try {
            Mail::to($email)->send(new AcceptCreator($name, $acceptCreator_message));
        } catch (\Exception $exception) {
//            return redirect()->back()->with('error', 'حدث خطأ ما');
        }

        $phone = ltrim($creator->user->phone, '+');
        try {
            WhatsappService::sendMessage($phone, $acceptCreator_message->value);

        } catch (\Exception $exception) {
//            return redirect()->back()->with('error', 'حدث خطأ ما');
        }

        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.creators.acceptance');

    }

    public function rejectCreator(Request $request, $creator_id)
    {
        $request->validate([
            'reason_for_reject' => 'required|string'
        ]);
        $creator = Creator::where('user_id', $creator_id)->first();
        $creator->update([
            'step' => '4',
            'reason_for_reject' => $request->reason_for_reject,
        ]);

        $email = $creator->user->email;
        $name = $creator->user->name;
        $reason = $creator->reason_for_reject;
        $declineCreator_message = Setting::where('key', 'declineCreator_message')->first();
        try {
            Mail::to($email)->send(new RejectCreator($name, $reason, $declineCreator_message));
        } catch (\Exception $exception) {
//            return redirect()->back()->with('error', 'حدث خطأ ما');
        }

        $phone = ltrim($creator->user->phone, '+');
        $login_route = route('show.login');
        try {
            WhatsappService::sendMessage($phone, $declineCreator_message->value . $reason);
        } catch (\Exception $exception) {
//            return redirect()->back()->with('error', 'حدث خطأ ما');

        }

        toastr()->success(__('utils/toastr.successful_process_message'));
        return redirect()->route('admin.creators.acceptance');

    }

    public function hideSocialMedia(Request $request)
    {
        $creator = Creator::find($request->id);
        $creator->update(['hide_social_media' => $request->hide_social_media]);
        return 1;
    }

    public function allVideos(Request $request)
    {
        $creators = User::where(function ($q) use ($request) {
            if ($request->id != null) {
                $q->where('id', $request->id);
            }
            if ($request->q != null) {
                $q->where('name', 'LIKE', '%' . $request->q . '%');
            }
        })->with(['roles', 'creator', 'media'])
            ->whereHas('creator', function ($query) use ($request) {
                $query->where('step', '3');
            })
            ->where('type', 'creator')
            ->orderBy('id', 'DESC')
            ->paginate(10);

        // Fetching videos for creators
        foreach ($creators as $creator) {
            $creator->videos = $creator->getMedia('videos');

            $creator->orderVideos = \App\Models\Order::where('creator_id', $creator->id)
                ->where('status', \App\Models\Order::COMPLETED)
                ->where('add_video_to_creator', true)
                ->with('media')
                ->get()
                ->flatMap(function ($order) {
                    return $order->getMedia('product_video');
                });
        }

        return view('admin.creators.allVideos', compact('creators'));
    }


    public function deleteVideo($creator, $video)
    {
        $user = User::findorfail($creator);
        $mediaItem = $user->getMedia('videos')->where('id', $video)->first();

        if ($mediaItem) {
            // Delete the media item from the database and storage
            $mediaItem->delete();
        }
        toastr()->success(__('utils/toastr.successful_process_message'));

        return redirect()->back();
    }

    public function deleteOrderVideo($order_video, $video)
    {
        $order = Order::findorfail($order_video);
        $mediaItem = $order->getMedia('product_video')->where('id', $video)->first();

        if ($mediaItem) {
            // Delete the media item from the database and storage
            $mediaItem->delete();
        }
        toastr()->success(__('utils/toastr.successful_process_message'));

        return redirect()->back();
    }
}
