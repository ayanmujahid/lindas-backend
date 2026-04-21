<header class="">
	<div class="container">
	<div class="row align-items-center">
		<div class="col-lg-3">
		 <div class="logo">
			<a href="{{ route('/') }}"><img src="{{url('assets/images/logo.png')}}"></a>
		  </div>
	    </div>
		
		<div class="col-lg-5">
		 <div class="">
			<ul class="d-flex align-items-center justify-content-evenly naver">
				<li><a href="{{ route('/') }}">Home</a></li>
				<li><a href="{{ route('shop') }}">explore</a></li>
				{{-- <li><a href="javascript:void">collection</a></li>  --}}
				<li><a href="{{ route('trending') }}">trending</a></li>
			</ul>
		  </div>
	   </div>
	   <div class="col-lg-4">
		<div class="positionar">
			<ul class="d-flex align-items-center justify-content-center ">
				@auth
					<li><a class="btn " href="{{route('profile.show')}}" ><img src="{{url('assets/images/profile.png')}}"></a></li>
				@else
					<li><a class="btn " data-bs-toggle="modal" href="#exampleModalToggle" role="button"><img src="{{url('assets/images/profile.png')}}"></a></li>
				@endauth
				
				<li><a href="{{ route('cart.index') }}" ><img src="{{url('assets/images/cart.png')}}"></a></li>
				<li><a href="" class="open-search" ><img src="{{url('assets/images/search.png')}}"></a> </li>
				
	 
			</ul>
			<div class="input-search" >
				<form action="{{ route('search') }}" method="post" id="searchForm" >
					@csrf
					<input type="text" name="search" placeholder="Search" id="searchInput">
				</form>
				<button class="close-search"><i class="fa-regular fa-circle-xmark" style="display: inline;"></i></button>
			</div>
		</div>
		
		
	</div>
    </div>
   </div>
		
</header>
{{-- <button class="close"><i class="fa-regular fa-circle-xmark" style="display: none;"></i><i class="fa-solid fa-bars"></i></button> --}}

@push('js')
<script>
	document.addEventListener("DOMContentLoaded", function() {
    var openSearch = document.querySelector(".open-search");
    var closeSearch = document.querySelector(".close-search");
    var inputSearch = document.querySelector(".input-search");


    openSearch.addEventListener("click", function(event) {
        event.preventDefault();
        inputSearch.classList.add("active");
    });


    closeSearch.addEventListener("click", function(event) {
        event.preventDefault();
        inputSearch.classList.remove("active");
    });
});

</script>

<script>
	document.getElementById('searchInput').addEventListener('keypress', function(event) {
		if (event.key === 'Enter') {
			event.preventDefault();  // Prevent the default form submission
			document.getElementById('searchForm').submit();  // Submit the form
		}
	});
</script>
@endpush