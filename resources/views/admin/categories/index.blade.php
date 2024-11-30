@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        <x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => '#' , 'title' => 'التصنيفات' , 'isactive' => true],
		]">
        </x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-list"></span>	التصنيفات
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                        @can('categories-create')
                            <a href="{{route('admin.categories.create')}}">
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
                            <th>الاسم</th>
                            <th>الحاله</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($categories as $category)
                            <!-- Inside your table row -->
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$category->name}}</td>
                                <td>
                                    @if($category)
                                        <div class="form-switch">
                                            <input name="id" class="form-check-input change_category_status"
                                                   type="checkbox"
                                                   id="flexSwitchCheckDefault"
                                                   {{ old('status', $category->status ?? 1) == "1" ? "checked" : "" }}
                                                   style="width: 50px;height:25px"
                                                   value="0" data-id="{{$category->id}}">
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @can('categories-update')
                                        <a href="{{route('admin.categories.edit', $category)}}">
                                        <span class="btn btn-outline-success btn-sm font-small mx-1">
                                            <span class="fas fa-wrench"></span> تعديل
                                        </span>
                                        </a>
                                    @endcan

                                    @can('categories-delete')
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline-block">
                                            @csrf
                                            @method("DELETE")
                                            <button class="btn btn-outline-danger btn-sm font-small mx-1"
                                                    onclick="return confirm('هل أنت متأكد من عملية الحذف ؟');">
                                                <span class="fas fa-trash"></span> حذف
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
                {{$categories->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        $('.change_category_status').on('change', function () {
            $.ajax({
                url: "{{route('admin.categories.change_status')}}",
                method: "POST",
                data: {_token: "{{csrf_token()}}", id: $(this).attr('data-id')}
            }).done(function (res) {
                toastr.success('تم التعديل بنجاح');
            });
        });
    </script>

@endpush
