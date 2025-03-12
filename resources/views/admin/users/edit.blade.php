@extends('layouts.admin')
@section('styles')

    <link rel="stylesheet" href="{{ asset('site/assets/css/lib/intlTelInput.min.css') }}"/>
    {{--    <link rel="stylesheet" href="{{ asset('site/assets/css/style.css') }}"/>--}}
    <style>
        .iti {
            padding: 0px;
        }
        .iti__flag{
            margin: 2px;
        }
    </style>
@endsection
@section('content')
<div class="col-12 p-3">
	<!-- breadcrumb -->
		<x-bread-crumb :breads="[
			['url' => url('/admin') , 'title' => 'لوحة التحكم' , 'isactive' => false],
			['url' => route('admin.users.index') , 'title' => 'المستخدمين' , 'isactive' => false],
			['url' => route('admin.users.show', $user->id) , 'title' =>  $user->name, 'isactive' => false],
			['url' => '#' , 'title' => 'تعديل' , 'isactive' => true],
		]">
		</x-bread-crumb>
	<!-- /breadcrumb -->
	<div class="col-12 col-lg-12 p-0 ">


		<form id="validate-form" class="row" enctype="multipart/form-data" method="POST" action="{{route('admin.users.update',$user)}}">
		@csrf
		@method("PUT")
		<div class="col-12 col-lg-12 p-0 main-box">
			<div class="col-12 px-0">
				<div class="col-12 px-3 py-3">
				 	<span class="fas fa-info-circle"></span> تعديل  المستخدم
				</div>
				<div class="col-12 divider" style="min-height: 2px;"></div>
			</div>
			<div class="col-12 p-3 row">


			<div class="col-12 col-lg-6 p-2">
				<div class="col-12">
					الاسم
				</div>
				<div class="col-12 pt-3">
					<input type="text" name="name" required minlength="3"  maxlength="190" class="form-control" value="{{$user->name}}" >
				</div>
			</div>
			<div class="col-12 col-lg-6 p-2">
				<div class="col-12">
					البريد الالكتروني
				</div>
				<div class="col-12 pt-3">
					<input type="email" name="email"  class="form-control"  value="{{$user->email}}" >
				</div>
			</div>
			<div class="col-12 col-lg-6 p-2">
				<div class="col-12">
					كلمة المرور
				</div>
				<div class="col-12 pt-3">
					<input type="password" name="password"  class="form-control"  minlength="8" >
				</div>
			</div>

			<div class="col-12 col-lg-6 p-2">
				<div class="col-12">
					الصورة الشخصية
				</div>
				<div class="col-12 pt-3">
					<input type="file" name="avatar"  class="filepond"  accept="image/*" >
				</div>
				<div class="col-12 p-0">
					<img src="{{$user->getUserAvatar()}}" style="width:100px;margin-top:20px">
				</div>
			</div>

                <div class="col-12 col-lg-6 p-2">
                    <div class="col-12">
                        <label for="telephone"> رقم الهاتف </label>
                    </div>
                    <div class="col-12 pt-3">
                        <input
                            class="form-control"
                            placeholder="رقم الهاتف"
                            id="telephone"
                            name="phone"
                            value="{{$user->phone}}"
                        />
                    </div>
                </div>
			@if(auth()->user()->can('user-roles-update'))
			<div class="col-12 col-lg-6 p-2">
				<div class="col-12">
					الصلاحية
				</div>
				<div class="col-12 pt-3">
					<select class="form-control select2-select" name="roles[]" multiple required>
						@foreach($roles as $role)
							<option value="{{$role->id}}" @if($user->hasRole($role->name)) selected @endif>{{$role->display_name}}</option>
						@endforeach
					</select>
				</div>
			</div>
			@endif
			<div class="col-12 col-lg-6 p-2">
				<div class="col-12">
					نبذة
				</div>
				<div class="col-12 pt-3">
					<textarea  name="bio" maxlength="5000" class="form-control" style="min-height:150px">{{$user->bio}}</textarea>
				</div>
			</div>
			<div class="col-12 col-lg-6 p-2">
				<div class="col-12">
					محظور
				</div>
				<div class="col-12 pt-3">
					<select class="form-control" name="blocked">
						<option @if($user->blocked=="0") selected @endif value="0">لا</option>
						<option @if($user->blocked=="1") selected @endif value="1">نعم</option>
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
@push('scripts')
    <script src="{{ asset('site/assets/js/lib/intlTelInput.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Initialize intlTelInput on both phone input fields
            const input = document.querySelector("#telephone");

            const iti = intlTelInput(input, {
                initialCountry: "jo",
                separateDialCode: true,
                nationalMode: false,
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                countrySearch: true,
                formatAsYouType: true,
                containerClass: "form-control",
            });
            // Update the input field with the full phone number
            function updateFullPhone() {
                input.value = iti.getNumber();
            }


            // Trigger updates on input changes and country selection changes
            input.addEventListener("input", updateFullPhone);
            input.addEventListener("countrychange", updateFullPhone);

        });

    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush
