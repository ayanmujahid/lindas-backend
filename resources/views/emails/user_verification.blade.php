<!DOCTYPE html>
<html>
<head>
    <title>Account Verification</title>
</head>
<body>
    <div style="    text-align: center;
    background-color: #00000008;
    width: 60%;
    padding: 20px;
    margin: 0 auto;">
        <h2 style="font-size: 30px; color: #000;">Your Account Is Verfied</h2>
    <p style="font-size: 16px;color: #000;"><strong>Name:</strong> {{ $user->name }}</p>
    <p style="font-size: 16px;color: #000;"><strong>Email:</strong> {{ $user->email }}</p>
    <p style="font-size: 16px;color: #000;"><strong>Phone:</strong> {{ $user->phone }}</p>
    <p style="font-size: 16px;color: #000;"><strong>Business Name:</strong> {{ $user->legal_business_name }}</p>
    <p style="font-size: 16px;color: #000;">You Can Login Your Email And Password!</p>
    <a style=" color: #000;   font-family: sans-serif;
    padding: 10px 30px;
    text-decoration: unset;
    text-transform: uppercase;
    font-weight: 800;
    border-radius: 6px;
    display: inline-flex
;
    align-items: center;
    font-size: 14px;
    background-color: #ff9600;
    color: #000;" href="{{ config('app.frontend_url') }}/login">LOGIN</a>
    </div>
</body>
</html>
