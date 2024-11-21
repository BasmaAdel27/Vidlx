@extends('layouts.admin')
@section('styles')

    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/intlTelInput.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('site/assets/css/style.css') }}"/>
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
                ['url' => route('admin.clients.index'), 'title' => 'صناع المحتوى', 'isactive' => false],
                ['url' => '#', 'title' => 'تعديل المستخدم :'.' '.$client->name , 'isactive' => true],
            ];
        @endphp


        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST" action="{{route('admin.clients.update',$client)}}">
                @csrf
                @method("PUT")
                <div class="col-12  p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 px-3 py-3">
                            <span class="fas fa-info-circle"></span> تعديل  المستخدم
                        </div>
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>

                    <div class="col-12 p-3 row">
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الاسم
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="name" required minlength="3"  maxlength="190" class="form-control" value="{{$client->name}}" >
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                البريد الالكتروني
                            </div>
                            <div class="col-12 pt-3">
                                <input type="email" name="email" required class="form-control"  value="{{$client->email}}" >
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
                                    value="{{$client->phone}}"
                                />
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                كلمة المرور
                            </div>
                            <div class="col-12 pt-3">
                                <input type="password" name="password"  class="form-control"  minlength="8" >
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الحاله
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="blocked" required>
                                    <option>اختر من فضلك</option>
                                    <option @if($client->blocked=="0") selected @endif value="0"> مفعل</option>
                                    <option @if($client->blocked=="1") selected @endif value="1"> غير مفعل</option>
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
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Initialize intlTelInput on both phone input fields
            const input = document.querySelector("#telephone");

            const iti = intlTelInput(input, {
                initialCountry: "eg",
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


