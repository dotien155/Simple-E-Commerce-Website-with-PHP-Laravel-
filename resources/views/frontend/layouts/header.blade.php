<header id="header"><!--header-->
		<div class="header_top"><!--header_top-->
			<div class="container">
				<div class="row">
					<div class="col-sm-6">
						<div class="contactinfo">
							<ul class="nav nav-pills">
								<li><a href="#"><i class="fa fa-phone"></i> +84 779591820</a></li>
								<li><a href="#"><i class="fa fa-envelope"></i> dothingoctienma1@gmail.com</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="social-icons pull-right">
							<ul class="nav navbar-nav">
								<li><a href="#"><i class="fa fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa fa-twitter"></i></a></li>
								<li><a href="#"><i class="fa fa-linkedin"></i></a></li>
								<li><a href="#"><i class="fa fa-dribbble"></i></a></li>
								<li><a href="#"><i class="fa fa-google-plus"></i></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div><!--/header_top-->
		
		<div class="header-middle"><!--header-middle-->
			<div class="container">
				<div class="row">
					<div class="col-md-4 clearfix">
						<div class="logo pull-left">
							<a href="{{ url('frontend/index')}}"><img src="{{ asset('frontend/images/home/logo.png') }}" alt="" /></a>
						</div>
						<div class="btn-group pull-right clearfix">
							<div class="btn-group">
								<button type="button" class="btn btn-default dropdown-toggle usa" data-toggle="dropdown">
									USA
									<span class="caret"></span>
								</button>
								<ul class="dropdown-menu">
									<li><a href="">Canada</a></li>
									<li><a href="">UK</a></li>
								</ul>
							</div>
							
							<div class="btn-group">
								<button type="button" class="btn btn-default dropdown-toggle usa" data-toggle="dropdown">
									DOLLAR
									<span class="caret"></span>
								</button>
								<ul class="dropdown-menu">
									<li><a href="">Canadian Dollar</a></li>
									<li><a href="">Pound</a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-8 clearfix">
						<div class="shop-menu clearfix pull-right">
							<ul class="nav navbar-nav">
								@auth
								   <!-- da login -->
								<li><a href="{{ url('/frontend/account') }}"><i class="fa fa-user"></i> Account</a></li>
								<li><a href=""><i class="fa fa-star"></i> Wishlist</a></li>
								<li><a href="{{ url('frontend/checkout')}}"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="{{ url('frontend/cart') }}">
									<i class="fa fa-shopping-cart"></i>
									Cart
									<span class="cart-count">{{session('cart_qty',0)}}</span>
									</a>
								</li>
								<li>
									<a href="{{ route('logout') }}" onclick="event.preventDefault();
										document.getElementById('logout-form').submit();">
            							<i class="fa fa-lock"></i> Logout
        							</a>
        							<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
           							 @csrf
        							</form>
								</li>
								@endauth

								@guest
								<li><a href=""><i class="fa fa-star"></i> Wishlist</a></li>
								<li><a href="{{ url('frontend/checkout')}}"><i class="fa fa-crosshairs"></i> Checkout</a></li>
								<li><a href="{{ url('frontend/cart') }}"><i class="fa fa-shopping-cart"></i> Cart</a></li>
								<li><a href="{{ url('/frontend/login/') }}"><i class="fa fa-lock"></i> Login</a></li>
								<li><a href="{{ url('/frontend/register/') }}"><i class="fa fa-lock"></i> Register</a></li>
								@endguest
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div><!--/header-middle-->
	
		<div class="header-bottom"><!--header-bottom-->
			<div class="container">
				<div class="row">
					<div class="col-sm-9">
						<div class="navbar-header">
							<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						<div class="mainmenu pull-left">
							<ul class="nav navbar-nav collapse navbar-collapse">
								<li><a href="{{ url('frontend/index') }}" class="active">Home</a></li>
								<li class="dropdown"><a href="#">Shop<i class="fa fa-angle-down"></i></a>
                                    <ul role="menu" class="sub-menu">
                                        <li><a href="{{ url('frontend/my-product')}}">Products</a></li>
										<!-- <li><a href="{{ url('frontend/detail-product/{id}')}}">Product Details</a></li>  -->
										<li><a href="{{ url('frontend/checkout')}}">Checkout</a></li> 
										<li><a href="{{ url('frontend/cart')}}">Cart</a></li> 
                                    </ul>
                                </li> 
								<li class="dropdown"><a href="">Blog<i class="fa fa-angle-down"></i></a>
                                    <ul role="menu" class="sub-menu">
                                        <li><a href="{{ url('/frontend/blog/') }}">Blog List</a></li>
										<li><a href="{{ url('/frontend/blog/blog_detail/') }}">Blog Single</a></li>
                                    </ul>
                                </li> 
								<li><a href="404.html">404</a></li>
								<li><a href="contact-us.html">Contact</a></li>
								<li><a href="{{ url('frontend/search')}}">Search Advanced</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="search_box pull-right">
							<form action="{{ route('search.advanced') }}" method="GET">
								<input type="text" placeholder="Search" name="search"/>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div><!--/header-bottom-->
	</header><!--/header-->