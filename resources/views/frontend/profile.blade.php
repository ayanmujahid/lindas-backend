@extends ('layouts.main')
@section('content')
    <!-- Profile  starts here  -->
    <section class="user-profile">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
               
                    <div class="profile-side-button">
                        <div class="col-lg-12 d-flex align-items-center justify-content-center"><button class="tab-button active"
                                id="profile-button" onclick="showTab('profile')">Profile Information</button></div>
                        <div class="col-lg-12 d-flex align-items-center justify-content-center"><button class="tab-button"
                                onclick="showTab('order-history')">Order History</button></div>
                        <div class="col-lg-12 d-flex align-items-center justify-content-center"><button class="tab-button"
                                onclick="showTab('change-pass')">change password</button></div>
                        <div class="col-lg-12 d-flex align-items-center justify-content-center">
                            <a class="tab-button" href="{{ route('logout') }}">Logout</a>    
                        </div>
                    </div>
         
                </div>
                <div class="col-md-9 ">
                <div class="dashborad">
                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        <div class="profile-section tab-content " id="profile">
                            <div class="profile-row">
                                <div class="heading">
                                    <h3>Profile <span>Information</span></h3>
                                </div>            
                            </div>
                            <div class="profile-row ">
                                <div class="input-field">
                                    <label for="">First Name</label>
                                    <input type="text" name="name" placeholder="First Name" value="{{$user->name}}" required>
                                </div>
                                <div class="input-field"><label for="">Mobile Phone</label>
                                    <input type="text" name="phone" placeholder="Mobile Phone" value="{{$user->phone}}" required>
                                </div>
                                <!-- <div class="input-field">
                                    <label for="">Last Name</label>
                                    <input type="text" name="last_name" placeholder="Last Name" >
                                </div> -->
                            </div>
                            <div class="profile-row ">
                                <!-- <div class="input-field"><label for="">Mobile Phone</label>
                                    <input type="text" name="phone" placeholder="Mobile Phone" required>
                                </div> -->
                                <div class="input-field justify-content-lg-evenly" ><label for="">Email</label><span style="text-transform: lowercase;">{{$user->email}}</span></div>
                            </div>
                            <div class="pass-button">
                                <button type="submit">Update</button>
                            </div>
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                        </div>
                    </form>
                <div class="order tab-content" id="order-history">
                    <div class="profile-row">
                        <div class="heading">
                            <h3>Previous<span>Orders</span></h3>
                        </div>            
                    </div>
                    <div class="orders-row ">
                     <div class="recent-orders">
                        <table>
                            <thead>
                                <tr>
                                    <th width="25%">Order Number</th>
                                    <th width="50%">Name</th>
                                    <th width="15%" >Quantity</th>
                                    <th width="10%">Amount</th>
                                    <th width="10%">Invoice</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->history as $order)
                                    <tr >
                                        <td>{{$order->order_number}}</td>
                                        <td>{{$order->first_name}} {{$order->last_name}}</td>
                                        <td>{{$order->quantity}}</td>
                                        <td>{{$order->total_amount}}</td>
                                        <td>
                                            <button data-order="{{$order}}" data-products="{{$order->Products}}" class="invoiceButton">Invoice</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>
                     </div>
                    </div>

                    <form action="{{ route('profile.changepassword') }}" method="post">
                        @csrf
                        <div class="password tab-content" id="change-pass">
                            <div class="profile-row">
                                <div class="heading">
                                    <h3>Change <span>Password</span></h3>
                                </div>            
                            </div>
                            <div class="pass-row">
                                <div class="input-field">
                                    <label for="old">Old Password</label>
                                    <input type="password" name="old_password" placeholder="*******" id="old" required>
                                </div>
                            </div>
                            <div class="pass-row">
                                <div class="input-field">
                                    <label for="new">New Password</label>
                                    <input type="password" name="new_password" placeholder="*******" id="new" required>
                                </div>
                            </div>
                            <div class="pass-row">
                                <div class="input-field">
                                    <label for="confirm">Confirm Password</label>
                                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required>
                                </div>
                                <div class="pass-button">
                                    <button type="submit">Change Password</button>
                                </div>
                            </div>
                        </div>
                    </form>
                
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>

    <!-- Your modal structure (replace this with your actual modal structure) -->
    <div id="invoiceModal" class="modal">
        <div class="modal-content" style="width:1000px; word-wrap: break-word; margin: auto;">
            <span class="close position-absolute" style="right:10px; cursor: pointer; font-size:48px" onclick="closemodal()">&times;</span>
            <div id="invoiceContent"></div>
        </div>
    </div>
@endsection

