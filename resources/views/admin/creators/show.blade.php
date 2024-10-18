@extends('layouts.admin')
@section('content')
    <div class=" p-3">
        @php
            $breads = [
                ['url' => url('/dashboard'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.creators.index'), 'title' => 'صناع المحتوى', 'isactive' => false],
                ['url' => '#', 'title' => $creator->f_name . ' ' . $creator->l_name, 'isactive' => true],
            ];
        @endphp


        <x-bread-crumb :breads="$breads"></x-bread-crumb>
    </div>
    <div class="col-12 py-5 rounded-2" style="text-align: center;background: var(--background-1);margin-top: -5px;">
        <div class="col-12" style="display:flex;justify-content: center;">
            @if ($creator->getFirstMedia('avatar'))
                <img src="{{ $creator->getFirstMediaUrl('avatar') }}" alt="Avatar" style="width:130px;height: 130px;border-radius: 50%;">
            @endif
        </div>
        <div class="col-12 p-2 text-center" style="overflow:auto;">
            {{$creator->name}}<br>
            {{$creator->birth_of_date}}<br>
            {{$creator->email}}<br>
           {{$creator->phone_code}}{{$creator->phone}}<br>
            {{ __('lang.'.$creator->gender) }}
            <br>
            {{$creator->country->name}}<br>
            {{$creator->city->name}}<br>
            <span>  السعر مقابل (60-90) ثانيه </span>{{$creator->creator->price}}<br>
            <span>عدد المتابعيين </span>{{$creator->creator->followers_num}}<br>
            <span>التخصص </span>{{$creator->creator->specialization}}<br>
            <span>التصوير بإستخدام </span> @if($creator->creator->method_of_filming == 'camera')
                كاميرا
            @else
                هاتف
            @endif <br>
            <span>يمكن التصوير في </span>
            @if(is_array($filming_locations))
                @foreach($filming_locations as $filming_location)
                    {{ __('lang.'.$filming_location) }}
                @endforeach
            @endif
            <br>
            @if($creator->creator->instagram !=null)
                <span>رابط الانستجرام </span><a
                    href="{{$creator->creator->instagram}}">{{$creator->creator->instagram}}</a><br>
            @endif
            @if($creator->creator->twitter !=null)
                <span>رابط منصه اكس  </span><a href="{{$creator->creator->twitter}}">{{$creator->creator->twitter}}</a>
                <br>
            @endif
            @if($creator->creator->linkedin !=null)
                <span>رابط لينكدان  </span><a href="{{$creator->creator->linkedin}}">{{$creator->creator->linkedin}}</a>
                <br>
            @endif
            @if($creator->creator->snapchat !=null)
                <span>رابط سناب شات  </span><a
                    href="{{$creator->creator->snapchat}}">{{$creator->creator->snapchat}}</a><br>
            @endif
        </div>
    </div>
    {{--<div class="col-12 py-0 px-3 row">--}}
    {{--    <div class="col-12  pt-2" style="min-height: 80vh">--}}
    {{--        --}}{{-- <div class="col-12 px-3">--}}
    {{--            <h4>المستخدم</h4>--}}
    {{--        </div> --}}
    {{--        <div class="col-12 col-lg-9 px-3 py-5 d-flex mx-auto justify-content-center align-items-center">--}}
    {{--            <div class="col-12 p-0 row justify-content-center">--}}
    {{--                <div class="col-12 row p-0">--}}
    {{--                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3  px-2 mb-3">--}}
    {{--                        <a href="#" style="color:inherit;">--}}
    {{--                            <div class="col-12 px-0 py-2 d-flex rounded-3 main-box-wedit" style="background: #ffffff;">--}}
    {{--                                <div style="width: 80px;" class="p-2">--}}
    {{--                                    <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center" style="background-image: linear-gradient(rgba(0,0,0,.04),rgba(0,0,0,.04))!important;height: 64px;border-radius: 50%;">--}}
    {{--                                        <span class="fal fa-book font-5"></span>--}}
    {{--                                    </div>--}}
    {{--                                </div>--}}
    {{--                                <div style="width: calc(100% - 80px)" class="px-2 py-2">--}}
    {{--                                    <h6 class="font-1">المقالات</h6>--}}
    {{--                                    <h6 class="font-3"></h6>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </a>--}}
    {{--                    </div>--}}
    {{--                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3  px-2 mb-3">--}}
    {{--                        <a href="#" style="color:inherit;">--}}
    {{--                            <div class="col-12 px-0 py-2 d-flex rounded-3 main-box-wedit" style="background: #ffffff;">--}}
    {{--                                <div style="width: 80px;" class="p-2">--}}
    {{--                                    <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center" style="background-image: linear-gradient(rgba(0,0,0,.04),rgba(0,0,0,.04))!important;height: 64px;border-radius: 50%;">--}}
    {{--                                        <span class="fal fa-traffic-light font-5"></span>--}}
    {{--                                    </div>--}}
    {{--                                </div>--}}
    {{--                                <div style="width: calc(100% - 80px)" class="px-2 py-2">--}}
    {{--                                    <h6 class="font-1">الترافيك</h6>--}}
    {{--                                    <h6 class="font-3">4</h6>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </a>--}}
    {{--                    </div>--}}
    {{--                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3  px-2 mb-3">--}}
    {{--                        <a href="#" style="color:inherit;">--}}
    {{--                            <div class="col-12 px-0 py-2 d-flex rounded-3 main-box-wedit" style="background: #ffffff;">--}}
    {{--                                <div style="width: 80px;" class="p-2">--}}
    {{--                                    <div class="col-12 px-0 text-center d-flex align-items-center justify-content-center" style="background-image: linear-gradient(rgba(0,0,0,.04),rgba(0,0,0,.04))!important;height: 64px;border-radius: 50%;">--}}
    {{--                                        <span class="fal fa-bug font-5"></span>--}}
    {{--                                    </div>--}}
    {{--                                </div>--}}
    {{--                                <div style="width: calc(100% - 80px)" class="px-2 py-2">--}}
    {{--                                    <h6 class="font-1">تقارير الأخطاء</h6>--}}
    {{--                                    <h6 class="font-3">5</h6>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </a>--}}
    {{--                    </div>--}}


    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    {{--</div>--}}
@endsection
@section('scripts')
@endsection
