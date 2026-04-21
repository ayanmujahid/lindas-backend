<h3> You have received a new query </h3>
@if(isset($data))
    <table border="1">
        <tbody>
            <tr>
                <td>First name</td>
                <td>@if(isset($data['first_name'])) {{$data['first_name']}} @endif</td>
            </tr>
            <tr>
                <td>Last name</td>
                <td>@if(isset($data['last_name'])) {{$data['last_name']}} @endif</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>@if(isset($data['email'])) {{$data['email']}} @endif</td>
            </tr>
            <tr>
                <td>Phone</td>
                <td>@if(isset($data['phone'])) {{$data['phone']}} @endif</td>
            </tr>
            <tr>
                <td>Message</td>
                <td>@if(isset($data['message'])) {{$data['message']}} @endif</td>
            </tr>
        </tbody>
    </table>
@endif