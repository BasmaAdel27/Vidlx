@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <div class="col-12 col-lg-12 p-0 ">
            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST"
                  action="{{route('admin.notifications.storeNotification')}}">
                @csrf
                {{--                <input type="hidden" name="user_id" value="{{request()->get('user_id')}}">--}}
                <div class="col-12 col-12 p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 px-3 py-3">
                            <span class="fas fa-info-circle"></span> إرسال إشعار
                        </div>
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>
                    <div class="col-12 p-3 row">

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                نوع الإشعار
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="notification_type" id="notification_type" required>
                                    <option disabled selected>اختر من فضلك</option>
                                    <option @if(old('notification_type')=="whatsapp") selected @endif value="whatsapp">
                                        واتس اب
                                    </option>
                                    <option @if(old('notification_type')=="email") selected @endif value="email"> بريد
                                        إلكتروني
                                    </option>
                                    <option @if(old('notification_type')=="all") selected @endif value="all"> الكل
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                ارسال الى ..
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control select2-select" name="send_to" id="send_to" required>
                                    <option>اختر من فضلك</option>
                                    <option @if(old('send_to')=="creators") selected @endif value="creators">صناع
                                        المحتوى
                                    </option>
                                    <option @if(old('send_to')=="clients") selected @endif value="clients"> اصحاب
                                        العلامة التجارية
                                    </option>
                                    <option @if(old('send_to')=="all") selected @endif value="all"> الكل</option>
                                    <option @if(old('send_to')=="rejects") selected @endif value="rejects"> صناع المحتوى
                                        المرفوضيين
                                    </option>
                                    <option @if(old('send_to')=="done") selected @endif value="done"> منفذي الخدمات
                                    </option>
                                    <option @if(old('send_to')=="no_orders") selected @endif value="no_orders"> لم ينفذ
                                        خدمات
                                    </option>
                                    <option @if(old('send_to')=="creator") selected @endif value="creator"> صانع محتوى
                                        معين
                                    </option>
                                    <option @if(old('send_to')=="client") selected @endif value="client">صاحب علامة
                                        تجارية معين
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- Date Inputs (Hidden by Default) -->
                        <div class="col-12 pt-3" id="date_filter_wrapper" style="display: none;">
                            <div class="row">
                                <div class="col-6">
                                    <label>من تاريخ:</label>
                                    <input type="date" class="form-control" name="from_date" id="from_date">
                                </div>
                                <div class="col-6">
                                    <label>إلى تاريخ:</label>
                                    <input type="date" class="form-control" name="to_date" id="to_date">
                                </div>
                            </div>
                        </div>


                        <div class="col-12 pt-3" id="creator_select_wrapper" style="display: none;">
                            <select class="form-control select2-select" name="creator_id" id="creator_select">
                                <option value="">اختر صانع المحتوى</option>
                            </select>
                        </div>
                        <div class="col-12 pt-3" id="client_select_wrapper" style="display: none;">
                            <select class="form-control select2-select" name="client_id" id="client_select">
                                <option value="">اختر صاحب علامة تجارية</option>
                            </select>
                        </div>
                        <div class="col-12 col-lg-6 p-2" id="subject_field" style="display: none;">
                            <div class="col-12">
                                عنوان الإشعار
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" class="form-control" name="subject" placeholder="أدخل عنوان الإشعار"
                                       value="{{ old('subject') }}">
                            </div>
                        </div>

                        <div class="col-12 col-lg-12 p-2">
                            <div class="col-12">
                                محتوى الإشعار
                            </div>
                            <div class="col-12 pt-3">
                                <textarea name="description" class="form-control editor" style="min-height:150px"
                                          required>{{old('description')}}</textarea>
                            </div>
                        </div>
                        {{--                        <div class="col-12 p-2">--}}
                        {{--                            <div class="col-12">--}}
                        {{--                                مرفقات--}}
                        {{--                            </div>--}}
                        {{--                            <div class="col-12 pt-3">--}}
                        {{--                                <input type="file" name="files[]" multiple class="form-control">--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}
                    </div>
                </div>
                <div class="col-12 p-3">
                    <button class="btn btn-success" id="submitEvaluation">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#send_to").on("change", function () {
                let selectedValue = $(this).val();

                if (selectedValue === "done" || selectedValue === "no_orders") {
                    $("#date_filter_wrapper").fadeIn(); // Show the date inputs
                } else {
                    $("#date_filter_wrapper").fadeOut(); // Hide the date inputs
                }
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            function toggleSubjectField() {
                let selectedValue = $("#notification_type").val();
                if (selectedValue === "email" || selectedValue === "all") {
                    $("#subject_field").show();
                } else {
                    $("#subject_field").hide();
                }
            }

            toggleSubjectField();

            $("#notification_type").on("change", function () {
                toggleSubjectField();
            });
        });

        $(document).ready(function () {
            $("#send_to").on("change", function () {
                let selectedValue = $(this).val();

                if (selectedValue === "creator") {
                    $("#creator_select_wrapper").fadeIn(); // Show the creator dropdown

                    // Make an AJAX request to fetch creators
                    $.ajax({
                        url: "{{ route('admin.getCreators') }}", // Backend route to fetch creators
                        type: "GET",
                        success: function (response) {
                            $("#creator_select").empty(); // Clear existing options
                            $("#creator_select").append('<option disabled selected>اختر صانع المحتوى</option>');

                            // Loop through creators and add them as options
                            $.each(response.creators, function (key, creator) {
                                $("#creator_select").append('<option value="' + creator.id + '">' + creator.name + '</option>');
                            });
                        },
                        error: function () {
                            alert("حدث خطأ أثناء جلب البيانات، حاول مرة أخرى");
                        }
                    });
                } else {
                    $("#creator_select_wrapper").fadeOut(); // Hide the creator dropdown
                }
            });
        });

        $(document).ready(function () {
            $("#send_to").on("change", function () {
                let selectedValue = $(this).val();

                if (selectedValue === "client") {
                    $("#client_select_wrapper").fadeIn(); // Show the creator dropdown

                    // Make an AJAX request to fetch creators
                    $.ajax({
                        url: "{{ route('admin.getClients') }}", // Backend route to fetch creators
                        type: "GET",
                        success: function (response) {
                            $("#client_select").empty(); // Clear existing options
                            $("#client_select").append('<option disabled selected>اختر صاحب علامة تجارية</option>');

                            // Loop through creators and add them as options
                            $.each(response.clients, function (key, client) {
                                $("#client_select").append('<option value="' + client.id + '">' + client.name + '</option>');
                            });
                        },
                        error: function () {
                            alert("حدث خطأ أثناء جلب البيانات، حاول مرة أخرى");
                        }
                    });
                } else {
                    $("#client_select_wrapper").fadeOut(); // Hide the creator dropdown
                }
            });
        });
    </script>
@endpush
