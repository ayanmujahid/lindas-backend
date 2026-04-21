@component('mail::message')
# New Order #{{$order->tracking_id}}

New order has received, kindly check the backend

Thanks,<br>
{{ config('app.name') }}
@endcomponent
