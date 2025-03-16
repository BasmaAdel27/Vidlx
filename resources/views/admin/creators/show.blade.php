@extends('layouts.admin')
@section('content')
    <div class=" p-3">
        <x-bread-crumb :breads="[
            ['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
            ['url' => route('admin.creators.index') , 'title' => 'صناع المحتوى' , 'isactive' => false],
            ['url' => '#' , 'title' =>  $creator->name, 'isactive' => true],
        ]">
        </x-bread-crumb>
    </div>
    <div class="col-12 py-5 rounded-2" style="text-align: center;background: var(--background-1);margin-top: -5px;">
        <div class="col-12" style="display:flex;justify-content: center;">
            <img src="{{$creator->getUserAvatar()}}" style="width:130px;height: 130px;border-radius: 50%;">
        </div>
        <div class="col-12 p-2 text-center" style="overflow:auto;">
            الاسم : {{$creator->name}} <br>
            البريد الالكتروني : {{$creator->email}}<br>
            رقم الجوال : {{$creator->phone_code}}{{$creator->phone}}<br>
        </div>
    </div>
    <div class="col-12 py-0 px-3 row">
        <div class="col-12  pt-2" style="min-height: 80vh">
            <div class="container mt-4">
                <div class="card">
                    <div class="card-header">
                        <h2>تفاصيل صانع المحتوى</h2>
                    </div>
                    <div class="card-body">
                        <!-- Check if data exists -->
                        @if($creator)
                            <table class="table table-bordered">
                                <tr>
                                    <th>الجنس</th>
                                    <td>{{__('lang.'.$creator->gender) }}</td>
                                </tr>
                                <tr>
                                    <th>الجنسيه</th>
                                    <td>{{$creator->nationality}}</td>
                                </tr>
                                <tr>
                                    <th>تاريخ الميلاد</th>
                                    <td>{{ $creator->birth_of_date }}</td>
                                </tr>
                                <tr>
                                    <th>الدوله</th>
                                    <td>{{ $creator->country->name }}</td>
                                </tr>
                                <tr>
                                    <th>المدينه</th>
                                    <td>{{ $creator->city->name }}</td>
                                </tr>
                                <tr>
                                    <th>السعر</th>
                                    <td>{{$creator->creator->price}}</td>
                                </tr>

                                <tr>
                                    <th>العنوان</th>
                                    <td>{{$creator->creator->address}}</td>
                                </tr>

                                <tr>
                                    <th>التصنيفات</th>
                                    <td>
                                        @if($categories->isNotEmpty())
                                            @foreach($categories as $category)
                                                /{{$category->name}}
                                            @endforeach
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>طريقة التصوير</th>
                                    <td>
                                        @if($creator->creator->method_of_filming == 'camera')
                                            كاميرا
                                        @else
                                            هاتف
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>اماكن التصوير</th>
                                    <td>
                                        @if($filming_locations->isNotEmpty())
                                            @foreach($filming_locations as $filming_location)

                                                /{{ $filming_location->name }}
                                            @endforeach
                                        @endif

                                    </td>
                                </tr>
                                @if($creator->creator->instagram)
                                    <tr>
                                        <th>انستجرام</th>
                                        <td>
                                            <a href="{{$creator->creator->instagram}}">{{$creator->creator->instagram}}</a>
                                        </td>
                                    </tr>
                                @endif
                                @if($creator->creator->snapchat)
                                    <tr>
                                        <th>سناب شات</th>
                                        <td>
                                            <a href="{{$creator->creator->snapchat}}">{{$creator->creator->snapchat}}</a>
                                        </td>
                                    </tr>
                                @endif

                                @if($creator->creator->facebook)
                                    <tr>
                                        <th>فيسبوك</th>
                                        <td>
                                            <a href="{{$creator->creator->facebook}}">{{$creator->creator->facebook}}</a>
                                        </td>
                                    </tr>
                                @endif

                                @if($creator->creator->tiktok)
                                    <tr>
                                        <th>تيك توك</th>
                                        <td>
                                            <a href="{{$creator->creator->tiktok}}">{{$creator->creator->tiktok}}</a>
                                        </td>
                                    </tr>
                                @endif
                                @if($creator->creator->linkedin)
                                    <tr>
                                        <th>لينكدان</th>
                                        <td>
                                            <a href="{{$creator->creator->linkedin}}">{{$creator->creator->linkedin}}</a>
                                        </td>
                                    </tr>
                                @endif
                                @if($creator->creator->twitter)
                                    <tr>
                                        <th>منصه اكس</th>
                                        <td>
                                            <a href="{{$creator->creator->twitter}}">{{$creator->creator->twitter}}</a>
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>قبول الهدايا</th>
                                    <td>
                                        @if($creator->creator->accept_gifts == '0')
                                            غير مفعل
                                        @else
                                            مفعل
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>الحالة</th>
                                    <td>
                                        @if($creator->blocked)
                                            غير مفعل
                                        @else
                                            مفعل
                                        @endif
                                    </td>
                                </tr>
                                <!-- Add more fields as necessary -->
                            </table>
                        @else
                            <p>No data found!</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@endsection
