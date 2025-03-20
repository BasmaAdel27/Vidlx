@extends('layouts.admin')
@section('content')
    <div class="col-12 p-3">
        <!-- breadcrumb -->
        @php
            $breads = [
                ['url' => url('/admin'), 'title' => 'لوحة التحكم', 'isactive' => false],
                ['url' => '#', 'title' => 'طلبات سحب الرصيد', 'isactive' => true],
            ];
        @endphp

        <x-bread-crumb :breads="$breads"></x-bread-crumb>
        <!-- /breadcrumb -->
        <div class="col-12 col-lg-12 p-0 main-box">
            <div class="col-12 px-0">
                <div class="col-12 p-0 row">
                    <div class="col-12 col-lg-4 py-3 px-3">
                        <span class="fas fa-sack-dollar"></span> طلبات سحب الرصيد / رصيدي الحالي : <b style="color:red">
                            {{$creator_wallet->amount ?? 0}}
                        </b>
                    </div>
                    <div class="col-12 col-lg-4 p-0">
                    </div>
                    @if($creator_wallet && $creator_wallet->amount > 0)
                        @if($requests->isEmpty() || in_array($requests->sortBy('id')->last()->status, ['rejected', 'accepted', 'canceled']))
                            <div class="col-12 col-lg-4 p-2 text-lg-end">
{{--                                <form action="{{ route('admin.creator.withdrawal_balance') }}" method="POST"--}}
{{--                                      style="display: inline;">--}}
{{--                                    @csrf--}}
                                    <button type="button" class="btn btn-primary"    data-bs-toggle="modal"
                                            data-bs-target="#withdrawModal">
                                        <span class="fas fa-plus"></span> سحب الرصيد
                                    </button>
{{--                                </form>--}}
                            </div>
                        @endif
                    @endif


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
                            <th>طريقة السحب</th>
                            <th>القيمه</th>
                            <th>تاريخ السحب</th>
                            <th>الحالة</th>
                            <th>تحكم</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$request->withdraw_type}}</td>
                                <td>{{$request->amount}}</td>
                                <td>{{$request->created_at}}</td>
                                <td>{{__('lang.'.$request->status)}}</td>
                                <td>
                                    @if($request->status == 'pending')
                                        <form action="{{ route('admin.creator.canceled_request',$request->id) }}"
                                              method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger">
                                                إلغاء الطلب
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">لا يوجد إجراءات</span>
                                    @endif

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
                {{$requests->appends(request()->query())->render()}}
            </div>
        </div>
    </div>

    <div class="modal fade" id="withdrawModal" tabindex="-1" aria-labelledby="withdrawModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="withdrawModalLabel">سحب رصيد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="withdrawTab" role="tablist">
                        @if($creator_wallet->amount >= $settings['bankTransfer_min'])
                        <li class="nav-item" role="presentation">
                            <button class="nav-link  {{ $errors->isEmpty() ? 'active' : ($errors->hasAny(['country', 'account_name', 'account_number', 'swift', 'amount']) ? 'active' : '') }}"
                                    id="bank-tab" data-bs-toggle="tab" data-bs-target="#bank" type="button" role="tab" aria-controls="bank" aria-selected="true">
                                حساب بنكي
                            </button>
                        </li>
                        @endif
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $creator_wallet->amount < $settings['bankTransfer_min'] ? 'active' : ($errors->hasAny(['email', 'amount']) ? 'active' : '' )}}"id="other-tab"  data-bs-toggle="tab" data-bs-target="#other" type="button" role="tab" aria-controls="other" aria-selected="false">
                                محفظة SpaceRemit
                            </button>
                        </li>
                        @if($creator_wallet->amount >= $settings['usdt_min'])
                         <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $errors->hasAny(['network', 'wallet_name', 'amount']) ? 'active' : '' }}" id="crypto-tab" data-bs-toggle="tab" data-bs-target="#crypto" type="button" role="tab" aria-controls="crypto" aria-selected="false">
                                محفظة العملات الرقمية
                            </button>
                        </li>
                        @endif

                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="withdrawTabContent">
                        <!-- Bank Account -->
                        @if($creator_wallet->amount >= $settings['bankTransfer_min'])
                        <div class="tab-pane fade  {{ $errors->isEmpty() ? 'show active' : ($errors->hasAny(['country', 'account_name', 'account_number', 'swift', 'amount']) ? 'show active' : '') }}" id="bank" role="tabpanel" aria-labelledby="bank-tab">
                            <form class="form-contain w-100" method="post" action="{{ route('withdraw.bankAccount') }}" id="withdraw-form">
                                @csrf
                                <div class="form-group">
                                    <label for="">الدولة</label>
                                    <div class="form-icon select-data">
                                        <select name="country" class="form-control px-2" required>
                                            <option value="">إختر الدولة</option>
                                             @foreach($countries as $country)
                                                <option value="{{ $country['name_ar'] }}">{{ $country['name_ar'] }}</option>
                                              @endforeach
                                        </select>
                                    </div>
                                    @error('country')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="">إسم صاحب الحساب</label>
                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder="إسم صاحب الحساب"
                                            name="account_name"
                                            required
                                        />
                                    </div>
                                    @error('account_name')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="">رقم الحساب</label>
                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder="رقم الحساب"
                                            name="account_number"
                                            required
                                        />
                                    </div>
                                    @error('account_number')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="">رمز السويفت (SWIFT)</label>
                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder="رمز السويفت (SWIFT)"
                                            name="swift"
                                            required
                                        />
                                    </div>
                                    @error('swift')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="">أدخل قيمة المبلغ المراد سحبة $</label>
                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder=""
                                            min="1"
                                            name="amount"
                                            required
                                        />
                                    </div>
                                    @error('amount')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <input type="hidden" name="withdraw_type" value="bank_transfer">
                                <button
                                    type="submit"
                                    class="btn btn-outline-success w-100 mt-3"
                                >
                                    <span>سحب الرصيد</span>
                                </button>
                            </form>
                        </div>
                        @endif


                        <!-- Other Wallet -->
                        <div class="tab-pane fade show active {{($errors->hasAny(['email', 'amount']) ? 'active' : '')}}" id="other" role="tabpanel" aria-labelledby="other-tab">
                            <form class="form-contain w-100" method="post" action="{{route('withdraw.spaceRemit')}}">
                                @csrf
                                <div class="form-group">
                                    <label for="">البريد الإلكترونى</label>

                                    <div class="form-icon">
                                        <input
                                            type="email"
                                            class="form-control"
                                            placeholder="البريد الإلكترونى"
                                            name="email"
                                        />
                                    </div>
                                    @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
<br>
                                <div class="form-group">
                                    <label for=""> أدخل قيمة المبلغ المراد سحبه$</label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder=""
                                            name="amount1"
                                        />

                                    </div>
                                    @error('amount1')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <input type="hidden" name="withdraw_type" value="spaceRemit">
                                <button
                                    type="submit"
                                    class="btn btn-outline-success w-100 mt-3"
                                >
                                    <span> سحب الرصيد </span>
                                </button>
                            </form>
                        </div>

                        <!-- Digital Wallet -->
                        @if($creator_wallet->amount >= $settings['usdt_min'])
                        <div class="tab-pane fade {{$errors->hasAny(['network', 'wallet_title', 'amount'] ? 'active' : '')}}" id="crypto" role="tabpanel" aria-labelledby="crypto-tab">
                            <form class="form-contain w-100" method="post"  action="{{route('withdraw.cryptocurrencies')}}">
                                @csrf
                                <div class="form-group">
                                    <label for=""> الشبكة </label>

                                    <div class="form-icon select-data">
                                        <select name="network" class="form-control px-2" id="">
                                            <option value="RT50">RT50</option>
                                        </select>
                                    </div>
                                </div>
<br>
                                <div class="form-group">
                                    <label for="">عنوان المحفظة</label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder="أدخل عنوان المحفظة"
                                            name="wallet_title"
                                        />
                                    </div>
                                    @error('wallet_title')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
<br>
                                <div class="form-group">
                                    <label for=""> أدخل قيمة المبلغ المراد سحبة $ </label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder=""
                                            name="amount2"
                                        />

                                    </div>
                                    @error('amount2')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <input type="hidden" name="withdraw_type" value="cryptocurrencies">
                                <button
                                    type="submit"
                                    class="btn btn-outline-success w-100 mt-3"
                                >
                                    <span> سحب الرصيد </span>
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @if(session('error'))
        <script>
            Swal.fire({
                title: 'Error!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if ({{ $errors->hasAny(['country', 'account_name', 'account_number', 'swift', 'amount']) ? 'true' : 'false' }}) {
                document.querySelector('#bank-tab').click();
            } else if ({{ $errors->hasAny(['email', 'amount1']) ? 'true' : 'false' }}) {
                document.querySelector('#other-tab').click();
            } else if ({{ $errors->hasAny(['network', 'wallet_name', 'amount2']) ? 'true' : 'false' }}) {
                document.querySelector('#crypto-tab').click();
            }
        });

    </script>
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = new bootstrap.Modal(document.getElementById('withdrawModal'));
                modal.show();
            });
        </script>
    @endif
    @if(session('success_modal'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                $('#DoneModal').modal('show');

            });
        </script>
    @endif

@endsection



