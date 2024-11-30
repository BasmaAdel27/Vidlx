@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        <x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => route('admin.countries.index') , 'title' => 'الدول' , 'isactive' => true],
		]">
        </x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-users"></span>	الدول
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                        @can('countries-create')
                            <a href="{{route('admin.countries.create')}}">
                                <span class="btn btn-primary"><span class="fas fa-plus"></span> إضافة جديد</span>
                            </a>
                        @endcan
                    </div>
                </div>
                <div class="col-12 divider" style="min-height: 2px;"></div>
            </div>

            <div class="col-12 py-2 px-2 row">
                <div class="col-12 col-lg-4 p-2">
                    <form method="GET">
                        <input type="text" name="q" class="form-control" placeholder="بحث ... " value="{{request()->get('q')}}">
                    </form>
                </div>
            </div>
            <div class="col-12 p-3" style="overflow:auto">
                <div class="col-12 p-0" style="min-width:1100px;min-height: 600px;">


                    <table class="table table-bordered  table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الدوله</th>
                            <th>كود الدوله</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($countries as $country)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$country->name}}</td>
                                <td>{{$country->phone_code}}</td>
                                <td>
                                    @can('countries-read')
                                        <a href="{{route('admin.countries.show',$country)}}">
                                        <span class="btn  btn-outline-primary btn-sm font-small mx-1">
                                            <span class="fas fa-search "></span> المدن
                                        </span>
                                        </a>
                                    @endcan
                                        @can('countries-update')
                                            <a href="{{route('admin.countries.edit',$country)}}">
                                            <span class="btn  btn-outline-success btn-sm font-small mx-1">
                                                <span class="fas fa-wrench "></span> تعديل
                                            </span>
                                            </a>
                                        @endcan


                                        @can('countries-delete')
                                            <form method="POST" action="{{route('admin.countries.destroy',$country)}}" class="d-inline-block">@csrf @method("DELETE")
                                                <button class="btn  btn-outline-danger btn-sm font-small mx-1" onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                                    <span class="fas fa-trash "></span> حذف
                                                </button>
                                            </form>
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
                {{$countries->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection
