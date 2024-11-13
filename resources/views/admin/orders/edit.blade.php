@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.orders.my_orders'), 'title' => 'الطلبات', 'isactive' => false],
                ['url' => '#', 'title' => $order->product_name , 'isactive' => true],
            ];
        @endphp


        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST" action="{{route('admin.orders.updates',$order)}}">
                @csrf
                @method("PUT")
                <div class="col-12  p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 px-3 py-3">
                            <span class="fas fa-info-circle"></span> تعديل  الطلب
                        </div>
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>

                    <div class="col-12 p-3 row">
                        @if($order->status == 'creating')
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                تحميل الفيديو
                            </div>
                            <div class="col-12 pt-3">
                                <input type="file" name="product_video"  class="filepond" required  accept="video/*" >
                            </div>
                            <div class="col-12 p-0">

                            </div>
                        </div>

                        @endif
                            <div class="col-12 col-lg-6 p-2">
                                <div class="col-12">
                                    الحاله
                                </div>
                                <div class="col-12 pt-3">
                                    <select class="form-control" name="status" required>
                                        <option>اختر من فضلك</option>

                                        @if($order->status == "new")
                                            <option @if($order->status == "new") selected @endif value="new" disabled>حديث</option>
                                            <option value="creating">لدى صانع المحتوى</option>
                                        @endif

                                        @if($order->status == "creating")
                                            <option value="creating" selected disabled>لدى صانع المحتوى</option>
                                            <option value="editing">لدى مصمم الفيديو</option>
                                        @endif

                                        @if($order->status == "editing")
                                            <option value="editing" selected disabled>لدى مصمم الفيديو</option>
                                            <option value="delivered">تم التسليم</option>
                                            <option value="declined">تم الرفض</option>
                                        @endif
                                    </select>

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


