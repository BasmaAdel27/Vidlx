@extends('layouts.app')
@section('content')
    <main>
        <div class="modal-dialog modal-dialog-centered" style="margin: 130px auto 0px auto">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="contain" style="background-color: aliceblue;">

                        <div class="flex-heading">
                            <h1>
                                الدفع عن طريق المحفظة
                            </h1>
                        </div>

                        <div class="wallet-count">
                            <div class="image-contain">
                                <img
                                    src="{{asset('site/assetis/images/wallet/big-wallet.svg')}}"
                                    loading="lazy"
                                    alt=""
                                />
                            </div>

                            <div class="data">
                                <div class="count" id="my_wallet">
                                    <h2>الرصيد الحالى</h2>
                                    @if(auth()->user()->userWallet)
                                    <p>${{auth()->user()->userWallet->amount ?? 0}}</p>
                                    @else
                                        <p>$0</p>
                                    @endif
                                </div>

                                <div class="button-contain">
                                    <a href="{{route('deposit.payment')}}" class="custom-btn primary-btn"
                                       @if(auth()->user()->userWallet?->amount >= $order->creator->creator->price)  style="pointer-events: none; opacity: 0.5;"@endif
                                    >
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
                        <form method="post" action="{{route('pay_by_wallet',$order)}}">
                            @csrf
                            <button type="submit" class="custom-btn primary-btn w-100">
                                <span> إدفع الآن ( {{$order->creator?->creator->price}}$ ) </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </main>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('error'))
        <script>
            Swal.fire({
                title: 'success!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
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
@endpush
