@extends('layouts.main')

@section('content')
<div class="container py-5 text-center">
    <h1>Payment Successful</h1>
    <p>Your order has been placed successfully.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
</div>
@endsection