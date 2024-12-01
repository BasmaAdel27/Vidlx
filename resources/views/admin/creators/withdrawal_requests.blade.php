@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '#', 'title' => 'طلبات سحب الرصيد', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-sack-dollar"></span> طلبات سحب الرصيد / رصيدي الحالي : <b style="color:red">
                            {{$creator_wallet->amount ?? 0}}
                        </b>
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    @if($creator_wallet && $creator_wallet->amount > 0)
                        @if($requests->isEmpty() || in_array($requests->sortBy('id')->last()->status, ['declined', 'accepted', 'canceled']))
                            <div class="col-12 col-lg-4 p-2 text-lg-end">
                                <form action="{{ route('admin.creator.withdrawal_balance') }}" method="POST"
                                      style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        <span class="fas fa-plus"></span> سحب الرصيد
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endif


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
                            <th>القيمه</th>
                            <th>تاريخ الطلب</th>
                            <th>الحالة</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$request->amount}}</td>
                                <td>{{$request->created_at}}</td>
                                <td>{{__('lang.'.$request->status)}}</td>
                                <td>
                                    @if($request->status == 'pending')
                                        <form action="{{ route('admin.creator.canceled_request',$request->id) }}"
                                              method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger">
                                                إلغاء الطلب
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">لا يوجد إجراءات</span>
                                    @endif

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



