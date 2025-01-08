@extends('layouts.app')

@push('styles')
    <style>
        main {
            direction: ltr;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 90vh;
        }

        #payment-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }

        #payment-form {
            display: flex;
            flex-direction: column;
        }

        #card-element {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background-color: #5469d4;
            color: white;
            border: none;
            padding: 10px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #4353b8;
        }

        #error-message {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
        }

        input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f9f9f9;
        }
    </style>
@endpush

@section('content')
    <main>
        <div id="payment-container" style="  margin-top: 90px;">
            <h2>Deposit Funds</h2>
            <form id="payment-form">
                @csrf
                <div>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>
                <div style="margin-bottom: 20px;margin-top: 10px">
                    <label for="amount">Amount (USD):</label>
                    <input type="number" id="amount" name="amount" required min="10" placeholder="Minimum $10">
                </div>
                <div id="card-element"></div>
                <button id="submit">Add Now</button>
                <div id="error-message"></div>
            </form>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const stripe = Stripe('{{ env('STRIPE_KEY') }}');
        const elements = stripe.elements();
        const card = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#32325d',
                    '::placeholder': { color: '#aab7c4' },
                },
                invalid: {
                    color: '#fa755a',
                },
            },
        });

        card.mount('#card-element');

        const form = document.getElementById('payment-form');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            // Disable the submit button to prevent multiple clicks
            document.getElementById('submit').disabled = true;

            const email = document.getElementById('email').value;
            const amount = document.getElementById('amount').value;

            // Perform Stripe card validation
            const cardValidation = card._complete;

            if (!email || !amount || !cardValidation) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please fill in all required fields, including valid card details.',
                });

                // Re-enable the submit button
                document.getElementById('submit').disabled = false;
                return;
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Request PaymentIntent
                const response = await fetch('/deposit/payment/process', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ email, amount }),
                });

                const res = await response.json();

                if (!res.clientSecret) {
                    throw new Error('Unable to process payment. Please try again.');
                }

                // Confirm the card payment
                const { error, paymentIntent } = await stripe.confirmCardPayment(res.clientSecret, {
                    payment_method: {
                        card: card,
                        billing_details: { email },
                    },
                });

                if (error) {
                    throw new Error(error.message);
                }

                if (paymentIntent.status === 'succeeded') {
                    await fetch('/deposit/payment/update-status', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            status: paymentIntent.status,
                            transaction_id: paymentIntent.id,
                            amount: amount,
                        }),
                    });

                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Successful!',
                        text: 'Your deposit has been added successfully.',
                    }).then(() => {
                        window.location = document.referrer;
                    });
                }
            } catch (err) {
                console.error('Payment Error:', err);

                // Display the error message to the user
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Failed',
                    text: err.message || 'Your payment could not be processed. Please try again.',
                });

                // Re-enable the submit button
                document.getElementById('submit').disabled = false;
            }
        });
    </script>
@endpush
