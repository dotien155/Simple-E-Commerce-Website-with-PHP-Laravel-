@extends('frontend.layouts.app')

@section('content')
<div class="col-sm-9">
					<div class="blog-post-area">
						<h2 class="title text-center">Latest From our Blog</h2>
						<div class="single-blog-post">
							<h3>{{ $data->title }}</h3>
							<div class="post-meta">
								<ul>
									<li><i class="fa fa-user"></i> Mac Doe</li>
									<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
									<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
								</ul>
								<!-- <span>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star-half-o"></i>
								</span> -->
							</div>
							<a href="">
								<img src="{{asset('upload/blog/image/'.$data->image) }}" alt="">
							</a>
							<p>
								{{ $data->description }}
                            </p>
                            <div>
                                 {!! $data->content !!}
                            </div>

							<div class="pager-area">
								<ul class="pager pull-right">
							    	@if($prev)
                                   <li><a href="{{ route('blog_detail.show', $prev->id) }}">Pre</a></li>
                                   @endif

                                   @if($next)
                                   <li><a href="{{ route('blog_detail.show', $next->id) }}">Next</a></li>
                                   @endif
								</ul>
							</div>
						</div>
					</div><!--/blog-post-area-->

					<div class="rating-area">
					<div class="rate">
                        <div class="vote">
						   <ul class="ratings">
						   <li class="rate-this">Rate this item:</li>
						   
						   <li>
                           @for ($i = 1; $i <= 5; $i++)
                               @php
                                   $class = 'ratings_stars';
                                   if ($i <= $avgRating) {
                                   $class .= ' ratings_over';
                                   } 
                                @endphp
                           <div class="star_{{ $i }} {{ $class }}"><input value="{{ $i }}" type="hidden"></div>
                           @endfor
                           <span class="rate-np">{{ round($avgRating, 1) }}</span> <!--TBC diem danh gia cua blog -->		   
						   </li>
                           </ul>
                        </div> 
                    </div>
						<ul class="tag">
							<li>TAG:</li>
							<li><a class="color" href="">Pink <span>/</span></a></li>
							<li><a class="color" href="">T-Shirt <span>/</span></a></li>
							<li><a class="color" href="">Girls</a></li>
						</ul>
					</div>    
					<!--/rating-area-->

					<div class="socials-share">
						<a href=""><img src="{{asset ('frontend/images/blog/socials.png') }}" alt=""></a>
					</div><!--/socials-share-->
						
				
					<div class="response-area">
						<h2>{{ count($comments)}} RESPONSES</h2>
						<ul class="media-list">
							@foreach($comments ->where('level',0) as $cmt)
							<li class="media" data-id="{{ $cmt->id }}">
								
								<a class="pull-left" href="#">
									<img class="media-object"  style="width: 100px; height: auto;" src="{{ asset('upload/user/avatar/'.$cmt->avatar) }} " alt="">
								</a>
								<div class="media-body">
									<ul class="sinlge-post-meta">
										<li><i class="fa fa-user"></i> {{ $cmt->name }}</li>
										<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
									<p>{{ $cmt->comment }}</p>
									<button class="btn btn-primary btnRep"><i class="fa fa-reply"></i>Reply</button>
								</div>
								<div class="replay-box showFormRep" style="display: none">
									<div class="row">
										<div class="col-sm-12">
											<h2>replay</h2>
											<form method="POST" action="" >
												@csrf
												<div class="text-area">
													<div class="blank-arrow">
														<label>Your Name</label>
													</div>
													<span>*</span>
													<textarea name="reply" rows="5" required></textarea>
													<input type="hidden" name="level" value="{{ $cmt->id }}">
													<button type="submit" class="btn btn-primary btnPostReply" id= "btnPostReply">Post Comment Reply</button>
												</div>
											</form>
										</div>
									</div>
							    </div>

								<!-- reply -->
								<ul class="reply-list" >
								@foreach($comments->where('level',$cmt->id) as $rep )
								<li class="media second-media" data-id="{{ $rep->id }}">
									<a class="pull-left" href="#">
										<img class="media-object"  style="width: 100px; height: auto;" src="{{ asset('upload/user/avatar/'.$rep->avatar) }}" alt="">
									</a>
									<div class="media-body">
										<ul class="sinlge-post-meta">
											<li><i class="fa fa-user"></i>{{ $rep->name }}</li>
											<li><i class="fa fa-clock-o"></i> 1:33 pm</li>
											<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
										</ul>
										<p>{{ $rep->comment }}</p>
										<!-- <a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Reply</a> -->
								</li>
								@endforeach
							</ul>
							</li>

							<!--/Repaly Box-->
							@endforeach
						</ul>		
					</div><!--/Response-area-->
					
					<div class="replay-box">
						<div class="row">
							<div class="col-sm-12">
								<h2>Leave a replay</h2>
								<form method="POST" action="">
								    @csrf
									<div class="text-area">
										<div class="blank-arrow">
											<label>Your Name</label>
										</div>
										<span>*</span>
										<textarea name="comment" rows="11" required></textarea>
										<input type="hidden" name="level" value="0">
										<button type="submit" class="btn btn-primary btnPostComment" id="btnPostComment">Post Comment</button>
									</div>
								</form>
							</div>
						</div>
					</div><!--/Repaly Box-->
				</div>	



@endsection

@section("rate")
    <script>
    	
    	$(document).ready(function(){
			//rate 
			$.ajaxSetup({
                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
			//vote
			$('.ratings_stars').hover(
	            // Handles the mouseover
	            function() {
	                $(this).prevAll().andSelf().addClass('ratings_hover');
	                // $(this).nextAll().removeClass('ratings_vote'); 
	            },
	            function() {
	                $(this).prevAll().andSelf().removeClass('ratings_hover');
	                // set_votes($(this).parent());
	            }
	        );

			$('.ratings_stars').click(function(){

			//goi php vao
			
			var checkLogin = "{{ Auth::Check() }}";
			if(checkLogin) {
				var rate = $(this).find("input").val();
				var blogID = "{{ $data->id }}";
				alert(rate);
				if($(this).hasClass('ratings_over')) {
					$(".ratings_stars").removeClass('ratings_over');
					$(this).prevAll().andSelf().addClass('ratings_over');

				}else {
					$(this).prevAll().andSelf().addClass('ratings_over');
				}
				$.ajax({
					type:'post',
					url: '{{ route("blog.rate") }}',
					data:{
						rate:rate,
						id_blog:blogID,
					},
					success:function(data) {
						console.log(data);

					}
				});		
			}else {
				alert('Vui long login de rate!');
			}
		    });
		
            //comment
			$('.btnPostComment').click(function(e){
				//alert(22);
				e.preventDefault();
				var checkLogin = "{{ Auth::check() }}";
				if(checkLogin) {

					var comment = $('textarea[name="comment"]').val().trim();
					var level = $(this).closest('form').find('input[name="level"]').val().trim();
					console.log(level);
					if(comment === '') {
						alert('Vui lòng nhập nội dung bình luận!');
						return;
					}

					var blogID = "{{ $data->id }}";
					console.log(blogID);

					$.ajax({
					type: 'POST',
					url: '{{ url("frontend/blog_detail") }}/' + blogID,
					data: {
						id_blog: blogID,
						comment: comment,
						level: level
						},
					success: function(data) {
						console.log(data);
						let cmt = data.comment;
						let img = "{{ asset('upload/user/avatar') }}" + "/" + cmt.avatar;
						
							let xx = `
							<li class="media" data-id="${cmt.id}">
								<a class="pull-left" href="#">
									<img class="media-object"  style="width: 100px; height: auto;" src="${img}" alt="">
								</a>
								<div class="media-body">
									<ul class="sinlge-post-meta">
											<li><i class="fa fa-user"></i> ${cmt.name}</li>
											<li><i class="fa fa-clock-o"></i> ${cmt.created_at}</li>
											<li><i class="fa fa-calendar"></i>  </li>
									</ul>
									<p>${cmt.comment}</p>
									<a class="btn btn-primary" id="btnPostComment" href="#"><i class="fa fa-reply"></i> Reply</a>

									<ul class="reply-list" ></ul>
								</div>
							</li>
					        `;
						$("ul.media-list").append(xx);
					}
					});
				}else {
					alert('Vui lòng đăng nhập để bình luận!');
					}
			});

			$('.btnRep').click(function(e) {
				//alert('ok');
				e.preventDefault();
				$('.showFormRep').hide();
				$(this).closest('li.media').find('.showFormRep').show();

			});
			$('.btnPostReply').click(function(e) {
				//alert('ok');
				e.preventDefault();
				var checkLogin = "{{ Auth::check() }}";
				if(checkLogin) {

					var comment = $(this).closest('form').find('textarea[name="reply"]').val().trim();
					var level = $(this).closest('form').find('input[name="level"]').val().trim();
					console.log(level);
					if(comment === '') {
						alert('Vui lòng nhập nội dung bình luận!');
						return;
					}

					var blogID = "{{ $data->id }}";
					console.log(blogID);

					$.ajax({
					type: 'POST',
					url: '{{ url("frontend/blog_detail") }}/' + blogID,
					data: {
						id_blog: blogID,
						comment: comment,
						level: level
						},
					success: function(data) {
						console.log(data);
						let cmt = data.comment;
						let img = "{{ asset('upload/user/avatar') }}" + "/" + cmt.avatar;
			
						
							let xx = `
							<li class="media second-media" data-id="${cmt.id}">
								<a class="pull-left" href="#">
									<img class="media-object"  style="width: 100px; height: auto;" src="${img}" alt="">
								</a>
								<div class="media-body">
									<ul class="sinlge-post-meta">
										<li><i class="fa fa-user"></i> ${cmt.name}</li>
										<li><i class="fa fa-clock-o"></i> ${cmt.created_at}</li>
										<li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
									</ul>
									<p>${cmt.comment}</p>
								</div>
							</li>
					        `;
							let cmtCha = $('li.media[data-id="' + level + '"]');

							cmtCha.find('ul.reply-list').append(xx);
							cmtCha.find('.showFormRep').hide();

	
					}
					});
				}else {
					alert('Vui lòng đăng nhập để bình luận!');
					}


				

			});
		});
	
    </script>

@endsection