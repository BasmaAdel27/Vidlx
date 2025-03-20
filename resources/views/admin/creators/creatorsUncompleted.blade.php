@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '#', 'title' => 'طلبات غير مكتملة', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-users"></span> طلبات طلبات صناع المحتوى الغير مكتملة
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

                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($creators as $creator)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$creator->name}}</td>
                                <td>{{$creator->email}}</td>
                                <td>{{ str_replace(' ','',$creator->phone) }}</td>
                                <td>

                                    <form method="POST" action="{{ route('admin.creators.changeStep', $creator) }}" class="d-inline-block">
                                        @csrf
                                        <button class="btn  btn-outline-success btn-sm font-small mx-1"
                                                onclick="var result = confirm('هل أنت متأكد من عملية التحويل ؟');if(result){}else{event.preventDefault()}">
                                            <span class="fas fa-user "></span> تحويل لصانع محتوى
                                        </button>
                                    </form>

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


