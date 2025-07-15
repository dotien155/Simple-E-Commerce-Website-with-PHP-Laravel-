@extends('frontend.layouts.app')
@section('content')
    <section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#">Home</a></li>
				  <li class="active">Shopping Cart</li>
				</ol>
			</div>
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
							if( session()->has('cart')){
								$products = session()->get('cart');
							    
								foreach($products as $p){
									$p['img'] = json_decode($p['img'], true);
                        ?>
								<tr>
									<td class="cart_product">
										<a href=""><img src="{{ asset('upload/product/'.$p['img'][0]) }}" alt=""></a>
									</td>
									<td class="cart_description">
										<h4><a href="">{{ $p['name'] }}</a></h4>
										<p>Web ID: {{ $p['id'] }}</p>
									</td>
									<td class="cart_price">
										<p>${{ $p['price'] }}</p>
									</td>
									<td class="cart_quantity">
										<div class="cart_quantity_button">
											<a class="cart_quantity_up" href="" data-id="{{ $p['id'] }}"> + </a>
											<input class="cart_quantity_input" type="text" name="quantity" value="{{ $p['quantity'] }}" autocomplete="off" size="2">
											<a class="cart_quantity_down" href="" data-id="{{ $p['id'] }}"> - </a>
										</div>
									</td>
									<td class="cart_total">
										<p class="cart_total_price"  data-id="{{ $p['id'] }}" >${{ $p['total_item'] ?? ($p['price'] * $p['quantity']) }}</p>
									</td>
									<td class="cart_delete">
										<a class="cart_quantity_delete" href="" data-id="{{ $p['id'] }}"><i class="fa fa-times"></i></a>
									</td>
								</tr>
						<?php
								}
							} else echo " Bạn chưa thêm sản phẩm nào vào giỏ hàng!";
						?>

					</tbody>
				</table>
			</div>
		</div>
	</section> <!--/#cart_items-->

	<section id="do_action">
		<div class="container">
			<div class="heading">
				<h3>What would you like to do next?</h3>
				<p>Choose if you have a discount code or reward points you want to use or would like to estimate your delivery cost.</p>
			</div>
			<div class="row">
				<div class="col-sm-6">
					<div class="chose_area">
						<ul class="user_option">
							<li>
								<input type="checkbox">
								<label>Use Coupon Code</label>
							</li>
							<li>
								<input type="checkbox">
								<label>Use Gift Voucher</label>
							</li>
							<li>
								<input type="checkbox">
								<label>Estimate Shipping & Taxes</label>
							</li>
						</ul>
						<ul class="user_info">
							<li class="single_field">
								<label>Country:</label>
								<select>
									<option>United States</option>
									<option>Bangladesh</option>
									<option>UK</option>
									<option>India</option>
									<option>Pakistan</option>
									<option>Ucrane</option>
									<option>Canada</option>
									<option>Dubai</option>
								</select>
								
							</li>
							<li class="single_field">
								<label>Region / State:</label>
								<select>
									<option>Select</option>
									<option>Dhaka</option>
									<option>London</option>
									<option>Dillih</option>
									<option>Lahore</option>
									<option>Alaska</option>
									<option>Canada</option>
									<option>Dubai</option>
								</select>
							
							</li>
							<li class="single_field zip-field">
								<label>Zip Code:</label>
								<input type="text">
							</li>
						</ul>
						<a class="btn btn-default update" href="">Get Quotes</a>
						<a class="btn btn-default check_out" href="">Continue</a>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="total_area">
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
						<ul>
							<li>Cart Sub Total <span class="cart_sub_total">${{ $sub_total }}</span></li>
							<li>Eco Tax <span class="eco_tax">${{ $eco_tax }}</span></li>
							<li>Shipping Cost <span class="shipping_cost">Free</span></li>
							<li>Total <span class="xxxx">${{ $total }}</span></li>
						</ul>
							<a class="btn btn-default update" href="">Update</a>
							<a class="btn btn-default check_out" href="">Check Out</a>
					</div>
				</div>
			</div>
		</div>
	</section><!--/#do_action-->
@endsection
@section('cart')

	<script>
		$(document).ready(function() {
			$('.cart_quantity_up').click(function(e) {
				e.preventDefault(); 
				var getID = $(this).data('id');
				//alert(getID);
				updateCart(getID, 'tang');
				
			});
			$('.cart_quantity_down').click(function(e) {
				e.preventDefault(); 
				var getID = $(this).data('id');
				//alert(getID);
				updateCart(getID, 'giam');

			});
			$('.cart_quantity_delete').click(function(e) {
				e.preventDefault(); 
				var getID = $(this).data('id');
				//alert(getID);
				updateCart(getID, 'xoa');

			});

			function updateCart(getID, action){
				$.ajax({
					url: "{{ route('cart.update') }}",
					method: 'post',
					data: {
						id: getID,
						action : action,
						_token: '{{ csrf_token() }}'
					},
					success: function(data){
						console.log(data);
						var row = $('a[data-id="' + getID + '"]').closest('tr');
						if(action == 'xoa'){
							$('a[data-id="' + getID + '"]').closest('tr').remove();
						}else {
							if(data.cart[getID]){
								var new_qty = data.cart[getID].quantity;
								var new_total = data.cart[getID].total_item;
								console.log(new_total);
								row.find('.cart_quantity_input').val(new_qty);
								row.find('.cart_total_price').text('$'+new_total);

							} else {
								row.remove();
							}
						}

						console.log(data.sub_total);

						$('.cart-count').text(data.cart_qty);
						$('.cart_sub_total').text('$' + data.sub_total);
						$('.eco_tax').text('$' + data.eco_tax);
						$('.shipping_cost').text(data.shipping === 0 ? 'Free' : '$' + data.shipping);
						$('.xxxx').text('$' + data.total);
					}
				});
			}
		});
	</script>

@endsection