@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.services.index'), 'title' => 'خدمتنا', 'isactive' => false],
                ['url' => '#', 'title' => $service->title, 'isactive' => true],
            ];
        @endphp


        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST" action="{{route('admin.services.update',$service)}}">
                @csrf
                @method("PUT")
                <div class="col-12  p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>
                    <div class="col-12 p-3 row">


                        @foreach($locales as $locale)
                            <div class="col-12 col-lg-6 p-2">
                                <div class="col-12">
                                    العنوان_{{$locale}}
                                </div>
                                <div class="col-12 pt-3">
                                    <input type="text" name="{{$locale}}[title]" required minlength="5"   class="form-control" value="{{$service->translate($locale)->title}}" >
                                </div>
                            </div>
                        @endforeach
                        @foreach($locales as $locale)
                            <div class="col-12 col-lg-6 p-2">
                                <div class="col-12">
                                    الوصف_{{$locale}}
                                </div>
                                <div class="col-12 pt-3">
                                    <textarea  name="{{$locale}}[description]" required minlength="20"   class="form-control"  >{{$service->translate($locale)->description}}</textarea>
                                </div>
                            </div>
                        @endforeach

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الصوره
                            </div>
                            <div class="col-12 pt-3">
                                <input type="file" name="service_image" class="filepond" accept="image/*">
                            </div>
                            <div class="col-12 p-0">
                                @if ($service->getServiceImage('service_image'))
                                    <img src="{{ $service->getFirstMediaUrl('service_image') }}" alt="service_image" style="width: 100px; height: auto;">
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الحاله
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="is_active" required>
                                    <option>اختر من فضلك</option>
                                    <option @if($service->is_active=="0") selected @endif value="0">غير مفعل</option>
                                    <option @if($service->is_active=="1") selected @endif value="1"> مفعل</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-12 p-3">
                    <button class="btn btn-success" id="submitEvaluation">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection


