@extends('layouts.admin')
@section('styles')

    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/intlTelInput.min.css') }}"/>
{{--    <link rel="stylesheet" href="{{ asset('site/assets/css/style.css') }}"/>--}}
    <style>
        .iti {
            padding: 0px;
        }
        .iti__flag{
            margin: 2px;
        }
    </style>
@endsection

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
                                الاسم
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="name" required minlength="3" maxlength="190"
                                       class="form-control" value="{{old('name')}}">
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
                                <label for="telephone"> رقم الهاتف </label>
                            </div>
                            <div class="col-12 pt-3">
                                <input
                                    class="form-control"
                                    placeholder="رقم الهاتف"
                                    id="telephone"
                                    name="phone"
                                    value="{{old('phone')}}"
                                />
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
                               العنوان
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="address" required class="form-control"
                                       value="{{old('address')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                تاريخ الميلاد
                            </div>
                            <div class="col-12 pt-3">
                                <input type="date" name="birth_of_date" required class="form-control"
                                       value="{{old('birth_of_date')}}">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الدولة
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
                                المدينة
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control select2-select" required id="city" name="city_id">
                                    <option value="">اختر المدينة</option>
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
                                    <option >اختر من فضلك</option>
                                    @foreach($filming_locations as $filming_location)
                                    <option
                                        value="{{$filming_location->id}}" {{ in_array($filming_location->id, old('filming_locations', [])) ? 'selected' : '' }}>
                                        {{$filming_location->name}}
                                    </option>
                                    @endforeach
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
                                تخصص صانع المحتوى
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control select2-select" name="categories[]" required
                                        multiple>
                                    <option >اختر من فضلك</option>
                                    @foreach($categories as $category)
                                        <option
                                            value="{{$category->id}}" {{ in_array($category->name, old('categories', [])) ? 'selected' : '' }}>
                                            {{$category->name}}
                                        </option>
                                    @endforeach
                                </select>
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
                                رابط تيك توك
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="tiktok" class="form-control" value="{{old('tiktok')}}">
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                رابط فيسبوك
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="facebook" class="form-control" value="{{old('facebook')}}">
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
                                قبول الهدايا
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="accept_gifts" >
                                    <option>اختر من فضلك</option>
                                    <option @if(old('accept_gifts')=="0") selected @endif value="0">مفعل</option>
                                    <option @if(old('accept_gifts')=="1") selected @endif value="1">غير مفعل</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الحالة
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
        <script src="{{ asset('site/assets/js/lib/intlTelInput.js') }}"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Initialize intlTelInput on both phone input fields
                const input = document.querySelector("#telephone");

                const iti = intlTelInput(input, {
                    initialCountry: "jo",
                    separateDialCode: true,
                    nationalMode: false,
                    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                    countrySearch: true,
                    formatAsYouType: true,
                    containerClass: "form-control",
                });
                // Update the input field with the full phone number
                function updateFullPhone() {
                    input.value = iti.getNumber();
                }


                // Trigger updates on input changes and country selection changes
                input.addEventListener("input", updateFullPhone);
                input.addEventListener("countrychange", updateFullPhone);

            });

        </script>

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

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Initialize intlTelInput on both phone input fields
                const input = document.querySelector("#telephone");

                const iti = intlTelInput(input, {
                    initialCountry: "jo",
                    separateDialCode: true,
                    nationalMode: false,
                    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                    countrySearch: true,
                    formatAsYouType: true,
                    containerClass: "form-control",
                });
                // Update the input field with the full phone number
                function updateFullPhone() {
                    input.value = iti.getNumber();
                }


                // Trigger updates on input changes and country selection changes
                input.addEventListener("input", updateFullPhone);
                input.addEventListener("countrychange", updateFullPhone);

            });

        </script>

@endsection

