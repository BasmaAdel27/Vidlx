@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '#', 'title' => 'محفظه صناع المحتوى', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-info-circle"></span>   محفظه صناع المحتوى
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
                            <th>اسم صانع المحتوى</th>
                            <th>القيمه</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($creator_wallets as $creator_wallet)
                            <tr>
                                <td>{{$creator_wallet->id}}</td>
                                <td>{{$creator_wallet->user->name}}</td>
                                <td>{{$creator_wallet->amount}}</td>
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
                {{$creator_wallets->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection


