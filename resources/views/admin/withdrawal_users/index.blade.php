@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '#', 'title' => 'طلبات سحب رصيد المستخدمين', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-sack-dollar"></span>طلبات سحب رصيد المستخدمين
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
                            <th>اسم المستخدم</th>
                            <th>طريقة السحب</th>
                            <th>القيمه</th>
                            <th>تاريخ السحب</th>
                            <th>الحالة</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>{{$request->id}}</td>
                                <td>{{$request->user->name}}</td>
                                <td>{{$request->withdraw_type}}</td>
                                <td>{{$request->amount}}</td>
                                <td>{{$request->created_at}}</td>
                                <td>{{__('lang.'.$request->status)}}</td>
                                <td>
                                    @if($request->status == 'pending')
                                        <form action="{{ route('admin.withdrawal_users.accept', $request->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm">قبول</button>
                                        </form>

                                        <form action="{{ route('admin.withdrawal_users.decline', $request->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">رفض</button>
                                        </form>
                                    @else
                                        @can('withdraw_request_users-delete')
                                            <form method="POST" action="{{route('admin.withdrawal_requests_users.destroy',$request)}}"
                                                  class="d-inline-block">@csrf @method("DELETE")
                                                <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                                        onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                                    <span class="fas fa-trash "></span> حذف
                                                </button>
                                            </form>
                                        @endcan
                                    @endif
                                        @can('withdraw_request_users-read')
                                            <a href="{{route('admin.withdrawal_requests_users.show',$request->id)}}">
                                        <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                            <span class="fas fa-search "></span> عرض
                                        </span>
                                            </a>
                                        @endcan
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
                {{$requests->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection


