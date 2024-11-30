@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.gifts.index'), 'title' => 'هدايا صناع المحتوى', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-box-open"></span>هدايا صناع المحتوى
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
                            <th>الإسم</th>
                            @if(auth()->user()->type == 'admin')
                            <th>اسم صانع المحتوى</th>
                            @endif
                            <th>تفاصيل الهديه</th>
                            <th>الحالة</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($gifts as $gift)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$gift->user->name}}</td>
                                @if(auth()->user()->type == 'admin')
                                    <td>{{$gift->creator->name}}</td>
                                @endif
                                <td>
                                    {{ Str::limit($gift->gift_details, 50) }}
                                    @if(strlen($gift->gift_details) > 50)
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#descriptionModal"
                                           data-description="{{ $gift->gift_details }}">
                                            مشاهدة المزيد
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @if(auth()->user()->hasRole('creator'))
                                     @if($gift->status == 'pending')
                                        <form action="{{ route('admin.gifts.accept', $gift->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm font-small mx-1">
                                                قبول
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.gifts.reject', $gift->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm font-small mx-1">
                                                رفض
                                            </button>
                                        </form>
                                        @else
                                            {{__('lang.'.$gift->status)}}

                                        @endif
                                    @else
                                        {{__('lang.'.$gift->status)}}
                                    @endif
                                </td>
                            </tr>
                            <!-- Modal for displaying the full description -->
                            <div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="descriptionModalLabel">تفاصيل الهديه</h5>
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
                {{$gifts->appends(request()->query())->render()}}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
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



