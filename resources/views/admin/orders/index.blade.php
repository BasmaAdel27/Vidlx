@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.orders.index', isset($status) ? ['status' => $status] : []),
                'title' => 'الطلبات ' . (isset($status) ? '(' . __('lang.' . $status) . ')' : ''),
                'isactive' => true],
                            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-user-circle"></span>الطلبات
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                </div>
                <div class="col-12 divider" style="min-height: 2px;"></div>
            </div>

            <div class="col-12 py-2 px-2 row">
                <div class="col-12 col-lg-4 p-2">
                    <form method="GET">
                        <input type="hidden" name="status" value="{{ request('status') }}">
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
                            <th>الحالة</th>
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
                                <td>{{__('lang.'.$order->status)}}</td>


                                <td>
                                    @can('orders-read')
                                        <a href="{{route('admin.orders.show',[$order,'status'=>$order->status])}}">
                                            <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                                <span class="fas fa-search "></span> التفاصيل
                                            </span>
                                        </a>
                                    @endcan
                                @unlessrole('creator|editor')
                                        @can('orders-delete')
                                        @if(in_array($order->status, ['delivered', 'declined']))
                                        <form method="POST" action="{{route('admin.orders.destroy',$order)}}"
                                              class="d-inline-block">@csrf @method("DELETE")
                                            <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                                    onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                                <span class="fas fa-trash "></span> حذف
                                            </button>
                                        </form>
                                       @endif
                                    @endcan
                                @endunlessrole
                                @hasrole('creator|editor')
                                    @can('orders-update')
                                        @if(in_array($order->status,['new','creating']))
                                            <a href="{{route('admin.orders.edits',$order)}}">
                                                <span class="btn  btn-outline-success btn-sm font-small mx-1">
                                                    <span class="fas fa-wrench "></span> تعديل
                                                </span>
                                            </a>
                                        @else
                                            @role('editor')
                                                @if(in_array($order->status,['editing']))
                                                    <a href="{{route('admin.orders.edits',$order)}}">
                                                <span class="btn  btn-outline-success btn-sm font-small mx-1">
                                                    <span class="fas fa-wrench "></span> تعديل
                                                </span>
                                                    </a>
                                                @endif
                                            @endrole
                                                <a href="{{$order->getFirstMediaUrl('product_video')}}" download>
                                            <span class="btn  btn-primary btn-sm font-small mx-1">
                                                تنزيل الفيديو
                                            </span>
                                                </a>
                                        @endif
                                    @endcan
                                @endhasrole

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">لا يوجد بيانات</td>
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


