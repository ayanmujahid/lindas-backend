@extends ('layouts.main')
@section('content')
<?php 
     $total = 0;
?>
@if(isset($cart) && isset($cart['products']))
    @php
        $shipping = $cart['shipping']
    @endphp
    @foreach($cart['products'] as $each_cart)
        <?php 
           $total = $total + ($each_cart['price'] * $each_cart['qty']);
        ?>
    @endforeach
@endif
<section class="checkout">
    <div class="container">
        <div class="row">
            <div class="col-lg-12"> 
                <div class="checkout-heading">
                    <h1>Checkout</h1> 
                </div>
            </div>
            <div class="col-lg-8">
                <div class="checkout-form">
                    <div class="upper-checkout">
                        <!--<h3>Account</h3>-->
                        <!--<p>You are signed in as example@email.com. We'll use your email address to send your order-->
                        <!--    confirmation.</p>-->
                        <h3>Shipping Address</h3>
                        <!--<div class="restrict">-->
                        <!--    <img src="./images/restrict.png" alt="">-->
                        <!--    <p>Garmin restricts carriers from rerouting packages. The shipping address provided is-->
                        <!--        where the order will be delivered.</p>-->
                        <!--</div>-->
                    </div>

                    <form action="{{ route('cart.order') }}" method="post" id="myForm">
                        @csrf
                        <span class="shipping_info">
                        <div class="row">
                            <input type="hidden" name="shipping_price" value="{{$shipping}}">
                            <div class="col-md-6">
                                <label for="shipping_first-name">First Name *</label>
                                <input placeholder="John" type="text" id="shipping_first-name" name="shipping_first_name" value="{{ old('shipping_first_name') }}" class="{{ $errors->has('shipping_first_name') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_first_name'))
                                    <span class="text-danger">{{ $errors->first('shipping_first_name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_last-name">Last Name *</label>
                                <input placeholder="Snow" type="text" id="shipping_last-name" name="shipping_last_name" value="{{ old('shipping_last_name') }}" class="{{ $errors->has('shipping_last_name') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_last_name'))
                                    <span class="text-danger">{{ $errors->first('shipping_last_name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_email">Email *</label>
                                <input placeholder="js@gmail.com" type="email" id="shipping_email" name="shipping_email" value="{{ old('shipping_email') }}" required>
                                @if ($errors->has('shipping_email'))
                                    <span class="text-danger">{{ $errors->first('shipping_email') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_company">Company</label>
                                <input placeholder="Got" type="text" id="shipping_company" name="shipping_company" value="{{ old('shipping_company') }}" class="{{ $errors->has('shipping_company') ? 'is-invalid' : '' }}" >
                                @if ($errors->has('shipping_company'))
                                    <span class="text-danger">{{ $errors->first('shipping_company') }}</span>
                                @endif
                            </div>
                            

                            <div class="col-md-12">
                                <label for="shipping_country">Country *</label>
                                <select  id="shipping_country" name="shipping_country" value="{{ old('shipping_country') }}" class="{{ $errors->has('shipping_country') ? 'is-invalid' : '' }}" required>
                                    <option selected disabled value="">Select a Country ...</option>
                                    <option value="USA">United States</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Afghanistan">Afghanistan</option>
                                    <option value="Albania">Albania</option>
                                    <option value="Algeria">Algeria</option>
                                    <option value="American Somoa">American Samoa</option>
                                    <option value="Andorra">Andorra</option>
                                    <option value="Angola">Angola</option>
                                    <option value="Anguilla">Anguilla</option>
                                    <option value="Antarctica">Antarctica</option>
                                    <option value="Aantigua and Barbuda">Antigua and Barbuda</option>
                                    <option value="Argentina">Argentina</option>
                                    <option value="Armenia">Armenia</option>
                                    <option value="Aruba">Aruba</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Austria">Austria</option>
                                    <option value="Azerbbaijan">Azerbaijan</option>
                                    <option value="Bahamas">Bahamas</option>
                                    <option value="Bahrain">Bahrain</option>
                                    <option value="Bangedesh">Bangladesh</option>
                                    <option value="Barbados">Barbados</option>
                                    <option value="Belarus">Belarus</option>
                                    <option value="Belguim">Belgium</option>
                                    <option value="Belize">Belize</option>
                                    <option value="Benin">Benin</option>
                                    <option value="Bermuda">Bermuda</option>
                                    <option value="Bhutan">Bhutan</option>
                                    <option value="Bolivia">Bolivia</option>
                                    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                    <option value="Botswana">Botswana</option>
                                    <option value="Bouvet Island">Bouvet Island</option>
                                    <option value="Brazil">Brazil</option>
                                    <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                    <option value="Brunei">Brunei</option>
                                    <option value="Bulgaria">Bulgaria</option>
                                    <option value="Burkina Faso">Burkina Faso</option>
                                    <option value="Burundi">Burundic</option>
                                    <option value="Cambodia">Cambodia</option>
                                    <option value="Cameroon">Cameroon</option>
                                    <option value="Cape Verde">Cape Verde</option>
                                    <option value="Cayman Islands">Cayman Islands</option>
                                    <option value="Central African Republic">Central African Republic</option>
                                    <option value="Chad">Chad</option>
                                    <option value="Chile">Chile</option>
                                    <option value="China">China</option>
                                    <option value="Christmas Island">Christmas Island</option>
                                    <option value="Cocos Islands">Cocos Islands</option>
                                    <option value="Columbia">Colombia</option>
                                    <option value="Comoros">Comoros</option>
                                    <option value="Congo">Congo</option>
                                    <option value="Cook Islands">Cook Islands</option>
                                    <option value="Costa Rica">Costa Rica</option>
                                    <option value="Cote d鈥橧viore">C么te d'Ivoire</option>
                                    <option value="Croatia">Croatia</option>
                                    <option value="Cuba">Cuba</option>
                                    <option value="Cyrus">Cyprus</option>
                                    <option value="Czech Republic">Czech Republic</option>
                                    <option value="Congo (DRC)">Congo (DRC) </option>
                                    <option value="Denmark">Denmark</option>
                                    <option value="Djibouti">Djibouti</option>
                                    <option value="Dominica">Dominica</option>
                                    <option value="Dominion Republic">Dominican Republic</option>
                                    <option value="East Timor">East Timor</option>
                                    <option value="Ecuador">Ecuador</option>
                                    <option value="Eqypt">Egypt</option>
                                    <option value="El Salvador">El Salvador</option>
                                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                                    <option value="Erutrea">Eritrea</option>
                                    <option value="Estonia">Estonia</option>
                                    <option value="Ethiopia">Ethiopia</option>
                                    <option value="Falkland Islands">Falkland Islands</option>
                                    <option value="Faroe Islands">Faroe Islands</option>
                                    <option value="Fiji Islands">Fiji Islands</option>
                                    <option value="Finland">Finland</option>
                                    <option value="France">France</option>
                                    <option value="French Guiana">French Guiana</option>
                                    <option value="French Polynesia">French Polynesia</option>
                                    <option value=" French Southern and Antarctic Lands ">French Southern and Antarctic Lands</option>
                                    <option value="Gabon">Gabon</option>
                                    <option value="Gambia">Gambia</option>
                                    <option value="Georgia">Georgia</option>
                                    <option value="Germany">Germany</option>
                                    <option value="Ghana">Ghana</option>
                                    <option value="Gibraltar">Gibraltar</option>
                                    <option value="Greece">Greece</option>
                                    <option value="Greenland">Greenland</option>
                                    <option value="Grenada">Grenada</option>
                                    <option value="Guadeloupe">Guadeloupe</option>
                                    <option value="Gua,">Guam</option>
                                    <option value="Guatemala">Guatemala</option>
                                    <option value="Guinea">Guinea</option>
                                    <option value="GuineaBissau">GuineaBissau</option>
                                    <option value="Guyana">Guyana</option>
                                    <option value="Haiti">Haiti</option>
                                    <option value="Heard Island">Heard Island</option>
                                    <option value="Honduras">Honduras</option>
                                    <option value="Hong Kong">Hong Kong</option>
                                    <option value="Hungary">Hungary</option>
                                    <option value="Iceland">Iceland</option>
                                    <option value="India">India</option>
                                    <option value="Indonesia">Indonesia</option>
                                    <option value="Iran">Iran</option>
                                    <option value="Iraq">Iraq</option>
                                    <option value="Ireland">Ireland</option>
                                    <option value="Israel">Israel</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Jamaica">Jamaica</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Jordan">Jordan</option>
                                    <option value="Kazakhstan">Kazakhstan</option>
                                    <option value="Kenya">Kenya</option>
                                    <option value="Kiribati">Kiribati</option>
                                    <option value="Korea">Korea</option>
                                    <option value="Kuwait">Kuwait</option>
                                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                                    <option value="Laos">Laos</option>
                                    <option value="Latvia">Latvia</option>
                                    <option value="Lebanon">Lebanon</option>
                                    <option value="Lesotho">Lesotho</option>
                                    <option value="Liberia">Liberia</option>
                                    <option value="Libya">Libya</option>
                                    <option value="Liechtenstein">Liechtenstein</option>
                                    <option value="Lthuania">Lithuania</option>
                                    <option value="Luxembourg">Luxembourg</option>
                                    <option value="Macau">Macau</option>
                                    <option value="Macedonia">Macedonia</option>
                                    <option value="Madagascar">Madagascar</option>
                                    <option value="Malawi">Malawi</option>
                                    <option value="Malaysia">Malaysia</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="Mali">Mali</option>
                                    <option value="Malta">Malta</option>
                                    <option value="Marshall Islands">Marshall Islands</option>
                                    <option value="Martinique">Martinique</option>
                                    <option value="Mauritania">Mauritania</option>
                                    <option value="Mauritius">Mauritius</option>
                                    <option value="Mayotte">Mayotte</option>
                                    <option value="Mexico">Mexico</option>
                                    <option value="Micronesia">Micronesia</option>
                                    <option value="Moldova">Moldova</option>
                                    <option value="Monaco">Monaco</option>
                                    <option value="Mongolia">Mongolia</option>
                                    <option value="Montserrat">Montserrat</option>
                                    <option value="Morocco">Morocco</option>
                                    <option value="Mozambique">Mozambique</option>
                                    <option value="Myanmar">Myanmar</option>
                                    <option value="Namibia">Namibia</option>
                                    <option value="Nauru">Nauru</option>
                                    <option value="Nepal">Nepal</option>
                                    <option value="Netherlands">Netherlands</option>
                                    <option value="Netherlands Antilles">Netherlands Antilles</option>
                                    <option value="New Caledonia">New Caledonia</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="Nicaragua">Nicaragua</option>
                                    <option value="Niger">Niger</option>
                                    <option value="Nigeria">Nigeria</option>
                                    <option value="Niue">Niue</option>
                                    <option value="Norfolk Island">Norfolk Island</option>
                                    <option value="North Korea">North Korea</option>
                                    <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                    <option value="Norway">Norway</option>
                                    <option value="Oman">Oman</option>
                                    <option value="Pakistan">Pakistan</option>
                                    <option value="Palau">Palau</option>
                                    <option value="Panama">Panama</option>
                                    <option value="Papua New Guinea">Papua New Guinea</option>
                                    <option value="Paraguay">Paraguay</option>
                                    <option value="Peru">Peru</option>
                                    <option value="Philippines">Philippines</option>
                                    <option value="Pitcairn Islands">Pitcairn Islands</option>
                                    <option value="Poland">Poland</option>
                                    <option value="Portugual">Portugal</option>
                                    <option value="Puerto Rico">Puerto Rico</option>
                                    <option value="Qatar">Qatar</option>
                                    <option value="Reunion">Reunion</option>
                                    <option value="Romania">Romania</option>
                                    <option value="Russia">Russia</option>
                                    <option value="Rwanda">Rwanda</option>
                                    <option value="St. Kits and Nevis">St. Kitts and Nevis</option>
                                    <option value="St. Lucia">St. Lucia</option>
                                    <option value="Samoa">Samoa</option>
                                    <option value="San Marino">San Marino</option>
                                    <option value="Saudi Arabia">Saudi Arabia</option>
                                    <option value="Senegal">Senegal</option>
                                    <option value="Seychelles">Seychelles</option>
                                    <option value="Sierra Leone">Sierra Leone</option>
                                    <option value="Sinapore">Singapore</option>
                                    <option value="Slovakia">Slovakia</option>
                                    <option value="Slovenia">Slovenia</option>
                                    <option value="Solomon Islands">Solomon Islands</option>
                                    <option value="Somalia">Somalia</option>
                                    <option value="South Africa">South Africa</option>
                                    <option value="South Georgia">South Georgia </option>
                                    <option value="Spain">Spain</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="St. Helena">St. Helena</option>
                                    <option value="Sudan">Sudan</option>
                                    <option value="Suriname">Suriname</option>
                                    <option value="Swaziland">Swaziland</option>
                                    <option value="Sweden">Sweden</option>
                                    <option value="Switzerland">Switzerland</option>
                                    <option value="Syria">Syria</option>
                                    <option value="Taiwan">Taiwan</option>
                                    <option value="Tajikistan">Tajikistan</option>
                                    <option value="Tanzania">Tanzania</option>
                                    <option value="Thailand">Thailand</option>
                                    <option value="Togo">Togo</option>
                                    <option value="Tokelau">Tokelau</option>
                                    <option value="Tonga">Tonga</option>
                                    <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                    <option value="Tunisia">Tunisia</option>
                                    <option value="Turkey">Turkey</option>
                                    <option value="Turkmenistan">Turkmenistan</option>
                                    <option value="Tuvalu">Tuvalu</option>
                                    <option value="Uganda">Uganda</option>
                                    <option value="Ukraine">Ukraine</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Uruguay">Uruguay</option>
                                    <option value="Uzbekistan">Uzbekistan</option>
                                    <option value="Vanuartu">Vanuatu</option>
                                    <option value="Vatican City">Vatican City</option>
                                    <option value="Venezuela">Venezuela</option>
                                    <option value="Viet Name">Viet Nam</option>
                                    <option value="Virgin Islands">Virgin Islands</option>
                                    <option value="Yemen">Yemen</option>
                                    <option value="Yugoslavia">Yugoslavia</option>
                                    <option value="Zambia">Zambia</option>
                                    <option value="Zimbabwe">Zimbabwe</option>
                                </select>
                                @if ($errors->has('shipping_country'))
                                    <span class="text-danger">{{ $errors->first('shipping_country') }}</span>
                                @endif
                            </div>
                            
                            <div class="col-md-6">
                                <label for="shipping_address">Address *</label>
                                <input placeholder="hounse 123 steert 4 california" type="text" id="shipping_address" name="shipping_address" value="{{ old('shipping_address') }}" class="{{ $errors->has('shipping_address') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_address'))
                                    <span class="text-danger">{{ $errors->first('shipping_address') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_address1">Apt, suite</label>
                                <input placeholder="example address" type="text" id="shipping_address1" name="shipping_address1" value="{{ old('shipping_address1') }}" class="{{ $errors->has('shipping_address1') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_address1'))
                                    <span class="text-danger">{{ $errors->first('shipping_address1') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_city">City *</label>
                                <input placeholder="xyz" type="text" id="shipping_city" name="shipping_city" value="{{ old('shipping_city') }}" class="{{ $errors->has('shipping_city') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_city'))
                                    <span class="text-danger">{{ $errors->first('shipping_city') }}</span>
                                @endif
                            </div>

                            <!-- <div class="col-md-6">
                                <label for="shipping_street">Street *</label>
                                <input placeholder="hounse 123 steert 4 california" type="text" id="shipping_street" name="shipping_street" value="{{ old('shipping_street') }}">
                                @if ($errors->has('shipping_street'))
                                    <span class="text-danger">{{ $errors->first('shipping_street') }}</span>
                                @endif
                            </div> -->                            
                            
                            <div class="col-md-6">
                                <label for="shipping_state">State *</label>
                                <input placeholder="California" type="text" id="shipping_state" name="shipping_state" value="{{ old('shipping_state') }}" class="{{ $errors->has('shipping_state') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_state'))
                                    <span class="text-danger">{{ $errors->first('shipping_state') }}</span>
                                @endif
                            </div>

                            <div class="col-md-3">
                                <label for="shipping_postal-code">Zip *</label>
                                <input placeholder="13124" type="text" id="shipping_postal-code" name="shipping_postal" value="{{ old('shipping_postal') }}" class="{{ $errors->has('shipping_postal') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_postal'))
                                    <span class="text-danger">{{ $errors->first('shipping_postal') }}</span>
                                @endif
                            </div>

                            <div class="col-md-3">
                                <label for="shipping_postal-code">Zip 2</label>
                                <input placeholder="13124" type="text" id="shipping_postal-code" name="shipping_postal2" value="{{ old('shipping_postal_2') }}" class="{{ $errors->has('shipping_postal_2') ? 'is-invalid' : '' }}">
                                @if ($errors->has('shipping_postal_2'))
                                    <span class="text-danger">{{ $errors->first('shipping_postal_2') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <label for="shipping_phone">Phone *</label>
                                <input placeholder="+1560-980-9" type="text" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone') }}" class="{{ $errors->has('shipping_phone') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('shipping_phone'))
                                    <span class="text-danger">{{ $errors->first('shipping_phone') }}</span>
                                @endif
                            </div>

                            <div class="col-md-2">
                                <label for="shipping_ext">ext</label>
                                <input placeholder="+1" type="text" id="shipping_ext" name="shipping_ext" value="{{ old('shipping_ext') }}" class="{{ $errors->has('shipping_ext') ? 'is-invalid' : '' }}">
                                @if ($errors->has('shipping_ext'))
                                    <span class="text-danger">{{ $errors->first('shipping_ext') }}</span>
                                @endif
                            </div>

                            <div class="checkout-lower py-4">
                                <label for="resedential" class="py-0">The address is a: *</label>
                                <div class="commercial">
                                <input <?=old('resident_type')=='resedential'?'checked':''?> type="radio" name="resident_type" id="resedential" value="resedential" required>
                                <label for="resedential" class="py-0 {{ $errors->has('resident_type') ? 'is-invalid2' : ''}}">Residence</label>
                                </div>
                                <div class="commercial">
                                <input <?=old('resident_type')=='commercial'?'checked':''?> type="radio" name="resident_type" id="commercial" value="commercial" required>
                                <label for="commercial" class="py-0 {{ $errors->has('resident_type') ? 'is-invalid2' : ''}}">Business</label>
                            </div>
                            <!-- @if ($errors->has('resident_type'))
                                <span class="text-danger">{{ $errors->first('resident_type') }}</span>
                            @endif -->

                            <!-- <div class="col-md-6">
                            <label for="shipping_address2">Address2</label>
                            <input type="text" id="shipping_address2" name="shipping_address2" value="{{ old('shipping_address2') }}">
                            @if ($errors->has('shipping_address2'))
                                <span class="text-danger">{{ $errors->first('shipping_address2') }}</span>
                            @endif
                            </div> -->
                        </div>
                        </span>
                        <!--<div class="shipping-option">-->
                        <!--    <div class="shipping-start">-->
                        <!--        <h3>Shipping Method</h3>-->
                        <!--        <p>Processing time may take 1-3 business days</p>-->
                        <!--    </div>-->
                        <!--    <div class="shipping-selection">-->
                        <!--        <div class="shipping-method">-->
                        <!--            <div class="row">-->
                        <!--                <div class="col-9">-->
                        <!--                    <h6>2nd Business Day</h6>-->
                        <!--                    <p>2 business days + processing time</p>-->
                        <!--                </div>-->
                        <!--                <div class="col-3">-->
                        <!--                    <h4>FREE</h4>-->
                        <!--                </div>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--        <div class="shipping-method">-->
                        <!--            <div class="row">-->
                        <!--                <div class="col-9">-->
                        <!--                    <h6>Ground Shipping</h6>-->
                        <!--                    <p>3-6 business days + processing time</p>-->
                        <!--                </div>-->
                        <!--                <div class="col-3">-->
                        <!--                    <h4>FREE</h4>-->
                        <!--                </div>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--        <div class="shipping-method">-->
                        <!--            <div class="row">-->
                        <!--                <div class="col-9">-->
                        <!--                    <h6>Next Business Day</h6>-->
                        <!--                    <p>1 business days + processing time</p>-->
                        <!--                </div>-->
                        <!--                <div class="col-3">-->
                        <!--                    <h4>$18.00 USD</h4>-->
                        <!--                </div>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        
                        

                        
                     
                    <div class="col-md-12">
                        <!-- <label for="payment">Payment Method</label>
                        <select name="payment" id="payment" >
                            <option disabled value="">Select Payment method</option>
                            <option selected value="stripe">Stripe</option>
                           
                        </select>
                        @if ($errors->has('payment'))
                            <span class="text-danger">{{ $errors->first('payment') }}</span>
                        @endif -->
                        
                        <button type="submit" class="service-button" style="background: #000;">Pay ${{ $shipping + $total}} USD</button>
                    </div>
                    
                 
                    </form>
                </div>

            </div>
            </div>
            <div class="col-lg-4">
                <div class="checkout-order-summary">
                    <h3>Order Summary:</h3>
                    <table class="table">
                        <tr>
                            <td>Subtotal</td>
                            <td>${{ $total }} USD</td>
                        </tr>
                        <tr>
                            <td>Shipping</td>
                            <td>${{$shipping}} USD</td>
                        </tr>
                        

                        @if(session()->has('coupon'))
                            @php
                                $coupondata = session()->get('coupon');
                                $discountedAmount = 0;
                                if($coupondata)
                                {
                                    if($coupondata->type == 'percentage'){
                                        $discountedAmount = $total - ($total * ($coupondata->discount / 100));
                                        $discountedAmount = number_format($discountedAmount, 2);
                                    } 
                                    else{
                                        $discountedAmount = $total - $coupondata->discount;
                                    }
                                }
                            @endphp
                            @if($coupondata)
                                <tr>
                                    <td>Coupon Discount</td>
                                    <td>{{$coupondata->discount}}@if($coupondata->type == 'percentage')%@else$@endif</td>
                                </tr>
                                <tr id="table-last-row">
                                    <td>Estimated Total</td>
                                    <td>${{ $discountedAmount }} USD</td>
                                </tr>
                            @else
                                <tr id="table-last-row">
                                    <td>Estimated Total</td>
                                    <td>${{ $total }} USD</td>
                                </tr>
                            @endif
                        @else
                            <tr>
                                <td>Total</td>
                                <td>${{ $shipping + $total}} USD</td>
                            </tr>
                        @endif

                        
                    </table>
                    <div class="checkout-product">
                        @if(isset($cart) && isset($cart['products']))
                            @foreach($cart['products'] as $key=>$data)
                                @php
                                    $productTotal = ($data['price'] * $data['qty'] );
                                    $total = $total + $productTotal;
                                @endphp
                                <div class="row py-2 border-bottom">
                                    <div class="col-lg-3">
                                        <div class="checkout-product-image">
                                            <img src="{{ !empty($data['image']) 
    ? str_replace('https://loveoffashion.net/', 'https://loveoffashion.net/storage/', $data['image']) 
    : asset('assets/images/no-image.png') }}" width="100%">
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                        <div class="checkout-product-detail">
                                            <h6 >{{$data['product']['product_name']}} </h6>
                                        </div>
                                        <div class="checkout-product-detail d-flex justify-content-between" style="font-size:15px">
                                            <span><span class="fw-bold">Qty:</span> <span >{{$data['qty']}}</span></span>
                                            <span class="fw-bold">${{$productTotal}}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <div class="check-button d-flex">
                        <a class="service-button btn text-white" href="{{ route('cart.index') }}" style="background:#000;">Edit Cart</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


@push('css')
<style>
    label, select, table {
        font-size:20px
    }

    input {
        font-size:20px
    }



/*/ secure checkout start /*/
.checkout {
    background-color: #ffffff;
    padding: 70px 0;
}
.checkout-heading {
    padding: 10px 0;
    display: flex;
    align-items: center;
    width: 100%;
    justify-content: center;
    position: relative;
}

.checkout-heading h1 {
    font-family: "Outfit";
    color: #0c2444;
    font-size: 48px;
    font-weight: 700;
    line-height: 44px;
    letter-spacing: 0em;
    padding-left: 10px;
}
.upper-checkout {
    font-family: "Outfit";
    color: #0c2444;
    text-align: center;
}
.restrict {
    display: flex;
    align-items: flex-start;
}

.restrict p {
    padding-left: 10px;
}
.checkout-form {
    background: rgb(227 227 227);
    padding: 20px;
    border: 1px solid #dadada;
    /* border-radius: 5px; */
    position: relative;
    box-shadow: 0 0 5px silver;
  
}
.payment-method{
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.checkout-form label {
    color: #0c2444;
    padding: 20px 0 5px 0;
    /* padding: 10px 0; */
    display: block;
    font-family: "Outfit";
    font-size: 20px;
    font-weight: 500;
    line-height: 30px;
    letter-spacing: 0em;
    text-align: left;
}

.checkout-form input,
.checkout-form select {
    width: 100%;
    border: none;
    background: white;
    font-family: "Outfit";
    font-size: 18px;
    font-weight: 400;
    color: #0c2444;
    padding: 10px;
    border-radius: 0;
    border-left: 5px solid;
}
.checkout-form input:focus,
.checkout-form select:focus {
    outline: none;
    border-left: 5px solid #ff651e;
}

.shipping-option {
    padding: 20px 0;
    background-color: rgba(0, 0, 0, 0.1);
    color: white;
}

.shipping-method {
    border: 1px solid white;
    color: white;
    margin: 20px 0;
    padding: 20px;
}

.shipping-method:hover {
    background-color: white;
    color: black;
    cursor: pointer;
}

.shipping-method h4 {
    padding-top: 10px;
    font-family: Outfit;
    font-size: 24px;
    font-weight: 400;
    line-height: 36px;
    letter-spacing: 0em;
    text-align: right;
}
.checkout .card-body ul{
    list-style:none;
    padding: 0 ;
    margin: 0;
    width: 60%;
}
.checkout  .card-body ul li {
   display: flex;
    align-items:center;
    font-family: 'Montserrat';
    font-size: 20px;
   
}
.checkout .card-body ul li input{
    width:50px;
    margin:15px ;
}
.checkout  .card-body h3{
    font-family: 'Montserrat';
    color: #0c2444;
    text-transform: uppercase;
    font-weight: 600;
}
.checkout-lower {
    display: flex;
    align-items: center;
}
.commercial {
    display: flex;
    align-items: center;
    margin-left: 50px;
}

.checkout-lower input {
    width: 20px;
    height: 20px;
}
.checkout-lower input:hover,
.checkout-lower label:hover {
    cursor: pointer;
}
.checkout-lower label {
    padding-left: 10px;
}

.checkout-form button {
    padding: 10px 50px;
    font-family: "Roboto";
    font-size: 24px;
    font-weight: 600;
    background: rgb(255 101 30);
    margin: 20px 0;
    color: white;
    border: none;
    transition: all 0.5s ease-in;
    border-radius: 5px;
}
.checkout-form button:hover {
    transform: scale(0.9);
}
.checkout-order-summary {
    background-color: #e3e3e3;
    padding: 40px;
    border: 2px solid #dadada;
    border-radius: 5px;
    box-shadow: 0 0 5px silver;
}
.checkout-order-summary h3 {
    color: black;
    font-family: "Outfit";
}
.checkout-order-summary td {
    text-align: left;
    padding: 5px 0;
    background: #e3e3e3;
}

.checkout-order-summary td:first-child {
    font-family: "Outfit";
    color: black;
    font-size: 22px;
    font-weight: 400;
    line-height: 33px;
    letter-spacing: 0em;
    text-align: left;
}

.checkout-order-summary td:last-child {
    text-align: right;

    color: black;

    padding-left: 0;

    font-family: "Outfit";

    font-size: 22px;

    font-weight: 300;

    line-height: 33px;

    letter-spacing: 0em;

    text-align: right;
}

#table-last-row {
    border-top: 1px solid grey;
}
.check-button {
    margin: 10px auto;
    width: 60%;
}
.checkout-order-summary a {
    width: 95%;
    text-align: center;
    padding: 10px 0;
    font-family: "Outfit";
    font-size: 24px;
    font-weight: 300;
    margin: 0;
    border: none;
    background: #0c2444;
    border: 1px solid #0c2444;
    color: white;
    transition: all 0.5s ease-in;
}
.checkout-order-summary a:hover {
    transform: scale(0.8);
    background: transparent !important;
    border: 1px solid #0c2444;
    color: #0c2444;
}
.checkout-product {
    background-color: white;
    margin: 20px 0;
}
.checkout-product {
    background-color: rgba(255, 255, 255, 0.18);
    color: white;
}
.checkout-product-detail {
    padding: 0px 5px;
    font-family: "Oswald";
    font-size: 20px;
    font-weight: 300;
    text-align: left;
    color: black;
}
.col-md-6, .col-lg-6, .col-md-12, .col-md-3, .col-md-4, .col-md-2  {
    height: 100px;
    display:grid;
}
.checkout-product-image{
    height: auto;
    display:flex;
}
</style>
@endpush