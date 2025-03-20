@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '', 'title' => 'تعديل الطلبات ' ,
                'isactive' => true],
                            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-user-circle"></span>تعديل الطلبات
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                </div>
                <div class="col-12 divider" style="min-height: 2px;"></div>
            </div>

            <div class="col-12 py-2 px-2 row">
                <div class="col-12 col-lg-4 p-2">
                    <form method="GET">
                        <input type="text" name="q" value="{{ request()->get('q') }}"  class="form-control">
                    </form>
                </div>
            </div>
            <div class="col-12 p-3" style="overflow:auto">
                <div class="col-12 p-0">


                    <table class="table table-bordered  table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم الطلب</th>
                            <th> المستخدم</th>
                            <th>صانع المحتوى</th>
                            <th>طريقة الدفع</th>
                            <th>اسم المنتج</th>
                            <th>نوع الفيديو</th>
                            <th>نشر الفيديو لدى صانع المحتوى</th>
                            <th>ملاحظات العميل</th>
                            <th>تاريخ الإنشاء</th>
                            <th>تاريخ التعديل</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$order->id}}</td>
                                <td>{{$order->user->name}}</td>
                                <td>{{$order->creator->name}}</td>
                                <td>{{$order->payment_method_type}}</td>
                                <td>{{$order->product_name}}</td>
                                <td>
                                    {{$order->video_type}}</td>
                                <td>
                                    @if($order->add_video_to_creator)
                                        نعم
                                    @else
                                        لا
                                    @endif
                                </td>
                                <td>
                                    @if($order->modification_note)
                                        <button type="button" class="btn btn-outline-danger"  data-bs-toggle="modal" data-bs-target="#Modal_{{$order->id}}">
                                            الملاحظات
                                        </button>
                                    @endif
                                </td>

                                <td>{{$order->created_at}}</td>
                                <td>{{$order->updated_at}}</td>
                                <td>
                                    @can('orders-read')
                                        <a href="{{route('admin.orders.show',[$order,'status'=>$order->status])}}">
                                            <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                                <span class="fas fa-search "></span> التفاصيل
                                            </span>
                                        </a>
                                    @endcan

                                            <div class="button-container" style="margin: 10px auto;">
                                                <a href="{{route('admin.accept_modifyOrder', $order->id)}}"
                                                   class="btn btn-outline-success btn-sm font-small mx-1" style="margin-bottom: 8px;">
                                                    <span>قبول</span>
                                                </a>
                                                <a href="{{route('admin.decline_modifyOrder', $order->id)}}"
                                                   class="btn btn-outline-danger btn-sm font-small mx-1">
                                                    <span>رفض</span>
                                                </a>

                                    </div>

                                </td>

                            </tr>
                            <div class="modal fade" id="Modal_{{$order->id}}" tabindex="-1" role="dialog" aria-labelledby="addRecordModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            {{$order->modification_note}}
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin: 20px;">إغلاق</button>
                                        </div>
                                    </div>
                                </div>
                            </div>                        @empty
                            <tr>
                                <td colspan="13" class="text-center">لا يوجد بيانات</td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 p-3">
                {{$orders->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection


