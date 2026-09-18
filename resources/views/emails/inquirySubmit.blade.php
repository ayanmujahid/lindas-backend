<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>New Query</title>
</head>

<body style="
    margin:0;
    padding:0;
    background-color:#0a0a0a;
    font-family:Arial, Helvetica, sans-serif;
    color:#ffffff;
">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
    style="background-color:#0a0a0a; padding:50px 20px;">

    <tr>
        <td align="center">

            <!-- MAIN CONTAINER -->
            <table width="600" cellpadding="0" cellspacing="0" border="0"
                style="
                    max-width:600px;
                    width:100%;
                    background-color:#111111;
                    border:1px solid #2b2b2b;
                ">

                <!-- GOLD TOP BORDER -->
                <tr>
                    <td style="
                        height:4px;
                        background-color:#daba67;
                        font-size:0;
                        line-height:0;
                    ">
                        &nbsp;
                    </td>
                </tr>

                <!-- HEADER -->
                <tr>
                    <td align="center" style="padding:45px 30px 35px;">

                        <div style="
                            color:#daba67;
                            font-size:13px;
                            letter-spacing:4px;
                            text-transform:uppercase;
                            margin-bottom:18px;
                        ">
                            LOVE OF FASHION
                        </div>

                        <h1 style="
                            margin:0;
                            color:#ffffff;
                            font-size:28px;
                            font-weight:600;
                            letter-spacing:1px;
                        ">
                            New Customer Query
                        </h1>

                        <div style="
                            width:60px;
                            height:2px;
                            background-color:#daba67;
                            margin:22px auto 0;
                        ">
                        </div>

                    </td>
                </tr>

                <!-- CONTENT -->
                <tr>
                    <td style="padding:10px 40px 45px;">

                        <p style="
                            margin:0 0 25px;
                            color:#cccccc;
                            font-size:15px;
                            line-height:1.8;
                            text-align:center;
                        ">
                            You have received a new query from your website.
                        </p>

                        <!-- CUSTOMER DETAILS -->
                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                            style="
                                border-collapse:collapse;
                                background-color:#181818;
                                border:1px solid #333333;
                            ">

                            <!-- FIRST NAME -->
                            <tr>
                                <td style="
                                    padding:18px 20px;
                                    color:#daba67;
                                    font-size:12px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                    letter-spacing:1px;
                                    width:35%;
                                    border-bottom:1px solid #292929;
                                ">
                                    First Name
                                </td>

                                <td style="
                                    padding:18px 20px;
                                    color:#ffffff;
                                    font-size:15px;
                                    border-bottom:1px solid #292929;
                                ">
                                    {{ $data['first_name'] ?? '-' }}
                                </td>
                            </tr>

                            <!-- LAST NAME -->
                            <tr>
                                <td style="
                                    padding:18px 20px;
                                    color:#daba67;
                                    font-size:12px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                    letter-spacing:1px;
                                    border-bottom:1px solid #292929;
                                ">
                                    Last Name
                                </td>

                                <td style="
                                    padding:18px 20px;
                                    color:#ffffff;
                                    font-size:15px;
                                    border-bottom:1px solid #292929;
                                ">
                                    {{ $data['last_name'] ?? '-' }}
                                </td>
                            </tr>

                            <!-- EMAIL -->
                            <tr>
                                <td style="
                                    padding:18px 20px;
                                    color:#daba67;
                                    font-size:12px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                    letter-spacing:1px;
                                    border-bottom:1px solid #292929;
                                ">
                                    Email
                                </td>

                                <td style="
                                    padding:18px 20px;
                                    color:#ffffff;
                                    font-size:15px;
                                    word-break:break-word;
                                    border-bottom:1px solid #292929;
                                ">
                                    {{ $data['email'] ?? '-' }}
                                </td>
                            </tr>

                            <!-- PHONE -->
                            <tr>
                                <td style="
                                    padding:18px 20px;
                                    color:#daba67;
                                    font-size:12px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                    letter-spacing:1px;
                                    border-bottom:1px solid #292929;
                                ">
                                    Phone
                                </td>

                                <td style="
                                    padding:18px 20px;
                                    color:#ffffff;
                                    font-size:15px;
                                    border-bottom:1px solid #292929;
                                ">
                                    {{ $data['phone'] ?? '-' }}
                                </td>
                            </tr>

                            <!-- MESSAGE -->
                            <tr>
                                <td style="
                                    padding:18px 20px;
                                    color:#daba67;
                                    font-size:12px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                    letter-spacing:1px;
                                    vertical-align:top;
                                ">
                                    Message
                                </td>

                                <td style="
                                    padding:18px 20px;
                                    color:#ffffff;
                                    font-size:15px;
                                    line-height:1.7;
                                    white-space:pre-line;
                                    word-break:break-word;
                                ">
                                    {{ $data['message'] ?? '-' }}
                                </td>
                            </tr>

                        </table>

                        <!-- NOTE -->
                        <p style="
                            margin:25px 0 0;
                            color:#777777;
                            font-size:12px;
                            line-height:1.6;
                            text-align:center;
                        ">
                            This message was submitted through the
                            LoveOfFashion website.
                        </p>

                    </td>
                </tr>

                <!-- FOOTER -->
                <tr>
                    <td style="
                        background-color:#0d0d0d;
                        border-top:1px solid #292929;
                        padding:25px 30px;
                        text-align:center;
                    ">

                        <div style="
                            color:#daba67;
                            font-size:12px;
                            letter-spacing:3px;
                            text-transform:uppercase;
                            margin-bottom:10px;
                        ">
                            LOVE OF FASHION
                        </div>

                        <p style="
                            margin:0;
                            color:#666666;
                            font-size:11px;
                            line-height:1.6;
                        ">
                            This is an automated notification.
                            Please do not reply to this email.
                        </p>

                    </td>
                </tr>

                <!-- GOLD BOTTOM BORDER -->
                <tr>
                    <td style="
                        height:2px;
                        background-color:#daba67;
                        font-size:0;
                        line-height:0;
                    ">
                        &nbsp;
                    </td>
                </tr>

            </table>

        </td>
    </tr>

</table>

</body>
</html>
