@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.creators.index'), 'title' => 'صناع المحتوى', 'isactive' => false],
                ['url' => '#', 'title' => 'اضافه', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST"
                  action="{{route('admin.creators.store')}}">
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
                                الجنسيه
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="nationality" required
                                       class="form-control" value="{{old('nationality')}}">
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
                                    <select class="form-select form-control" id="countryCode" name="phone_code"
                                            style="max-width: 100px;">
                                        <option>اختر الكود</option>
                                        @foreach($data_countries as $data_country)
                                            <option @if(old('phone_code') == $data_country['phone']) selected
                                                    @endif value="{{ $data_country['phone'] }}">
                                                {{ $data_country['emoji'] }} {{ $data_country['phone'] }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <!-- Phone Number Input -->
                                    <input type="tel" class="form-control"  id="phone" name="phone"
                                           value="{{ old('phone') }}">
                                </div>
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
                                الصورة الشخصية
                            </div>
                            <div class="col-12 pt-3">
                                <input type="file" name="avatar" class="filepond" accept="image/*">
                            </div>
                            <div class="col-12 p-0">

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
                                <select class="form-select select2-select" id="country" name="country_id" required>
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
                                المدينه
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control select2-select" required id="city" name="city_id">
                                    <option value="">اختر المدينه</option>
                                </select>

                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                طريقه التصوير
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="method_of_filming" required>
                                    <option>اختر من فضلك</option>
                                    <option @if(old('method_of_filming')=="camera") selected @endif value="camera">
                                        كاميرا
                                    </option>
                                    <option @if(old('method_of_filming')=="mobile") selected @endif value="mobile">
                                        هاتف
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                اماكن التصوير
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control select2-select" name="filming_locations[]" required
                                        multiple>
                                    <option>اختر من فضلك</option>
                                    <option
                                        value="home" {{ in_array('home', old('filming_locations', [])) ? 'selected' : '' }}>
                                        المنزل
                                    </option>
                                    <option
                                        value="car" {{ in_array('car', old('filming_locations', [])) ? 'selected' : '' }}>
                                        السياره
                                    </option>
                                    <option
                                        value="office" {{ in_array('office', old('filming_locations', [])) ? 'selected' : '' }}>
                                        المكتب
                                    </option>
                                    <option
                                        value="street" {{ in_array('street', old('filming_locations', [])) ? 'selected' : '' }}>
                                        الشارع
                                    </option>
                                    <option
                                        value="kitchen" {{ in_array('kitchen', old('filming_locations', [])) ? 'selected' : '' }}>
                                        المطبخ
                                    </option>
                                    <option
                                        value="cosmetic_corner" {{ in_array('cosmetic_corner', old('filming_locations', [])) ? 'selected' : '' }}>
                                        زاويه التجميل
                                    </option>
                                    <option
                                        value="beach" {{ in_array('beach', old('filming_locations', [])) ? 'selected' : '' }}>
                                        الشاطئ
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                السعر مقابل (60-90) ثانيه
                            </div>
                            <div class="col-12 pt-3">
                                <input type="number" name="price" required min="0" step="1" class="form-control"
                                       value="{{old('price')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                عدد المتابعيين
                            </div>
                            <div class="col-12 pt-3">
                                <input type="number" name="followers_num" min="0" step="1" required class="form-control"
                                       value="{{old('followers_num')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                تخصص صانع المحتوى
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="specialization" required class="form-control"
                                       value="{{old('specialization')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                رابط انستجرام
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="instagram" class="form-control" value="{{old('instagram')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                رابط لينكدان
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="linkedin" class="form-control" value="{{old('linkedin')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                رابط سناب شات
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="snapchat" class="form-control" value="{{old('snapchat')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                رابط منصه اكس
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="twitter" class="form-control" value="{{old('twitter')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الحاله
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="blocked" required>
                                    <option>اختر من فضلك</option>
                                    <option @if(old('blocked')=="0") selected @endif value="0">مفعل</option>
                                    <option @if(old('blocked')=="1") selected @endif value="1">غير مفعل</option>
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
@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>

        $(document).ready(function () {
            // On change of country dropdown
            var getCitiesBaseUrl = "{{ route('admin.get.cities', ['country_id' => 'PLACEHOLDER']) }}";
            $('#country').on('change', function () {
                var countryId = $(this).val();
                var getCitiesUrl = getCitiesBaseUrl.replace('PLACEHOLDER', countryId);
                // If a country is selected, make the AJAX request
                if (countryId) {
                    $.ajax({

                        url: getCitiesUrl,
                        type: "GET",
                        dataType: "json",
                        success: function (data) {
                            // Empty the city dropdown before populating it
                            $('#city').empty();
                            $('#city').append('<option value="" class="select2-select">اختر المدينه</option>');

                            // Populate cities dropdown with the response data
                            $.each(data, function (key, value) {
                                $('#city').append('<option value="' + key + '">' + value + '</option>');
                            });
                        },
                        error: function () {
                            alert('Error loading cities.');
                        }
                    });
                } else {
                    // If no country is selected, reset the city dropdown
                    $('#city').empty();
                    $('#city').append('<option value="">اختر المدينه</option>');
                }
            });
        });
    </script>
@endsection

