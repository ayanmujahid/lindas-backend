<h3> You have received a new Subscription </h3>
@if(isset($name) || isset($email))
    <table border="1">
        <tbody>
            <tr>
                <td>Name</td>
                <td>@if(isset($name)) {{$name}} @endif</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>@if(isset($email)) {{$email}} @endif</td>
            </tr>
        </tbody>
    </table>
@endif