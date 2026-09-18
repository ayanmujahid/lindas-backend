@extends('layouts.main')

@section('content')

<div class="container">

    <h2>Order #{{ $order->order_number }}</h2>

    <h4>
        Total:
        ${{ number_format($order->total_amount,2) }}
    </h4>

    <div id="card-container"></div>

    <button
        id="card-button"
        class="btn btn-primary mt-3">
        Pay Now
    </button>

    <form
        id="payment-form"
        method="POST"
        action="{{ route('square.process') }}">

        @csrf

        <input
            type="hidden"
            name="source_id"
            id="source_id">

        <input
            type="hidden"
            name="order_number"
            value="{{ $order->order_number }}">
    </form>

</div>

<script src="https://sandbox.web.squarecdn.com/v1/square.js"></script>

<script>

async function initializeCard() {

    const payments = Square.payments(
        "{{ $squareAppId }}",
        "{{ $squareLocationId }}"
    );

    const card = await payments.card();

    await card.attach('#card-container');

    return card;
}

async function startPayment() {

    const card = await initializeCard();

    document
        .getElementById('card-button')
        .addEventListener('click', async function() {

            const result = await card.tokenize();

            if (result.status === 'OK') {

                document.getElementById('source_id').value =
                    result.token;

                document.getElementById('payment-form')
                    .submit();

            } else {

                alert('Card validation failed.');

                console.log(result.errors);
            }
        });
}

startPayment();

</script>

@endsection