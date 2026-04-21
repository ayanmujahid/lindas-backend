<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email</title>
</head>
<body>
    <p>You have received new order!</p>
    <p><a href="{{ url('/invoice/' . $user->id . '/' . $order->order_number) }}" >Click here to check the invoice. </a></p>
    <br/>
    <h3>Order Details</h3>
    <p>Order#: {{$order->order_number}}</p>
    <p>Products Amount: ${{$order->sub_total}}</p>
    <p>Discount: {{$order->coupon_discount}}</p>
    <p>Shipping Amount: ${{$order->order_number}}</p>
    <p>Total Amount: ${{$order->total_amount}}</p>

    <br>
    <h3>Customer Detail:</h3>
    <p>Name : {{$user->name}}</p>
    <p>Email : {{$user->email}}</p>

    <br/>
    <h3>Shipping Detail</h3>
    <p>Name: {{$order->first_name}} {{$order->last_name}}</p>
    <p>Address1: {{$order->address1}}</p>
    <p>Address2: {{$order->address2}}</p>
    <p>{{$order->city}} {{$order->state}} {{$order->postcode}}</p>

    <br/>

    @php
        $order_products = $order->Products;
    @endphp
    @if($order_products)
        <h3>Products detail</h3>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Custom product</th>
                </tr>
            </thead>
            <tbody border="1">
                @if($order_products)
                    @foreach($order_products as $product)
                        <tr>
                            <td>{{$product->product_name}}</td>
                            <td>{{$product->quantity}}</td>
                            <td>{{$product->price}}</td>
                            <td>{{$product->is_custom == 0 ? 'No' : 'Yes'}}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    @endif
</body>
</html>