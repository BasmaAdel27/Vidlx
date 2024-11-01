@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        <x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => '#' , 'title' => 'أماكن التصوير' , 'isactive' => true],
		]">
        </x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-list"></span>	أماكن التصوير
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                        @can('filming_locations-create')
                            <a href="{{route('admin.filming_locations.create')}}">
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
                        @forelse($filming_locations as $filming_location)
                            <!-- Inside your table row -->
                            <tr>
                                <td>{{$filming_location->id}}</td>
                                <td>{{$filming_location->name}}</td>
                                <td>
                                    @if($filming_location)
                                        <div class="form-switch">
                                            <input name="id" class="form-check-input change_filming_location_status"
                                                   type="checkbox"
                                                   id="flexSwitchCheckDefault"
                                                   {{ old('status', $filming_location->status ?? 1) == "1" ? "checked" : "" }}
                                                   style="width: 50px;height:25px"
                                                   value="0" data-id="{{$filming_location->id}}">
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @can('filming_locations-update')
                                        <a href="{{route('admin.filming_locations.edit', $filming_location)}}">
                                        <span class="btn btn-outline-success btn-sm font-small mx-1">
                                            <span class="fas fa-wrench"></span> تعديل
                                        </span>
                                        </a>
                                    @endcan

                                    @can('filming_locations-delete')
                                        <form method="POST" action="{{ route('admin.filming_locations.destroy', $filming_location) }}" class="d-inline-block">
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
                {{$filming_locations->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        $('.change_filming_location_status').on('change', function () {
            $.ajax({
                url: "{{route('admin.filming_locations.change_status')}}",
                method: "POST",
                data: {_token: "{{csrf_token()}}", id: $(this).attr('data-id')}
            }).done(function (res) {
                toastr.success('تم التعديل بنجاح');
            });
        });
    </script>

@endpush
