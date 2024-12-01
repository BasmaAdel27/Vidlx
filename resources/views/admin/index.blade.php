@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3 row">
        @can('users-read')
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff;border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-users font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.users.index')}}" style="color: #212529">
                            المشرفين
                            <h6 class="font-3">{{\App\Models\User::where('type','admin')->count()}}</h6>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff;border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-users font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.clients.index')}}" style="color: #212529">
                            المستخدمين
                            <h6 class="font-3">{{ $userCount }}</h6>
                        </a>
                    </div>
                </div>
            </div>
        @endcan
        @can('creators-read')

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff;border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-users font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.creators.index')}}" style="color: #212529">
                            صناع المحتوى
                            <h6 class="font-3">{{ $creatorCount }}</h6>
                        </a>
                    </div>
                </div>
            </div>
        @endcan
{{--        <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">--}}
{{--            <div class="col-12 px-0 py-1 d-flex main-box-wedit">--}}
{{--                <div style="width: 65px;" class="p-2">--}}
{{--                    <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"--}}
{{--                         style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">--}}
{{--                        <span class="fal fa-bells font-5"></span>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div style="width: calc(100% - 80px)" class="px-2 py-2">--}}
{{--                    <a class="font-1" href="{{route('admin.notifications.index')}}" style="color: #212529">--}}
{{--                        الإشعارات--}}
{{--                        <h6 class="font-3">{{ $notificationCount }}</h6>--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
        @can('orders-read')
            @unlessrole('creator|editor')
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.orders.index',['status'=>'new'])}}"
                           style="color: #212529;">
                            الطلبات الحديثة
                            <h6 class="font-3">{{ $newOrders->count() }}</h6>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.orders.index',['status'=>'creating'])}}"
                           style="color: #212529;">
                            الطلبات لدى صانع المحتوى
                            <h6 class="font-3">{{$creatingOrders->count()}}</h6>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.orders.index',['status'=>'editing'])}}"
                           style="color: #212529;">
                            الطلبات لدى مصممي الفيديو
                            <h6 class="font-3">{{$editingOrders->count()}}</h6>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.orders.index',['status'=>'accepted'])}}"
                           style="color: #212529;">
                            الطلبات المقبولة
                            <h6 class="font-3">{{$acceptedOrders->count()}}</h6>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.orders.index',['status'=>'declined'])}}"
                           style="color: #212529;">
                            الطلبات الملغية
                            <h6 class="font-3">{{$canceledOrders->count()}}</h6>
                        </a>
                    </div>
                </div>
            </div>
            @endunlessrole
            @role('creator')
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.orders.my_orders')}}" style="color: #212529;">
                            الطلبات (طلب جديد)
                            <h6 class="font-3">{{ $creatorOrders }} ({{ $creatorNewOrders }})</h6>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.videos.index')}}" style="color: #212529;">
                            أعمالي
                            @php
                                $creator_videos = auth()->user()->getMedia('videos')->count();

                                $orders = \App\Models\Order::where('creator_id', auth()->id())
                                    ->where('add_video_to_creator', true)
                                    ->with('media')
                                    ->get();

                                $order_video_count = 0;

                                foreach ($orders as $order) {
                                    if ($order->hasMedia('product_video')) {
                                        $order_video_count += $order->getMedia('product_video')->count();
                                    }
                                }

                                $total_videos = $creator_videos + $order_video_count;
                            @endphp

                            <h6 class="font-3">{{ $total_videos }}</h6>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{ route('admin.creator.withdrawal_requests') }}" style="color: #212529;">
                            محفظتي
                            <h6 class="font-3">{{ $creatorWallet }}</h6>
                        </a>
                    </div>
                </div>
            </div>
            @endrole
            @role('editor')
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-shopping-cart font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.orders.my_orders')}}" style="color: #212529;">
                            الطلبات
                            <h6 class="font-3">{{\App\Models\Order::where('status','editing')->count()}}</h6>
                        </a>
                    </div>
                </div>
            </div>
            @endrole

        @endcan

        @can('withdrawal_requests-read')
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-sack-dollar font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.withdrawal_requests.index')}}" style="color: #212529;">
                            طلبات سحب الرصيد
                            <h6 class="font-3">{{ $withdrawalRequests }}</h6>
                        </a>
                    </div>
                </div>
            </div>
        @endcan
        @can('creator_wallets-read')
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-info-circle font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.creator_wallets.index')}}" style="color: #212529;">
                            محفظه صناع المحتوى
                            <h6 class="font-3">{{\App\Models\CreatorWallet::count()}}</h6>
                        </a>
                    </div>
                </div>
            </div>
        @endcan
        {{--@can('menus-read')--}}
        {{--<div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">--}}
        {{--	<div class="col-12 px-0 py-1 d-flex main-box-wedit">--}}
        {{--		<div style="width: 65px;" class="p-2">--}}
        {{--			<div class="col-12 px-0 text-center d-flex align-items-center justify-content-center" style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">--}}
        {{--				<span class="fal fa-list font-5" ></span>--}}
        {{--			</div>--}}
        {{--		</div>--}}
        {{--		<div style="width: calc(100% - 80px)" class="px-2 py-2">--}}
        {{--			<a class="font-1" href="{{route('admin.menus.index')}}" style="color: #212529;">--}}
        {{--				القوائم--}}
        {{--				<h6 class="font-3">{{\App\Models\Menu::count()}}</h6>--}}
        {{--			</a>--}}
        {{--		</div>--}}
        {{--	</div>--}}
        {{--</div>--}}
        {{--@endcan--}}
        @can('pages-read')
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">
                <div class="col-12 px-0 py-1 d-flex main-box-wedit">
                    <div style="width: 65px;" class="p-2">
                        <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center"
                             style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">
                            <span class="fal fa-file-invoice font-5"></span>
                        </div>
                    </div>
                    <div style="width: calc(100% - 80px)" class="px-2 py-2">
                        <a class="font-1" href="{{route('admin.pages.index')}}" style="color: #212529;">
                            الصفحات
                            <h6 class="font-3">{{\App\Models\Page::count()}}</h6>
			</a>
		</div>
	</div>
</div>
@endcan
{{--@can('contacts-read')--}}
{{--<div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">--}}
{{--	<div class="col-12 px-0 py-1 d-flex main-box-wedit">--}}
{{--		<div style="width: 65px;" class="p-2">--}}
{{--			<div class="col-12 px-0 text-center d-flex align-items-center justify-content-center" style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">--}}
{{--				<span class="fal fa-phone font-5" ></span>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--		<div style="width: calc(100% - 80px)" class="px-2 py-2">--}}
{{--			<a class="font-1" href="{{route('admin.contacts.index')}}" style="color: #212529;">--}}
{{--				التواصل--}}
{{--				<h6 class="font-3">{{\App\Models\Contact::count()}}</h6>--}}
{{--			</a>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}
{{--@endcan--}}
{{--@can('announcements-read')--}}
{{--<div class="col-12 col-sm-6 col-lg-4 col-xl-3 col-xxl-2 px-2 my-2">--}}
{{--	<div class="col-12 px-0 py-1 d-flex main-box-wedit">--}}
{{--		<div style="width: 65px;" class="p-2">--}}
{{--			<div class="col-12 px-0 text-center d-flex align-items-center justify-content-center" style="background: #0194fe;color: #fff; border-radius: 50%;width: 55px;height:55px">--}}
{{--				<span class="fal fa-bullhorn font-5" ></span>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--		<div style="width: calc(100% - 80px)" class="px-2 py-2">--}}
{{--			<a class="font-1" href="{{route('admin.announcements.index')}}" style="color: #212529;">--}}
{{--				الإعلانات--}}
{{--				<h6 class="font-3">{{\App\Models\Announcement::count()}}</h6>--}}
{{--			</a>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}
{{--@endcan--}}

<div class="col-12 px-2 py-2">
	<div style="height: 4px ;background: rgb(118 169 169);border-radius: 7px;transition: width .5s ease-in-out;width: 0%;" id="home-dashboard-divider"></div>
</div>
<livewire:dashboard-statistics />
</div>
@endsection
