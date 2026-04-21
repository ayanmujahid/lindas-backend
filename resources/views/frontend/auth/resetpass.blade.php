@extends ('layouts.main')
@section('content')

<section class="forgetpass">
    <div class="container">
        <div class="row align-items-center justify-content-center ">
            <div class="col-lg-6 my-5">
            <div class="login-form">
        			<h5>Reset Password</h5>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
        			<form action="{{route('reset.password.post')}}" method="post">
						@csrf
                        <input type="hidden" name="email_token" value="{{$token}}">
        				<input type="email" name="email" placeholder="Email Address">		
                        <input type="password" name="password" placeholder="Enter a new Password">	
                        <input type="password" name="password_confirmation" placeholder="Confrim Password">	
        				<button type="submit" class="fs-6 login-btn"><span  id="signin-link">Reset Password</span></button>
        			</form>
        			@if(session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
        		
        		</div>
            </div>
        </div>
    </div>
</section>
@endsection