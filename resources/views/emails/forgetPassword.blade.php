<div style="    text-align: center;
    background-color: #00000008;
    width: 60%;
    padding: 20px;
    margin: 0 auto;">
<h2 style="font-size: 30px; color: #000;">Forget Password Email</h1>

    <p style="font-size: 16px;color: #000;">You can reset your password from the link below:</p>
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
    color: #000;" href="{{ config('app.frontend_url') }}/reset-password?token={{ $token }}">Reset Password</a>
</div>