@extends('layouts.app')

@section('content')

<div class="container">

    <div class="alert alert-success">

        Payment Successful

    </div>

    <h3>
        Order #{{ $order->order_number }}
    </h3>

    <p>
        Transaction:
        {{ $order->payment_transaction_id }}
    </p>

</div>

@endsection