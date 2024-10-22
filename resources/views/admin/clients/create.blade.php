@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.clients.index'), 'title' => 'المستخدمين', 'isactive' => false],
                ['url' => '#', 'title' => 'اضافه', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST"
                  action="{{route('admin.clients.store')}}">
                @csrf

                <div class="col-12  p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 px-3 py-3">
                            <span class="fas fa-info-circle"></span> إضافة جديد
                        </div>
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>
                    <div class="col-12 p-3 row">


                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الاسم الاول
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="f_name" required minlength="3" maxlength="190"
                                       class="form-control" value="{{old('f_name')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الاسم الاخير
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="l_name" required minlength="3" maxlength="190"
                                       class="form-control" value="{{old('l_name')}}">
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                البريد الالكتروني
                            </div>
                            <div class="col-12 pt-3">
                                <input type="email" name="email" required class="form-control" value="{{old('email')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                النوع
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="gender" required>
                                    <option>اختر من فضلك</option>
                                    <option @if(old('gender')=="female") selected @endif value="female">انثى</option>
                                    <option @if(old('gender')=="male") selected @endif value="male">ذكر</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الجوال
                            </div>
                            <div class="col-12" style="margin-top: 18px;">
                                <div class="input-group">
                                    <!-- Country Code Dropdown -->
                                    <select class="form-select form-control" id="countryCode" name="phone_code" required
                                            style="max-width: 100px;">
                                        <option>اختر الكود</option>
                                        @foreach($data_countries as $data_country)
                                            <option @if(old('phone_code') == $data_country['phone']) selected
                                                    @endif value="{{$data_country['phone'] }}">
                                                {{ $data_country['emoji'] }} {{ $data_country['phone'] }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <!-- Phone Number Input -->
                                    <input type="tel" class="form-control" required id="phone" name="phone"
                                           value="{{ old('phone') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                تاريخ المبلاد
                            </div>
                            <div class="col-12 pt-3">
                                <input type="date" name="birth_of_date" required class="form-control"
                                       value="{{old('birth_of_date')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الدوله
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-select select2-select"  name="country_id" required>
                                    <option>اختر من فضلك</option>
                                    @foreach($countries as $country)
                                        <option @if(old('country_id')==$country->id) selected
                                                @endif value={{$country->id}}>{{$country->name}}</option>
                                    @endforeach
                                </select>

                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                كلمة المرور
                            </div>
                            <div class="col-12 pt-3">
                                <input type="password" name="password" class="form-control" required minlength="8">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الحاله
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="blocked" required>
                                    <option>اختر من فضلك</option>
                                    <option @if(old('blocked')=="0") selected @endif value="0"> مفعل</option>
                                    <option @if(old('blocked')=="1") selected @endif value="1"> غير مفعل</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-12 p-3">
                    <button class="btn btn-success" id="submitEvaluation">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection

