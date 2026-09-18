<footer class="bg-black text-[#D4AF37]">
  <div class="container mx-auto px-3 py-10">

    <div class="footer-grid grid grid-cols-4 gap-4 items-center lg:text-left">

      <!-- Left Logo -->
          <div class="flex justify-center lg:justify-start items-center">
      <img src="{{url('assets/images/logo-new.png')}}" alt="Linda Boutique"
          class="h-20 lg:h-52 object-contain">
  </div>
      <!-- Quick Links -->
      <div>
    <h4 class="text-xs lg:text-lg font-semibold mb-3" style="color:#D4AF37 !important;">
        QUICK LINKS
    </h4>

    <ul class="space-y-1 text-[13px] lg:text-sm">

        <li>
            <a href="{{route('aboutUs')}}" style="color:#D4AF37 !important;">
                About Us
            </a>
        </li>

        <li>
            <a href="{{route('faqs')}}" style="color:#D4AF37 !important;">
                FAQ
            </a>
        </li>

        <li>
            <a href="#" style="color:#D4AF37 !important;">
                Store Policy
            </a>
        </li>

        <li>
            <a href="{{route('returnPolicy')}}" style="color:#D4AF37 !important;">
                Return Policy
            </a>
        </li>

        <li>
            <a href="{{route('shipping')}}" style="color:#D4AF37 !important;">
                Shipping
            </a>
        </li>

        <li>
    <a href="https://wa.me/13479440356?text=Hi%2C%20I%27d%20like%20to%20chat%20with%20you." 
       target="_blank" 
       rel="noopener" 
       style="color:#D4AF37 !important;">
        Chat With Us
    </a>
</li>

    </ul>
</div>

<!-- Customer -->
<div>
    <h4 class="text-xs lg:text-lg font-semibold mb-3" style="color:#D4AF37 !important;">
        CUSTOMER
    </h4>

    <ul class="space-y-1 text-[13px] lg:text-sm">

        <li>
            <a href="{{route('testimonials')}}" style="color:#D4AF37 !important;">
                Reviews
            </a>
        </li>

        <li>
            <a href="#" style="color:#D4AF37 !important;">
                Wish List
            </a>
        </li>

        <li>
            <a href="{{route('checkout.index')}}" style="color:#D4AF37 !important;">
                Check Out
            </a>
        </li>

        <li>
            <a href="#" style="color:#D4AF37 !important;">
                Contact
            </a>
        </li>
        <li>
            <a href="{{route('cart.index')}}" style="color:#D4AF37 !important;">
                Cart
            </a>
        </li>
        

        <li>
            <a href="#exampleModalToggle" data-bs-toggle="modal" style="color:#D4AF37 !important;">
                Login
            </a>
        </li>

    </ul>
</div>
      <!-- Contact -->
      

      <!-- Right Logo -->
        <div class="flex justify-center lg:justify-end items-center">
    <img src="{{url('assets/images/footer-2.png')}}" alt="Love of Fashion"
      class="h-20 lg:h-52 object-contain">
  </div>

    </div>

  </div>
  <div class="text-center mt-8 text-xs lg:text-sm text-black py-3" style="background:linear-gradient(90deg, rgba(212,174,84,1) 0%, rgba(248,224,166,1) 47%, rgba(212,174,84,1) 100%) !important">
    © Love of Fashion. All rights reserved.
  </div>

  <div class="text-center py-3 flex justify-center items-center space-x-4" style="background:linear-gradient(90deg, rgba(212,174,84,1) 0%, rgba(248,224,166,1) 47%, rgba(212,174,84,1) 100%) !important">
    <!-- Visa -->
    <img src="https://cdn.jsdelivr.net/npm/credit-card-logos@1.0.5/img/card-logo-visa.svg" alt="Visa" class="h-6">
    <!-- Mastercard -->
    <img src="https://cdn.jsdelivr.net/npm/credit-card-logos@1.0.5/img/card-logo-mastercard.svg" alt="Mastercard" class="h-6">
    <!-- American Express -->
    <img src="https://cdn.jsdelivr.net/npm/credit-card-logos@1.0.5/img/card-logo-amex.svg" alt="American Express" class="h-6">
    <!-- Discover (Icons8 PNG) -->
    <img src="https://img.icons8.com/color/48/000000/discover.png" alt="Discover" class="h-6">
    <!-- PayPal (Icons8 PNG) -->
    <img src="https://img.icons8.com/color/48/000000/paypal.png" alt="PayPal" class="h-6">
    <!-- Cash App (Icons8 PNG) -->
    <img src="https://img.icons8.com/color/48/000000/cash-app.png" alt="Cash App" class="h-6">
    <!-- Zelle (Icons8 PNG) -->
    <img src="https://img.icons8.com/color/48/000000/zelle.png" alt="Zelle" class="h-6">
    <!-- Square (Icons8 PNG) -->
    <img src="https://img.icons8.com/color/48/000000/square.png" alt="Square" class="h-6">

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
        			<img src="{{url('assets/images/logo-bg1.png')}}">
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
        			<img src="{{ url('assets/images/logo-bg1.png') }}">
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
<!-- WhatsApp Floating Button -->
<a href="https://wa.me/13479440356?text=Hi%2C%20I%27d%20like%20to%20chat%20with%20you."
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with us on WhatsApp">

    <i class="fab fa-whatsapp"></i>

</a>

<style>
    @media (max-width: 767px){

    .footer-grid ul li a{
        white-space: nowrap;
        font-size: 13px;
        line-height: 22px;
    }

}
</style>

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