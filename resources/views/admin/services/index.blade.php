@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        <x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => route('admin.services.index') , 'title' => 'خدمتنا' , 'isactive' => true],
		]">
        </x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-list"></span>	خدماتنا
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    <div class="col-12 col-lg-4 p-2 text-lg-end">
                        @can('services-create')
                            <a href="{{route('admin.services.create')}}">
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
                            <th>العنوان</th>
                            <th>الصوره</th>
                            <th>الوصف</th>
                            <th>الحالة</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($services as $service)
                            <!-- Inside your table row -->
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$service->title}}</td>
                                <td>
                                    <a href="{{$service->getServiceImage()}}" target="_blank">
                                        <img src="{{$service->getServiceImage()}}" style="width:40px">
                                    </a>
                                </td>
                                <td>
                                    {{ Str::limit($service->description, 50) }}
                                    @if(strlen($service->description) > 50)
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#descriptionModal"
                                           data-description="{{ $service->description }}">
                                            مشاهدة المزيد
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if($service)
                                        <div class="form-switch">
                                            <input name="id" class="form-check-input change_service_status"
                                                   type="checkbox"
                                                   id="flexSwitchCheckDefault"
                                                   {{ old('is_active', $service->is_active ?? 1) == "1" ? "checked" : "" }}
                                                   style="width: 50px;height:25px"
                                                   value="0" data-id="{{$service->id}}">
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @can('services-update')
                                        <a href="{{route('admin.services.edit', $service)}}">
                                        <span class="btn btn-outline-success btn-sm font-small mx-1">
                                            <span class="fas fa-wrench"></span> تعديل
                                        </span>
                                        </a>
                                    @endcan

                                    @can('services-delete')
                                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="d-inline-block">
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

                            <!-- Modal for displaying the full description -->
                            <div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="descriptionModalLabel">الوصف</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <<<!-- Full description content will be set here via JavaScript -->>>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="margin: 20px 20px;">إغلاق</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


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
                {{$services->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        $('.change_service_status').on('change', function () {
            $.ajax({
                url: "{{route('admin.services.change_status')}}",
                method: "POST",
                data: {_token: "{{csrf_token()}}", id: $(this).attr('data-id')}
            }).done(function (res) {
                toastr.success('تم التعديل بنجاح');
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var descriptionModal = document.getElementById('descriptionModal');
            descriptionModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var description = button.getAttribute('data-description');
                var modalBody = descriptionModal.querySelector('.modal-body');
                modalBody.textContent = description;
            });
        });
    </script>
@endpush
