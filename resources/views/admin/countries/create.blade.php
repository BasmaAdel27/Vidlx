@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        <x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => route('admin.countries.index') , 'title' => 'الدول' , 'isactive' => false],
			['url' => '#' , 'title' =>  'اضافة دوله', 'isactive' => true],
		]">
        </x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 ">


            <form id="validate-form" class="row" enctype="multipart/form-data" method="POST" action="{{route('admin.countries.store')}}">
                @csrf

                <div class="col-12 p-0 main-box">
                    <div class="col-12 px-0">
                        <div class="col-12 px-3 py-3">
                            <span class="fas fa-info-circle"></span>	إضافة جديد
                        </div>
                        <div class="col-12 divider" style="min-height: 2px;"></div>
                    </div>
                    <div class="col-12 p-3 row">

                        @foreach($locales as $locale)
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                الاسم_{{$locale}}
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="{{$locale}}[name]" required minlength="3"  maxlength="190" class="form-control" value="{{old("$locale.name")}}" >
                            </div>
                        </div>
                        @endforeach
                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                كود الدوله
                            </div>
                            <div class="col-12 pt-3">
                                <input type="text" name="phone_code"  class="form-control"  value="{{old('phone_code')}}" >
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 p-2">
                            <div class="col-12">
                                علم الدوله
                            </div>
                            <div class="col-12 pt-3">
                                <select class="form-control select2-select" name="emoji">
                                    <option>اختر من فضلك</option>
                                @foreach($countries as $country)
                                    <option @if(old('emoji')==$country['emoji']) selected @endif value={{$country['emoji']}}>{{$country['emoji']}} {{$country['name_ar']}}</option>
                                    @endforeach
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
