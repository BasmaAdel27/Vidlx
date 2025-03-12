@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '#', 'title' => 'طلبات قبول صناع المحتوى', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-users"></span> طلبات قيول صناع المحتوى
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>

                </div>
                <div class="col-12 divider" style="min-height: 2px;"></div>
            </div>

            <div class="col-12 py-2 px-2 row">
                <div class="col-12 col-lg-4 p-2">
                    <form method="GET">
                        <input type="text" name="q" class="form-control" placeholder="بحث ... "
                               value="{{request()->get('q')}}">
                    </form>
                </div>
            </div>
            <div class="col-12 p-3" style="overflow:auto">
                <div class="col-12 p-0">


                    <table class="table table-bordered  table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>البريد الالكتروني</th>
                            <th>الجوال</th>
                            <th>الدولة / المدينة</th>
                            <th>فيديو التقديم</th>
                            <th>الحالة</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($creators as $creator)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$creator->name}}</td>
                                <td>{{$creator->email}}</td>
                                <td>{{$creator->phone}}</td>
                                <td>{{$creator->country?->name}} / {{$creator->city?->name}}</td>
                                <td>
                                    @if($creator->getFirstMediaUrl('videos'))
                                        <a href="{{$creator->getFirstMediaUrl('videos')}}" download>
                                            <span class="btn btn-primary btn-sm font-small mx-1">
                                                تنزيل الفيديو
                                            </span>
                                        </a>
                                    @else
                                        <span class="btn btn-danger btn-sm font-small mx-1 alert-danger">
                                                لم يتم رفع فيديو
                                            </span>
                                    @endif
                                </td>
                                <td>
                                    @if($creator->creator?->step=='2')

                                        <form action="{{ route('admin.creators.accept', $creator->id) }}" method="POST"
                                              style="display: inline;">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-outline-success btn-sm font-small mx-1">
                                                قبول
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-outline-danger btn-sm font-small mx-1"
                                                data-bs-toggle="modal" data-bs-target="#rejectModal-{{ $creator->id }}">
                                            رفض
                                        </button>

                                        <!-- Rejection Modal -->
                                        <div class="modal fade" id="rejectModal-{{ $creator->id }}" tabindex="-1"
                                             aria-labelledby="rejectModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.creators.reject', $creator->id) }}"
                                                          method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="rejectModalLabel">سبب الرفض</h5>
                                                            <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Rejection Reason Input -->
                                                            <div class="mb-3">
                                                                <label for="reason" class="form-label">سبب الرفض</label>
                                                                <textarea class="form-control" id="reason"
                                                                          name="reason_for_reject" rows="3"
                                                                          required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-outline-success"
                                                                    data-bs-dismiss="modal" style="margin: 20px 20px">
                                                                إغلاق
                                                            </button>
                                                            <button type="submit" class="btn btn-outline-danger">تأكيد
                                                                الرفض
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif(!$creator->creator)
                                        <span class="red">لم يكتمل التسجيل</span>
                                    @else
                                        <!-- Display Status and Rejection Reason Link -->
                                        <span>تم الرفض/</span>
                                        <a href="#" data-bs-toggle="modal"
                                           data-bs-target="#reasonModal-{{ $creator->id }}">
                                            <span>سبب الرفض</span>
                                        </a>

                                        <!-- Modal for Rejection Reason -->
                                        <div class="modal fade" id="reasonModal-{{ $creator->id }}" tabindex="-1"
                                             aria-labelledby="reasonModalLabel-{{ $creator->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="reasonModalLabel-{{ $creator->id }}">سبب الرفض</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- Display the rejection reason if available, otherwise show a default message -->
                                                        <p>{{ $creator->creator->reason_for_reject ?? 'لم يتم تقديم سبب للرفض.' }}</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-success"
                                                                data-bs-dismiss="modal" style="margin: 20px 20px;">إغلاق
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{route('admin.creators.destroy',$creator)}}"
                                          class="d-inline-block">@csrf @method("DELETE")
                                        <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                                onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                            <span class="fas fa-trash "></span> حذف
                                        </button>
                                    </form>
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
                {{$creators->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection


