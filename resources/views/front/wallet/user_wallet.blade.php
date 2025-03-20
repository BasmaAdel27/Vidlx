@extends('layouts.app')

@section('title', 'المحفظه')

@section('content')

<main>
    <section class="wallet general-section patterns large-section">
        <div class="container">
            <div class="heading text-center">
                <h1>
                    محفظة

                    <span> Vidlx </span>
                </h1>
            </div>

            <div class="row">
                <div class="col-lg-6 col-12 mx-auto">
                    <div class="wallet-count">
                        <div class="image-contain">
                            <img
                                src="{{asset('site/assets/images/wallet/big-wallet.svg')}}"
                                loading="lazy"
                                alt=""
                            />
                        </div>

                        <div class="data">
                            <div class="count">
                                <h2>الرصيد الحالى</h2>

                                <p>$ {{$wallet ? $wallet->amount : 0}}</p>
                            </div>

                            <div class="button-contain">
                                <a
                                    href="#"
                                    type="button"
                                    data-toggle="modal"
                                    data-target="#takeMoneyModal"
                                    class="custom-btn dark-btn"
                                    @if(!$wallet ||$wallet->amount == 0)
                                        style="pointer-events: none; opacity: 0.5;"
                                    @endif
                                >
                                    <img
                                        src="{{asset('site/assets/images/wallet/top-arrow.svg')}}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <span> سحب </span>
                                </a>

                                <a href="{{route('deposit.payment')}}" class="custom-btn primary-btn">
                                    <img
                                        src="{{asset('site/assets/images/wallet/down_arrow.svg')}}"
                                        loading="lazy"
                                        alt=""
                                    />

                                    <span> إيداع </span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="heading small-heading">
                        <h1>أخر المعاملات</h1>
                    </div>
                    @forelse($withdraw_requests as $withdraw_request)
                        <div class="wallet-data">
                            <div class="icon @if($withdraw_request->deposit == false) red @else green @endif">
                                <img
                                    src="@if($withdraw_request->deposit == false) {{asset('site/assets/images/wallet/top-arrow.svg')}}
                                         @else {{asset('site/assets/images/wallet/down_arrow.svg')}} @endif"
                                    loading="lazy"
                                    alt=""
                                />
                            </div>

                            <div class="data">
                                @if($withdraw_request->deposit)
                                    <h2>+{{$withdraw_request->amount}} $</h2>
                                @else
                                    <h2>-{{$withdraw_request->amount}} $</h2> <span>({{__('lang.'.$withdraw_request->status)}})</span>
                                @endif

                                <p>{{$withdraw_request->created_at->format('d/m/Y')}}</p>
                            </div>
                        </div>
                    @empty
                        <div class="row empty">
                            <div class="col-lg-12 col-12 mx-auto">
                                <div class="empty-data">
                                    <img src="{{ asset('site/assets/images/icons/empty.svg') }}" loading="lazy" alt="" />
                                    <h2>لا يوجد بيانات لعرضها</h2>
                                </div>
                            </div>
                        </div>
                    @endforelse

                </div>
            </div>
            {{ $withdraw_requests->links() }}
        </div>
    </section>
</main>

<div
    class="modal fade"
    id="takeMoneyModal"
    tabindex="-1"
    aria-labelledby="takeMoneyModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog large-modal modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1>سحب رصيد</h1>

                <a
                    href="#"
                    type="button"
                    class="close-popup"
                    data-dismiss="modal"
                    aria-label="Close"
                >
                    <span aria-hidden="true">&times;</span>
                </a>
            </div>

            <div class="modal-body">
                <div class="contain">
                    <h1 class="small-heading">طريقة السحب</h1>

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        @if($wallet->amount >= $settings['bankTransfer_min'])
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link {{ $errors->isEmpty() ? 'active' : ($errors->hasAny(['country', 'account_name', 'account_number', 'swift', 'amount']) ? 'active' : '') }}"
                                id="home-tab"
                                data-toggle="tab"
                                href="#home"
                                role="tab"
                                aria-controls="home"
                                aria-selected="true"
                            >
                                حساب بنكى
                            </a>
                        </li>
                        @endif
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link {{ $errors->hasAny(['email', 'amount']) ? 'active' : '' }}"
                                id="profile-tab"
                                data-toggle="tab"
                                href="#profile"
                                role="tab"
                                aria-controls="profile"
                                aria-selected="false"
                            >
                                محفظة SpaceRemit
                            </a>
                        </li>
                        @if($wallet->amount >= $settings['usdt_min'])
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link {{ $errors->hasAny(['network', 'wallet_name', 'amount']) ? 'active' : '' }}"
                                id="profile2-tab"
                                data-toggle="tab"
                                href="#profile2"
                                role="tab"
                                aria-controls="profile2"
                                aria-selected="false"
                            >
                                محفظة عملات رقمية
                            </a>
                        </li>
                         @endif
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        @if($wallet->amount >= $settings['bankTransfer_min'])
                        <div
                            class="tab-pane fade  {{ $errors->isEmpty() ? 'show active' : ($errors->hasAny(['country', 'account_name', 'account_number', 'swift', 'amount']) ? 'show active' : '') }}"
                            id="home"
                            role="tabpanel"
                            aria-labelledby="home-tab"
                        >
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
                                    <label for="">أدخل قيمة المبلغ المراد سحبة</label>
                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder=""
                                            min="1"
                                            name="amount"
                                            required
                                        />
                                        <span class="data">$</span>
                                    </div>
                                    @error('amount')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <input type="hidden" name="withdraw_type" value="bank_transfer">
                                <button
                                    type="submit"
                                    class="custom-btn primary-btn w-100 mt-3"
                                >
                                    <span>سحب الرصيد</span>
                                </button>
                            </form>
                        </div>
                        @endif

                        <div
                            class="tab-pane fade show active {{($errors->hasAny(['email', 'amount']) ? 'active' : '')}}"
                            id="profile"
                            role="tabpanel"
                            aria-labelledby="profile-tab"
                        >
                            <form class="form-contain w-100" method="post" action="{{route('withdraw.spaceRemit')}}">
                                @csrf
                                <div class="form-group">
                                    <label for="">البريد الإلكترونى</label>

                                    <div class="form-icon">
                                        <img
                                            src="{{asset('site/assets/images/contact/email.svg')}}"
                                            loading="lazy"
                                            class="icon"
                                            alt=""
                                        />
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

                                <div class="form-group">
                                    <label for=""> أدخل قيمة المبلغ المراد سحبة </label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder=""
                                            name="amount1"
                                        />

                                        <span class="data"> $ </span>
                                    </div>
                                    @error('amount1')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <input type="hidden" name="withdraw_type" value="spaceRemit">
                                <button
                                    type="submit"
                                    class="custom-btn primary-btn w-100 mt-3"
                                >
                                    <span> سحب الرصيد </span>
                                </button>
                            </form>
                        </div>
                        @if($wallet->amount >= $settings['usdt_min'])
                        <div
                            class="tab-pane fade {{$errors->hasAny(['network', 'wallet_title', 'amount'] ? 'active' : '')}}"
                            id="profile2"
                            role="tabpanel"
                            aria-labelledby="profile2-tab"
                        >
                            <form class="form-contain w-100" method="post"  action="{{route('withdraw.cryptocurrencies')}}">
                                @csrf
                                <div class="form-group">
                                    <label for=""> الشبكة </label>

                                    <div class="form-icon select-data">
                                        <select name="network" class="form-control px-2" id="">
                                            <option value="RT20">RT20</option>
                                        </select>
                                    </div>
                                </div>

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

                                <div class="form-group">
                                    <label for=""> أدخل قيمة المبلغ المراد سحبة </label>

                                    <div class="form-icon">
                                        <input
                                            type="text"
                                            class="form-control px-2"
                                            placeholder=""
                                            name="amount2"
                                        />

                                        <span class="data"> $ </span>
                                    </div>
                                    @error('amount2')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <input type="hidden" name="withdraw_type" value="cryptocurrencies">
                                <button
                                    type="submit"
                                    class="custom-btn primary-btn w-100 mt-3"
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
</div>

<!--sucess modal -->
<div
    class="modal fade"
    id="DoneModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="DoneModal"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="contain">
                    <img src="{{asset('site/assets/images/icons/done.svg')}}" loading="lazy" alt="" />

                    <!-- <img src="assets/images/icons/error.svg" loading="lazy" alt="" /> -->

                    <h1>
                        تم ارسال طلبك بنجاح
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                document.querySelector('#home-tab').click();
            } else if ({{ $errors->hasAny(['email', 'amount1']) ? 'true' : 'false' }}) {
                document.querySelector('#profile-tab').click();
            } else if ({{ $errors->hasAny(['network', 'wallet_name', 'amount2']) ? 'true' : 'false' }}) {
                document.querySelector('#profile2-tab').click();
            }
        });

    </script>
    @if ($errors->any())
        <script>
                document.addEventListener('DOMContentLoaded', function () {
                    $('#takeMoneyModal').modal('show');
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

@endpush
