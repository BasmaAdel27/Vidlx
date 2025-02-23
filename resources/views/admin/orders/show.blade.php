@extends('layouts.admin')
@section('content')
    <div class=" p-3">
        @php
            $breads = [
    ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
    // Conditionally add the 'الطلبات' breadcrumb if the user has the 'admin' role
    auth()->user()->hasRole('admin') ?
    ['url' => route('admin.orders.index', ['status' => $status]), 'title' => 'الطلبات (' . __('lang.' . $status) . ')', 'isactive' => false] : null,
    ['url' => '#', 'title' => $order->product_name, 'isactive' => true],
];

$breads = array_filter($breads, fn($bread) => $bread !== null);

        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
    </div>
    <div class="col-12 py-5 rounded-2" style="text-align: center;background: var(--background-1);margin-top: -5px;">
        <div class="col-12" style="display:flex;justify-content: center;">
            {{--            <img src="{{$order->creator->user->getUserAvatar()}}" style="width:130px;height: 130px;border-radius: 50%;">--}}
        </div>
        <div class="col-12 p-2 text-center" style="overflow:auto;">
            <a href="{{route('admin.creators.show',$order->creator_id)}}"> اسم صانع المحتوى
                : {{$order->creator->name}}</a> <br>

        </div>
    </div>
    @if($order)
        <div class="col-12 py-0 px-3 row">
            <div class="col-12  pt-2" style="min-height: 80vh">
                <div class="container mt-4">

                    <div class="card">
                        <div class="card-header">
                            <h2>تفاصيل المستخدم</h2>
                        </div>
                        <div class="card-body">
                            <!-- Check if data exists -->
                            <table class="table table-bordered">
                                <tr>
                                    <th>الاسم</th>
                                    <td>{{$order->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>البريد الالكتروني</th>
                                    <td>{{$order->user->email }}</td>
                                </tr>
                                <tr>
                                    <th>النوع</th>

                                    <td>
                                        @if($order->user->gender)
                                            {{__('lang.'.$order->user->gender) }}
                                        @endif</td>
                                </tr>
                                <tr>
                                    <th>تاريخ الميلاد</th>
                                    <td>{{ $order->user->birth_of_date }}</td>
                                </tr>
                                <tr>
                                    <th>الدولة</th>
                                    <td>{{ $order->user->country?->name }}</td>
                                </tr>

                                <!-- Add more fields as necessary -->
                            </table>

                        </div>
                    </div>

                </div>

            </div>
        </div>
        <div class="col-12 py-0 px-3 row">
            <div class="col-12  pt-2" style="min-height: 80vh">
                <div class="container mt-4">

                    <div class="card">
                        <div class="card-header">
                            <h2>تفاصيل الطلب</h2>
                        </div>
                        <div class="card-body">
                            <!-- Check if data exists -->
                            <table class="table table-bordered">
                                <tr>
                                    <th>اسم المنتج</th>
                                    <td>{{$order->product_name }}</td>
                                </tr>
                                <tr>
                                    <th>وصف المنتج</th>
                                    <td>{{$order->product_description}}</td>
                                </tr>
                                @if($order->product_file)
                                    <tr>
                                        <th>صورة المنتج</th>

                                        <td>
                                            @if(in_array(pathinfo($order->product_file, PATHINFO_EXTENSION), ['jpeg', 'jpg', 'png', 'gif','webp']))
                                                <a href="{{ $order->getFirstMediaUrl('product_file') }}"
                                                   class="custom-btn dark-btn small-btn"
                                                   target="_blank"
                                                   download>
                                                    <img src="{{ asset('site/assets/images/icons/download.svg') }}" loading="lazy" alt="" />
                                                    <span> تحميل الصورة </span>
                                                </a>


                                                {{--                                                <a href="{{ url($order->getProductFile()) ?? url($order->product_file) }}"--}}
{{--                                                   target="_blank"><img--}}
{{--                                                        src="{{ url($order->getProductFile()) ?? url($order->product_file) }}"--}}
{{--                                                        alt="Uploaded Image"--}}
{{--                                                        width="40"/></a>--}}
                                            @else
                                                <a href="{{ $order->getFirstMediaUrl('product_file') }}" target="_blank"
                                                   download>تحميل الملف</a>
                                        @endif
                                    </tr>
                                @endif

                                @if($order->product_logo)
                                    <tr>
                                        <th>لوجو المنتج</th>
                                        <td><a href="{{$order->getProductLogo('original')}}" target="_blank"><img
                                                    src="{{$order->getProductLogo('original')}}" style="width:40px"></a>
                                        </td>
                                    </tr>
                                @endif
                                {{--                            @if($order->product_link)--}}
                                {{--                                <tr>--}}
                                {{--                                    <th>رابط المنتج</th>--}}
                                {{--                                    <td><a href="{{ $order->product_link }}">{{ $order->product_link }}</a></td>--}}
                                {{--                                </tr>--}}
                                {{--                            @endif--}}

                                <tr>
                                    <th>نوع الفيديو</th>
                                    <td>{{ $order->video_type}}</td>
                                </tr>
                                <tr>
                                    <th>مدة الفيديو</th>
                                    <td>{{ $order->video_duration}}</td>
                                </tr>
                                <tr>
                                    <th>اضافه الفيديو لدى صانع محتوى؟</th>
                                    <td>
                                        @if($order->add_video_to_creator)
                                            نعم
                                        @else
                                            لا
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th> طريقه عرض الفيديو</th>
                                    <td>{{$order->video_shot }}</td>
                                </tr>
                                {{--                            <tr>--}}
                                {{--                                <th> طبيعه المشهد المطلوب</th>--}}
                                {{--                                <td>{{ $order->scene_details }}</td>--}}
                                {{--                            </tr>--}}
                                <tr>
                                    <th>تعليمات المنتج</th>
                                    <td>{{ $order->product_instructions }}</td>
                                </tr>
                                <tr>
                                    <th> الملاحظات</th>
                                    <td>{{ $order->note }}</td>
                                </tr>
                                <tr>
                                    <th> الحاله</th>
                                    <td>{{ __('lang.'.$order->status) }}</td>
                                </tr>
                                @if(in_array($order->status,['delivered','completed']))
                                    <tr>
                                        <th> مصمم الفيديو</th>
                                        <td> {{$order->editor->name}}</td>
                                    </tr>
                                    <tr>
                                        <th> الفيديو</th>
                                        <td>
                                            <a href="{{$order->getFirstMediaUrl('product_video')}}" download>
                                            <span class="btn  btn-primary btn-sm font-small mx-1">
                                                تنزيل الفيديو
                                            </span>
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                                <!-- Add more fields as necessary -->
                            </table>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    @else
        <p>No data found!</p>
    @endif
@endsection
@section('scripts')
@endsection
