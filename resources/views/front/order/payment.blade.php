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
            padding: 10px;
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
        form#payment-form div {
            margin-bottom: 20px;
        }

        input[type="email"] {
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

<div id="payment-container">
    <h2>Vidlx</h2>
    <form id="payment-form">
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div id="card-element"></div> <!-- A Stripe Element will be inserted here. -->
        <button id="submit"> $ {{$order->creator?->creator->price}} ادفع الان </button>
        <?php
        $creator=\App\Models\Creator::where('user_id',$order->creator->id)->first();
        ?>
        <div id="error-message"></div>
    </form>
</div>
</main>

@endsection
@push('scripts')
    <script src="https://js.stripe.com/v3/"></script>
    <!-- Include SweetAlert CSS and JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    // Ensure the form element is declared before you use it
    const form = document.getElementById('payment-form');

    // Set your publishable key here
    const stripe = Stripe('{{ env('STRIPE_KEY') }}');
    const elements = stripe.elements();
    const card = elements.create('card');

    // Add the card Element to the form
    card.mount('#card-element');

    // Add an event listener for the form submission
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        // Get CSRF token from the meta tag
        const email = document.getElementById('email').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const orderPrice = {{ $order->creator->creator->price }} * 100;  // Ensure this is a valid variable or value

        // Send a request to the backend to create a PaymentIntent and get the clientSecret
       const response = await fetch('/payment/process', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,  // Add CSRF token here
            },
            body: JSON.stringify({
                    price: orderPrice,
                    order_id: {{$order->id}} ,// Send the price as part of the request
                    email: email, // Include email in the request
                }),
        }); const res = await response.json();

        // Extract the clientSecret from the response
        const { clientSecret } = res;
        // Confirm the payment with the client secret
        const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
            payment_method: {
                card: card,
                billing_details: {
                    email: email, // Add email to the billing details
                },
            }
        });

        // Handle any errors that occur during the payment process
        if (error) {
            document.getElementById('error-message').innerText = error.message;
            // Optional: Confirm with the user before deleting the order
            Swal.fire({
                icon: 'error',
                title: 'Payment Failed',
                text: 'Your payment could not be processed. The order will be deleted.',
                confirmButtonText: 'OK',
            }).then(async () => {
                // Delete the order
                await fetch('/order/delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        order_id: {{$order->id}}, // Send order ID to delete it
                    }),
                });

                window.location.href = `/order/{{$creator->id}}`;            });

        } else if (paymentIntent.status === 'succeeded') {

            Swal.fire({
                icon: 'success',
                title: 'Payment Successful!',
                text: 'Your payment was processed successfully.',
                confirmButtonText: 'OK',
            });
            const updateResponse = await fetch('/payment/update-order-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    order_id: {{$order->id}}, // Send order ID
                    status: paymentIntent.status, // Set the status to 'paid'
                    transaction_id:paymentIntent.id
                }),


            }).then(() => {
                // Redirect to a "Thank You" page
                window.location.href = '/all-orders';
            });
            // Log the response from the update request for debugging
            const updateRes = await updateResponse.json();
            if (updateRes.success) {
                alert('Order status updated to paid.');
            } else {
                alert('Failed to update order status.');
            }
        }
    });
</script>
@endpush

