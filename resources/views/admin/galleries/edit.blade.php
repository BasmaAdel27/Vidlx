@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => route('admin.galleries.index'), 'title' => 'معرض أعمال (vidlex)', 'isactive' => false],
                ['url' => '#', 'title' => 'تعديل', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST" action="{{route('admin.galleries.update',$gallery)}}">
                @csrf
                @method("PUT")

                <div class="col-12  p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 px-3 py-3">
                            <span class="fas fa-info-circle"></span> إضافة جديد
                        </div>
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>
                    <div class="col-12 p-3 row">


                        @foreach($locales as $locale)
                            <div class="col-12 col-lg-6 p-2">
                                <div class="col-12">
                                    العنوان_{{$locale}}
                                </div>
                                <div class="col-12 pt-3">
                                    <input type="text" name="{{$locale}}[title]"  minlength="5"   class="form-control" value="{{$gallery->translate($locale)->title}}" >
                                </div>
                            </div>
                        @endforeach
                        @foreach($locales as $locale)
                            <div class="col-12 col-lg-6 p-2">
                                <div class="col-12">
                                    الوصف_{{$locale}}
                                </div>
                                <div class="col-12 pt-3">
                                    <textarea name="{{$locale}}[description]"  minlength="20"   class="form-control" >{{$gallery->translate($locale)->description}}</textarea>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                تحميل الفيديو
                            </div>
                            <div class="col-12 pt-3">
                                <input type="file" name="video"  class="filepond"   accept="video/*" >
                            </div>
                            <div class="col-12 p-0">
                                <video width="100%" controls>
                                    <source src="{{ $gallery->getFirstMediaUrl('galleries')}}" type="video/mp4">
                                </video>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                التصنيف
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control select2-select" name="categories[]" required
                                        multiple>
                                    <option >اختر من فضلك</option>
                                    @php
                                        $selectedCategories = json_decode($gallery->categories ?? '[]', true);
                                    @endphp
                                    @foreach($categories as $category)
                                        <option
                                            value="{{$category->id}}" {{in_array($category->id, $selectedCategories ?? []) ? 'selected' : '' }}>
                                            {{$category->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الحاله
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control" name="is_active" required>
                                    <option>اختر من فضلك</option>
                                    <option @if($gallery->is_active =="0") selected @endif value="0">غير مفعل</option>
                                    <option @if($gallery->is_active=="1") selected @endif value="1"> مفعل</option>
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