@push('js')
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
    <script>
         // Modal functionality
         var modal = document.getElementById('invoiceModal');
            var modalContent = document.getElementById('invoiceContent');

            // Close the modal when the close button (×) is clicked
            // document.querySelector('.close').addEventListener('click', function() {
            //     modal.style.display = 'none';
            // });
            function closemodal() {
                modal.style.display = 'none';
            }
            
        document.addEventListener('DOMContentLoaded', function () {
            const tabContents = document.querySelectorAll('.tab-content');
            var invoiceButtons = document.getElementsByClassName('invoiceButton');

            tabContents.forEach(tab => {
                if (tab.id !== 'profile') {
                    tab.style.display = 'none';
                }
            });

            const profileInfoButton = document.getElementById('profile-button');
            if (profileInfoButton) {
                profileInfoButton.classList.add('active');
                profileInfoButton.focus();
            }


            // Add a click event listener to the button
            Array.from(invoiceButtons).forEach(function(button) {
                button.addEventListener('click', function() {
                    // Get the data-order attribute value of the clicked button
                    var orderValue = button.getAttribute('data-order');
                    var orderProducts = button.getAttribute('data-products');

                    try {
                        // Parse the JSON string into an object
                        var orderObject = JSON.parse(orderValue);
                        var orderProductsObject = JSON.parse(orderProducts);
                        // Open the modal and populate it with data
                        openModal(orderObject, orderProductsObject);
                    } catch (error) {
                        console.error('Error parsing JSON:', error);
                    }
                });
            });
             // Modal functionality
            var modal = document.getElementById('invoiceModal');
            var modalContent = document.getElementById('invoiceContent');

            // Close the modal when the close button (×) is clicked
            // document.querySelector('.close').addEventListener('click', function() {
            //     modal.style.display = 'none';
            // });
            function closemodal() {
                modal.style.display = 'none';
            }

            // Function to open the modal and populate it with data
            function openModal(data, products) {
                var user = <?php echo json_encode($user); ?>;
                var data = data
                // Populate the modal content with data (replace this with your actual content)
                // modalContent.innerHTML = '<p>Invoice Data: ' + JSON.stringify(data) + '</p>';
                var billing='';
                // if(data.s_as_blng== 0 ){
                //  billing = `
                //     <div class="invoice-row">
                //         <div class="bill-to ">
                //             <h4>${data.billing_first_name} ${data.billing_last_name}</h4>
                //         </div>
                //     </div>`
                // }
                var arrayProducts = '';
                products.forEach((element, index) => {
    arrayProducts += `<tr>
                        <td class="image-col"><img src="${element.image}" alt=""></td>
                        <td>
                            <h4>${element.is_custom == 1 ? element.product.name : element.product.product_name}</h4>
                            <div class="desc-table">
                                <table>
                                    <tbody>`
    
                                        // Check if element.variant is a non-empty string before attempting to parse it as JSON
                                        if (typeof element.variant === 'string' && element.variant.trim() !== '') {
                                            // Parse the JSON string into an object
                                            const variantObject = JSON.parse(element.variant);
                                            
                                            // Iterate over the properties of the variant object and create table rows
                                            for (const [key, value] of Object.entries(variantObject)) {
                                                arrayProducts += `<tr>
                                                                    <td>${key}:</td>
                                                                    <td>${value}</td>
                                                                </tr>`;
                                            }
                                        }
    
                arrayProducts +=    `</tbody>
                                </table>
                            </div>
                        </td>
                        <td>${element.price}</td>
                        <td>${element.quantity}</td>
                        <td>${element.total}</td>
                    </tr>`;
                });
                 
                modalContent.innerHTML = `
                        <section class="invoice">
                            <div class="container bg">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="invoice-row d-flex align-items-center justify-content-between">
                                            <div class="invoice-logo">
                                                <div class="logo-image">
                                                    <img src="${user.image_url}" alt="">
                                                </div>
                                                <div class="logo-content">
                                                    <p>${user.name}</p>
                                                    <p></p>
                                                </div>
                                            </div>
                                            <div class="invoice-number">
                                                <div class="heading">
                                                    <h3>invoice</h3>
                                                </div>
                                                <p>ORDER#-${data.order_number}</p>
                                            </div>
                                        </div>
                                
                                   ${billing}
                                           
                                    </div>
                                        <div class="invoice-row d-flex align-items-center justify-content-between">
                                            <div class="bill-to">
                                              <h4>${data.first_name} ${data.last_name}</h4>
                                              <p>${data.address1}</p>
                                              <p>${data.address2}</p>
                                              <p>${data.city}, ${data.state}, ${data.post_code}</p>
                                              <p>${data.phone}</p>
                                            </div>
                                            <div class="date">
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <td>Order date:</td>
                                                            <td>${data.created_at_formatted}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Payment type:</td>
                                                            <td>${data.payment_method}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Payment status:</td>
                                                            <td>${data.payment_status}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="invoice-row">
                                            <div class="invoice-table">

                                                <table class="w-100">
                                                    <thead>
                                                        <tr>
                                                            <th width="20%"></th>
                                                            <th width="40%">Title/Description</th>
                                                            <th width="15%">Unit Price</th>
                                                            <th width="10%">Quantity</th>
                                                            <th width="15%">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        ${arrayProducts}
                                                        <tr class="end-rows">
                                                            <td></td>
                                                            <td></td>
                                                            <td>Subtotal</td>
                                                            <td></td>
                                                            <td>${data.sub_total}</td>
                                                        </tr>
                                                        ${data.coupon_discount ? `
                                                        <tr class="end-rows">
                                                            <td></td>
                                                            <td></td>
                                                            <td>Coupon Discount</td>
                                                            <td></td>
                                                            <td>${data.coupon_discount}</td>
                                                        </tr>` : ''}
                                                        <tr class="end-rows">
                                                            <td></td>
                                                            <td></td>
                                                            <td>Shipping</td>
                                                            <td></td>
                                                            <td>${data.shipping}</td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td></td>
                                                            <td>Total</td>
                                                            <td></td>
                                                            <td>${data.total_amount}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        `
                // Display the modal
                modal.style.display = 'block';
            }
        });

        function showTab(tabId) {
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => {
                tab.style.display = 'none';
            });

            const selectedTab = document.getElementById(tabId);
            if (selectedTab) {
                selectedTab.style.display = 'block';
            }

            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(tabButton => {
                tabButton.classList.remove('active');
            });

            const clickedButton = document.querySelector(`[onclick="showTab('${tabId}')"]`);
            if (clickedButton) {
                clickedButton.classList.add('active');
                clickedButton.focus();
            }
        }
    </script>
@endpush

