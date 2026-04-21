<footer>
	<div class="container">
		<div class="row">
			<div class="col-md-1"></div>
			<div class="col-md-3">
				<div class="footer-logo">
					<img src="{{url('assets/images/footer-logo.png')}}">
					@if(isset($setting_value))
						@if(isset($setting_value->description))<p>{{$setting_value->description}}</p>@endif
						<div class="socia-icons">
							<ul>
								@if(isset($setting_value->instagram))<li><a href="{{$setting_value->instagram}}"><i class="fa-brands fa-instagram"></i></a></li>@endif
								@if(isset($setting_value->linkedin))<li><a href="{{$setting_value->linkedin}}"><i class="fa-brands fa-linkedin"></i></a></li>@endif
								@if(isset($setting_value->twitter))<li><a href="{{$setting_value->twitter}}"><i class="fa-brands fa-twitter"></i></a></li>@endif
								@if(isset($setting_value->youtube))<li><a href="{{$setting_value->youtube}}"><i class="fa-brands fa-youtube"></i></a></li>@endif
							</ul>
						</div>
					@endif
				</div>
			</div>
			<div class="col-md-1"></div>

			<div class="col-md-2">
				<div class="footer-links">
					<h4>quick links</h4>
					<ul>
						<li><a href="{{ route('shop') }}">Shop</a></li>
						@if(isset($global_categories))
							@foreach($global_categories as $global_categories)
								<li><a href="{{ route('shop') }}?cat={{$global_categories->slug}}">{{$global_categories->name}}</a></li>
							@endforeach
						@endif
					</ul>
				</div>
			</div>

			<div class="col-md-2">
				<div class="footer-links">
					<h4>Help Center</h4>
					<ul>
						<li><a href="javascript:void(0)">Track Order</a></li>
						<li><a href="javascript:void(0)">About </a></li>
						<li><a href="javascript:void(0)">Want To Collab</a></li>
						<li><a href="javascript:void(0)">Privacy Policy</a></li>
					</ul>
				</div>
			</div>

			<div class="col-md-2">
				<div class="footer-links">
					<h4>Contact Us</h4>
					<ul>
						@if(isset($setting_value))
							@if(isset($setting_value->contact))<li><a href="tel:{{$setting_value->contact}}"> {{$setting_value->contact}} </a></li>@endif
							@if(isset($setting_value->email)) <li><a href="mailto:{{$setting_value->contact}}"> {{$setting_value->email}} </a></li>@endif
						@endif
					</ul>
				</div>
			</div>
			<div class="col-md-1"></div>

		</div>
	</div>
	<div class="copy-right">
		<p>©2024 - <a href="javascript:void(0)">Website Design Valley</a> - All rights reserved.</p>
	</div>
</footer>



