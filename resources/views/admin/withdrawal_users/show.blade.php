@extends('layouts.admin')
@section('content')
    <div class=" p-3">
        <x-bread-crumb :breads="[
    ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
    ['url' => $withdrawRequestUser->user_type == 'client' ? route('admin.withdrawal_requests_users.index') : route('admin.withdrawal_requests.index'),
     'title' => $withdrawRequestUser->user_type == 'client' ? 'طلبات سحب رصيد المستخدميين' : 'طلبات سحب رصيد صناع المحتوى ',
     'isactive' => false],
    ['url' => '#', 'title' => $withdrawRequestUser->user->name, 'isactive' => true],
]">
        </x-bread-crumb>


    </div>
    <div class="col-12 py-5 rounded-2" style="text-align: center;background: var(--background-1);margin-top: -5px;">
        <div class="col-12" style="display:flex;justify-content: center;">
            <img src="{{$withdrawRequestUser->user->getUserAvatar()}}" style="width:130px;height: 130px;border-radius: 50%;">
        </div>
        <div class="col-12 p-2 text-center" style="overflow:auto;">
            الاسم : {{$withdrawRequestUser->user->name}} <br>
            البريد الالكتروني : {{$withdrawRequestUser->user->email}}<br>
            رقم الجوال : {{$withdrawRequestUser->user->phone}}<br>
            رصيد المحفظه :
            {{ $withdrawRequestUser->user_type == 'client' ? $withdrawRequestUser->user->userWallet->amount : $withdrawRequestUser->user->creatorWallet->amount }}
            <br>
        </div>
    </div>
    <div class="col-12 py-0 px-3 row">
        <div class="col-12  pt-2" style="min-height: 80vh">
            <div class="container mt-4">
                <div class="card">
                    <div class="card-header">
                        <h2>تفاصيل الطلب</h2>
                    </div>
                    <div class="card-body">
                        @if($withdrawRequestUser)
                            @if($withdrawRequestUser->withdraw_type =='bank_transfer')
                            <table class="table table-bordered">
                                <tr>
                                    <th>طريقة السحب</th>
                                    <td>{{$withdrawRequestUser->withdraw_type }}</td>
                                </tr>
                                <tr>
                                    <th>الدوله</th>
                                    <td>{{$withdrawRequestUser->country }}</td>
                                </tr>
                                <tr>
                                    <th>اسم صاحب الحساب</th>
                                    <td>{{$withdrawRequestUser->account_name}}</td>
                                </tr>
                                <tr>
                                    <th>رقم الحساب</th>
                                    <td>{{ $withdrawRequestUser->account_number }}</td>
                                </tr>
                                <tr>
                                    <th>swift</th>
                                    <td>{{ $withdrawRequestUser->swift }}</td>
                                </tr>
                                <tr>
                                    <th>المبلغ</th>
                                    <td>{{ $withdrawRequestUser->amount }}</td>
                                </tr>

                            </table>
                            @elseif($withdrawRequestUser->withdraw_type =='spacerimit')
                                <table class="table table-bordered">
                                    <tr>
                                        <th>طريقة السحب</th>
                                        <td>{{$withdrawRequestUser->withdraw_type }}</td>
                                    </tr>
                                    <tr>
                                        <th>البريد الإلكتروني</th>
                                        <td>{{$withdrawRequestUser->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>المبلغ</th>
                                        <td>{{ $withdrawRequestUser->amount }}</td>
                                    </tr>

                                </table>
                            @elseif($withdrawRequestUser->withdraw_type =='cryptocurrencies')
                                <table class="table table-bordered">
                                    <tr>
                                        <th>طريقة السحب</th>
                                        <td>{{$withdrawRequestUser->withdraw_type }}</td>
                                    </tr>
                                    <tr>
                                        <th>الشبكه</th>
                                        <td>{{$withdrawRequestUser->network }}</td>
                                    </tr>
                                    <tr>
                                        <th>عنوان المحفظه</th>
                                        <td>{{$withdrawRequestUser->wallet_title }}</td>
                                    </tr>
                                    <tr>
                                        <th>المبلغ</th>
                                        <td>{{ $withdrawRequestUser->amount }}</td>
                                    </tr>

                                </table>
                            @endif
                        @endif
                            @if($withdrawRequestUser->status == 'pending')
                                <form action="{{$withdrawRequestUser->user_type == 'client'? route('admin.withdrawal_users.accept', $withdrawRequestUser->id) :route('admin.withdrawal.accept', $withdrawRequestUser->id)}}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success btn-sm">قبول</button>
                                </form>

                                <form action="{{$withdrawRequestUser->user_type == 'client'? route('admin.withdrawal_users.decline', $withdrawRequestUser->id) :route('admin.withdrawal.decline', $withdrawRequestUser->id)}}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">رفض</button>
                                </form>
                            @else
                                @can('withdraw_request_users-delete')
                                    <form method="POST" action="{{route('admin.withdrawal_requests_users.destroy',$withdrawRequestUser)}}"
                                          class="d-inline-block">@csrf @method("DELETE")
                                        <button class="btn  btn-outline-danger btn-sm font-small mx-1"
                                                onclick="var result = confirm('هل أنت متأكد من عملية الحذف ؟');if(result){}else{event.preventDefault()}">
                                            <span class="fas fa-trash "></span> حذف
                                        </button>
                                    </form>
                                @endcan
                            @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@endsection
