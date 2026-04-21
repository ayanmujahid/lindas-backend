<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email</title>
</head>
<body>
    <p>Your has been placed Successfully!</p>
    <p><a href="{{ url('/invoice/' . $user_id . '/' . $order_number) }}" >Click here to check the invoice. </a></p>
    <!-- Other email content here -->
</body>
</html>