<div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
		<button type="button" class="btn-close fs-3" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-body">
        <div class="row">
        	<div class="col-md-5">
        		<div class="modal-img">
        			<img src="{{url('assets/images/modal-img-1.png')}}">
        		</div>
        	</div>
        	<div class="col-md-7">
        		<div class="login-form">
        			<h5>login</h5>
        			<form id="login-form">
						@csrf
        				<input type="email" name="email" placeholder="Email Address">
        				<input type="password" name="password" placeholder="Password">
						<div id="error-messages-login" class="fs-5 text-danger"></div>		
        				<button type="submit" class="fs-6 login-btn"><span  id="signin-link">Login</span></button>
       
        			</form>
        			<div class="remember-me">
        				<div class="container checkk-boxx">
						    <input type="checkbox" id="cbx" style="display: none;">Remember Me
						    <label for="cbx" class="check">
						        <svg width="18px" height="18px" viewBox="0 0 18 18">
						            <path d="M1,9 L1,3.5 C1,2 2,1 3.5,1 L14.5,1 C16,1 17,2 17,3.5 L17,14.5 C17,16 16,17 14.5,17 L3.5,17 C2,17 1,16 1,14.5 L1,9 Z"></path>
						            <polyline points="1 9 7 14 15 4"></polyline>
						        </svg>

						    </label>
						</div>
						<div class="forgot-pass">
							<a href="{{route('forget.password.get')}}">Forgot Password</a>
						</div>
        			</div>
        			<!-- <div class="login-btn">
						
						
        				<a href="javascript:void(0)" id="signin-link">Login</a>
        				<p>Or Sign Up With</p>
        			</div> -->
        			<!-- <div class="social-iconnss">
        				<ul>
        					<li><a href="javascript:void(0)"><img src="{{ url('assets/images/google.png') }}"></a></li>
        					<li><a href="javascript:void(0)"><img src="{{ url('assets/images/apple.png') }}"></a></li>
        					<li><a href="javascript:void(0)"><img src="{{ url('assets/images/facebook.png') }}"></a></li>
        				</ul>
        			</div> -->
        			<p class="dont-account">Don't have an account <button class="btn " data-bs-target="#exampleModalToggle2" data-bs-toggle="modal" data-bs-dismiss="modal">Sign Up For More!</button></p>
        		</div>
        	</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="exampleModalToggle2" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <button type="button" class="btn-close fs-3" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-body">
        <div class="row">
        	<div class="col-md-5">
        		<div class="modal-img">
        			<img src="{{ url('assets/images/modal-img-2.png') }}">
        		</div>
        	</div>
        	<div class="col-md-7">
        		<div class="login-form">
        			<h5>Create Account</h5>
        			<form id="register-form">
						@csrf
        				<input type="text" name="name" placeholder="Full Name" required>
        				<input type="email" name="email" placeholder="Email Address" required>
        				<input type="password" name="password" placeholder="Password" required>
						<div id="error-messages" style="color: red;" class="fs-6"></div>
						<div id="success-messages" style="color: green;" class="fs-6"></div>
						<div class="login-btn">
							<a href="javascript:void(0)" id="signup-link" class="fs-6 login-btn"><span>Sign Up</span></a>
							<!-- <button type="submit" class="fs-6 login-btn"><span  id="signin-link">Login</span></button> -->
							<!-- <p>Or Sign Up With</p> -->
						</div>
        			</form>
        			<!-- <div class="remember-me create-account">
        				<div class="container checkk-boxx">
        					<label for="cbxx" class="check">
						        <svg width="18px" height="18px" viewBox="0 0 18 18">
						            <path d="M1,9 L1,3.5 C1,2 2,1 3.5,1 L14.5,1 C16,1 17,2 17,3.5 L17,14.5 C17,16 16,17 14.5,17 L3.5,17 C2,17 1,16 1,14.5 L1,9 Z"></path>
						            <polyline points="1 9 7 14 15 4"></polyline>
						        </svg>

						    </label>
						    <input type="checkbox" id="cbxx" style="display: none;">I agree the <a href="javascript:void(0)">terms and condition</a> and <a href="javascript:void(0)">privacy policy</a>
						</div>
        			</div> -->
					
					
        			<!-- <div class="social-iconnss">
        				<ul>
        					<li><a href="javascript:void(0)"><img src="{{ url('assets/images/google.png') }}"></a></li>
        					<li><a href="javascript:void(0)"><img src="{{ url('assets/images/apple.png') }}"></a></li>
        					<li><a href="javascript:void(0)"><img src="{{ url('assets/images/facebook.png') }}"></a></li>
        				</ul>
        			</div> -->
        			<p class="dont-account">Don’t have an account <button class="btn " data-bs-toggle="modal" href="#exampleModalToggle" data-bs-dismiss="modal">Sign In</button></p>
        		</div>
        	</div>
        </div>
      </div>
      
    </div>
  </div>
</div>

<script>
    $(document).ready(function() {
        // Attach click event handler to the "Sign Up" link
        $('#signup-link').click(function(event) {
            event.preventDefault(); // Prevent the default behavior of the link
            
            // Get form data
            var formData = $('#register-form').serialize();

            // Submit form data via Ajax
            $.ajax({
                url: '{{ route("register.submit") }}', // Replace 'register.submit' with your actual route name
                type: 'POST',
                data: formData,
                success: function(response) {
                    // Handle success response
					if(response.status){
						$('#success-messages').html('Your account has been register successfully');
						setTimeout(function() {
							location.reload();
						}, 2000);
					}
                    // Optionally, you can redirect the user to another page
                    // window.location.href = '/success';
                },
				error: function(xhr, status, error) {
                    // Handle error response
                    var jsonResponse = JSON.parse(xhr.responseText);
                    if (jsonResponse.errors) {
                        var errorMessages = [];
                        $.each(jsonResponse.errors, function(field, messages) {
                            $.each(messages, function(index, message) {
                                errorMessages.push(message);
                            });
                        });
                        // Display all error messages in the error div
                        $('#error-messages').html(errorMessages.join('<br>'));
                    } else {
                        // If the error response does not contain specific error messages, log the entire response
                        console.error(jsonResponse);
                    }
                }
            });
        });



		$('#login-form').submit(function(event) {
			event.preventDefault();
			
			var formData = $(this).serialize();
			$.ajax({
				url: '{{ route("login.submit") }}', 
				type: 'POST',
				data: formData,
				success: function(response) {
					if(response.status){
						location.reload();
					}
					else{
						$('#error-messages-login').html('Invalid credentials. Please try again.');
					}
				},
				error: function(xhr, status, error) {
					$('#error-messages-login').html('Invalid credentials. Please try again.');
				}
			});
		});
    });
</script>