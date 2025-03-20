<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\SendNotificationJob;
use App\Models\User;
use Illuminate\Http\Request;
use App\View\Components\Notifications as NotificationComponent;

class BackendNotificationsController extends Controller
{

    public function __construct()
    {
        $this->middleware('can:notifications-create', ['only' => ['create', 'store']]);
        $this->middleware('can:notifications-read', ['only' => ['see', 'index', 'ajax']]);
    }


    public function index(Request $request)
    {
        if (!auth()->user()->can('notifications-read')) abort(403);

        $user = auth()->user();
        if ($request->user_id != null)
            $user = \App\Models\User::where('id', $request->user_id)->firstOrFail();
        if (auth()->user()->id == $user->id)
            $user->unreadNotifications->markAsRead();
        $notifications = $user->notifications()->simplePaginate();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function see(Request $request)
    {
        if (!auth()->user()->can('notifications-read')) abort(403);
        session(['seen_notifications' => 0]);
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function ajax(Request $request)
    {
        if (!auth()->user()->can('notifications-read')) abort(403);
        $notifications = \Auth::user()->notifications()->limit(15)->get();
        $not_response = array(
            'response' => (new NotificationComponent($notifications))->render(1),
            'count_unseen_notifications' => intval($notifications->whereNull('read_at')->count()),
        );
        $data = [
            'notifications' => [
                'response' => $not_response,
                'counter_session' => intval(session('seen_notifications')),
            ],
            'alert' => false,
        ];

        if ($data['notifications']['counter_session'] < $not_response['count_unseen_notifications'])
            $data['alert'] = true;

        session(['seen_notifications' => $not_response['count_unseen_notifications']]);
        return $data;
    }

    public function create(Request $request)
    {
        if (!auth()->user()->can('notifications-create')) abort(403);
        $request->validate(['user_id' => "required|exists:users,id"]);
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('notifications-create')) abort(403);
        $contact = \App\Models\Contact::create([
            'user_id' => $request->user_id,
//            'message'=>$request->content,
            'has_support_reply' => 1,
            'status' => "DONE",
        ]);
        if ($request->hasFile('files'))
            foreach ($request['files'] as $file) {
                $contact->addMedia($file)->toMediaCollection('file');
            }

        $user = \App\Models\User::where('id', $request->user_id)->firstOrFail();
        (new \MainHelper)->notify_user([
            'user_id' => $request->user_id,
//            'content'=>[$request->content],
            'btn_text' => "عرض التنبيه",
            'action_url' => route('admin.contacts.show', $contact)
        ]);
        toastr()->success('تم إرسال التنبيه بنجاح');
        return redirect()->route('admin.notifications.index', ['user_id' => $request->user_id]);

    }


    public function addNotification()
    {
        return view('admin.notifications.addNotification');

    }

    public function getCreators()
    {
        $creators = User::where('type', 'creator')->select('id', 'name')->get();
        return response()->json(['creators' => $creators]);
    }

    public function getClients()
    {
        $clients = User::where('type', 'client')->select('id', 'name')->get();
        return response()->json(['clients' => $clients]);
    }

    public function storeNotification(Request $request)
    {
        $request->validate([
            'notification_type' => 'required',
            'send_to' => 'required',
            'description' => 'required',
            'subject' => 'nullable|string',
        ]);

        $users = $this->getRecipients($request->send_to, $request);

        if ($users->isEmpty()) {
            return back()->with('error', 'لم يتم العثور على مستلمين.');
        }
        // Dispatch a job for each user
        foreach ($users as $user) {
            SendNotificationJob::dispatch($user, $request->subject, $request->description, $request->notification_type);
        }

        toastr()->success('تمت العملية بنجاح');

        return redirect()->back();
    }

    private function getRecipients($sendTo, $request)
    {
        switch ($sendTo) {
            case 'creators':
                return User::where('type', 'creator')->hasRole('creator')->get();
            case 'uncompleted_creators':
                return User::where('type','creator')->whereHas('creator',function ($q){
                   $q->where('step',1) ;
                })->orDoesntHave('creator')->get();
            case 'clients':
                return User::where('type', 'client')->get();
            case 'all':
                return User::where('type', '!=', 'admin')->get();
            case 'rejects':
                return User::where('type', 'creator')->whereHas('creator', function ($q) {
                    $q->where('step', 4);
                })->get();
            case 'done':
                $data = User::where('type', '!=', 'admin')
                    ->whereHas('orders', function ($q) use ($request) {
                        $q->where('status', 'completed')
                            ->whereBetween('created_at', [$request->from_date, $request->to_date]);
                    })
                    ->orWhereHas('createdOrders', function ($q) use ($request) {
                        $q->where('status', 'completed')
                            ->whereBetween('created_at', [$request->from_date, $request->to_date]);
                    })
                    ->get();

                return $data;
            case 'no_orders':
                return User::where('type', '!=', 'admin')
                    ->whereDoesntHave('orders')
                    ->whereDoesntHave('createdOrders')
                    ->whereBetween('created_at', [$request->from_date, $request->to_date])
                    ->get();

            case 'creator':
                return User::where('id', $request->creator_id)->hasRole('creator')->get();
            case 'client':
                return User::where('id', $request->client_id)->get();
            default:
                return collect();
        }
    }

}
