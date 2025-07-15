@extends('frontend.layouts.app')
@section('content')
    <section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#">Home</a></li>
				  <li class="active">Check out</li>
				</ol>
			</div><!--/breadcrums-->

			<div class="step-one">
				<h2 class="heading">Step1</h2>
			</div>
			<div class="checkout-options">
				<h3>New User</h3>
				<p>Checkout options</p>
				<ul class="nav">
					<li>
						<label><input type="checkbox"> Register Account</label>
					</li>
					<li>
						<label><input type="checkbox"> Guest Checkout</label>
					</li>
					<li>
						<a href=""><i class="fa fa-times"></i>Cancel</a>
					</li>
				</ul>
			</div><!--/checkout-options-->

			<div class="register-req">
				<p>Please use Register And Checkout to easily get access to your order history, or use Checkout as Guest</p>
			</div><!--/register-req-->
			
			<form action="{{ route('checkout.sendCart') }}" method="post" id="checkout-form">
				@csrf
				<div class="shopper-informations">
					<div class="row">
						<div class="col-sm-3">
							<div class="shopper-info">
							<p>Register Account</p>
							<input type="text" placeholder="Full Name" name="name" required/>
							<input type="email" placeholder="Email Address" name="email" required/>
							<input type="text" placeholder="Phone" name="phone" required/>
							<input type="text" placeholder="Address" name="address" required/>
							<input type="password" placeholder="Password" name="password" required/>
                            <input type="password" placeholder="Confirm Password" name="password_confirmation" required>
							<a class="btn btn-primary" href="">Get Quotes</a>
							<a class="btn btn-primary" href="">Continue</a>
							</div>
						</div>
						<div class="col-sm-5 clearfix">
							<div class="bill-to">
								<p>Bill To</p>
								<div class="form-one">
										<input type="text" name="email" placeholder="Email*">
										<input type="text" name="first_name" placeholder="First Name *">
										<input type="text" name="last_name" placeholder="Last Name *">
										<input type="text" name="address" placeholder="Address  *">
								</div>
							</div>
						</div>
						<div class="col-sm-4">
							<div class="order-message">
								<p>Shipping Order</p>
								<textarea name="message" placeholder="Notes about your order, Special Notes for Delivery" rows="16"></textarea>
								<label><input type="checkbox" > Shipping to bill address</label>
							</div>	
						</div>					
					</div>
				</div>
				<div class="review-payment">
					<h2>Review & Payment</h2>
				</div>
				
				<!-- lay o session cart ra hien thi -->
					<div class="table-responsive cart_info">
						<table class="table table-condensed">
							<thead>
								<tr class="cart_menu">
									<td class="image">Item</td>
									<td class="description"></td>
									<td class="price">Price</td>
									<td class="quantity">Quantity</td>
									<td class="total">Total</td>
									<td></td>
								</tr>
							</thead>
							<tbody>
								<?php
									foreach($cart as $i){
										$i['img'] = json_decode($i['img'],true);
								?>
										<tr>
											<td class="cart_product">
												<a href=""><img src="{{ asset('upload/product/'.$i['img'][0]) }}" alt=""></a>
											</td>
											<td class="cart_description">
												<h4><a href="">{{ $i['name'] }}</a></h4>
												<p>Web ID: {{ $i['id'] }}</p>
											</td>
											<td class="cart_price">
												<p>${{ $i['price'] }}</p>
											</td>
											<td class="cart_quantity">
												<div class="cart_quantity_button">
													<input class="cart_quantity_input" type="text" name="quantity" value="{{ $i['quantity'] }}" autocomplete="off" size="2">
												</div>
											</td>
											<td class="cart_total">
												<p class="cart_total_price">${{ $i['total_item'] }}</p>
											</td>

										</tr>
								<?php	
									}
								?>

								<?php
									$cart = session('cart', []);
									$sub_total = 0;
									foreach ($cart as $item) {
										$sub_total += $item['total_item'];
									}
									$eco_tax = $eco_tax ?? 2;
									$shipping = $shipping ?? 0;
									$total = $total ?? $sub_total + $eco_tax + $shipping;
								?>
										<tr>
											<td colspan="4">&nbsp;</td>
											<td colspan="2">
												<table class="table table-condensed total-result">
													<tr>
														<td>Cart Sub Total</td>
														<td>${{ $sub_total }}</td>
													</tr>
													<tr>
														<td>Exo Tax</td>
														<td>${{ $eco_tax }}</td>
													</tr>
													<tr class="shipping-cost">
														<td>Shipping Cost</td>
														<td>Free</td>										
													</tr>
													<tr>
														<td>Total</td>
														<td><span>${{ $total }}</span></td>
													</tr>
													
												</table>
												<button type="submit" class="btn btn-primary" id="btn_order">Order</button>
											</td>
										</tr>
							</tbody>
						</table>
					</div>

				</form>
				<div class="payment-options">
						<span>
							<label><input type="checkbox"> Direct Bank Transfer</label>
						</span>
						<span>
							<label><input type="checkbox"> Check Payment</label>
						</span>
						<span>
							<label><input type="checkbox"> Paypal</label>
						</span>
				</div>
			<!-- </form> -->

		</div>
	</section> <!--/#cart_items-->
@endsection
@section('checkout')
	<script>
		$(document).ready(function() {


			$('#btn_order').click(function(e) {
				e.preventDefault();
				//alert(22);
				
				$('#checkout-form').submit();


			});

		});
	</script>
@endsection