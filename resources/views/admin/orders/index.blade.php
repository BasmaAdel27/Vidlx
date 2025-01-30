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
                            <th>ملاحظات العميل</th>
                            <th>الحالة</th>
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
                                <td>{{__('lang.'.$order->status)}}</td>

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
                                @unlessrole('creator|editor')
                                        @if($order->status == 'new')
                                            <div class="button-container" style="margin: 10px auto;">
                                                <a href="{{route('creator.decline_order', $order->id)}}"
                                                   class="btn btn-outline-danger btn-sm font-small mx-1">
                                                    <span>رفض</span>
                                                </a>
                                            </div>
                                        @endif
                                        @can('orders-delete')
                                        @if(in_array($order->status, ['delivered', 'declined','canceled','completed']))
                                        <form method="POST" action="{{route('admin.orders.destroy',$order)}}"
                                              class="d-inline-block">@csrf @method("DELETE")
                                            <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                                    onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                                <span class="fas fa-trash "></span> حذف
                                            </button>
                                        </form>
                                       @endif
                                            @if(in_array($order->status,['editing','delivered']))
                                            <a href="{{$order->getFirstMediaUrl('product_video')}}" download>
                                            <span class="btn  btn-primary btn-sm font-small mx-1">
                                                تنزيل الفيديو
                                            </span>
                                            </a>
                                            @endif
                                    @endcan
                                @endunlessrole
                                        @can('orders-update')
                                            @role('creator')
                                            @if($order->status == 'new')
                                                <div class="button-container" style="margin: 10px auto;">
                                                    <a href="{{route('creator.accept_order', $order->id)}}"
                                                       class="btn btn-outline-success btn-sm font-small mx-1">
                                                        <span>قبول</span>
                                                    </a>
                                                    <a href="{{route('creator.decline_order', $order->id)}}"
                                                       class="btn btn-outline-danger btn-sm font-small mx-1">
                                                        <span>رفض</span>
                                                    </a>
                                                </div>
                                            @elseif($order->status == 'creating')
                                                <div class="button-container" style="margin: 10px auto;">
                                                    <a href="#"
                                                       data-bs-toggle="modal"
                                                       data-bs-target="#uploadVideoModal_{{ $order->id }}"
                                                       class="btn btn-outline-success btn-sm font-small mx-1">
                                                        <span>تنفيذ الخدمة</span>
                                                    </a>
                                                </div>
                                            @endif
                                            @endrole

                                            @role('editor')
                                            @if($order->status == 'editing')
                                                <div class="button-container" style="margin: 10px auto;">
                                                    <a href="#"
                                                       data-bs-toggle="modal"
                                                       data-bs-target="#uploadVideoModal_{{ $order->id }}"
                                                       class="btn btn-outline-success btn-sm font-small mx-1">
                                                        <span>تنفيذ الخدمة</span>
                                                    </a>
                                                    <a href="{{ $order->getFirstMediaUrl('product_video') }}" download>
                                                        <span class="btn btn-primary btn-sm font-small mx-1">تنزيل الفيديو</span>
                                                    </a>
                                                </div>
                                            @endif
                                            @endrole

                                            <div class="modal fade" id="uploadVideoModal_{{ $order->id }}" tabindex="-1"
                                                 aria-labelledby="uploadVideoModalLabel_{{ $order->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="uploadVideoModalLabel_{{ $order->id }}">رفع الفيديو</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('admin.orders.updates', $order) }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('put')
                                                            @if($order->status == 'creating')
                                                                <input type="hidden" name="status" value="editing">
                                                            @elseif($order->status == 'editing')
                                                                <input type="hidden" name="status" value="delivered">
                                                            @endif
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="videoFile_{{ $order->id }}">اختر الفيديو:</label>
                                                                    <input type="file" class="form-control" id="videoFile_{{ $order->id }}"
                                                                           name="product_video" accept="video/*" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer" style="margin: 20px">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                                <button type="submit" class="btn btn-success">رفع الفيديو</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endcan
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
                                <td colspan="12" class="text-center">لا يوجد بيانات</td>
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


