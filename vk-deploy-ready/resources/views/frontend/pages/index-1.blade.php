 @include('frontend.layouts.app1')

	<!-- Start main-content -->
	<div class="main-content-area">
		<!-- Section: home -->
		<section id="home" class="">
			<div class="container-fluid p-0">
				<div class="row">
					<div class="col">
						<!-- START Home Slider REVOLUTION SLIDER 6.0.8 -->
						<p class="rs-p-wp-fix"></p>
						<rs-module-wrap id="rev_slider_2_1_wrapper" data-alias="home-slider" data-source="gallery" style="background:transparent;padding:0;margin:0px auto;margin-top:0;margin-bottom:0;">
							<rs-module id="rev_slider_2_1" style="display:none;" data-version="6.0.8">
								<rs-slides>
									<rs-slide data-key="rs-4" data-title="Slide" data-thumb="{{asset('assets/newimg/images/bg/bg1.jpg')}}" data-anim="ei:d;eo:d;s:1000;r:0;t:fade;sl:0;">
										<img src="{{asset('assets/newimg/images/bg/bg1.jpg')}}" title="bg1.jpg" width="1920" height="500" class="rev-slidebg" data-no-retina>
					
									</rs-slide>
										<rs-slide class="slider3" data-key="rs-6" data-title="Slide" data-thumb="{{asset('assets/newimg/images/bg/bannner2-01.jpg')}}" data-anim="ei:d;eo:d;s:1000;r:0;t:fade;sl:0;">
										<img src="{{asset('assets/newimg/images/bg/bannner2-01.jpg')}}" title="bg2.jpg" width="1920" height="500" class="rev-slidebg" data-no-retina>										
										<rs-layer id="slider-2-slide-5-layer-6"  data-type="text" data-rsp_ch="on" data-xy="x:c;y:m;yo:-59px,-33px,-33px,-16px;" data-text="w:normal;s:120,99,75,52;l:120,105,79,58;ls:-1px,0px,0px,0px;fw:900;a:center;" data-dim="w:880px,726px,551px,476px;" data-frame_0="y:-50,-41,-31,-19;" data-frame_1="st:1500;sp:1000;sR:1500;" data-frame_999="o:0;st:w;sR:6500;" style="" ><img src="{{asset('assets/newimg/images/bg/3dImg.png')}}" class="3dImgbanner">  </rs-layer>

									</rs-slide>
									<rs-slide data-key="rs-5" data-title="Slide" data-thumb="{{asset('assets/newimg/images/bg/bg2.jpg')}}" data-anim="ei:d;eo:d;s:1000;r:0;t:fade;sl:0;">
										<img src="{{asset('assets/newimg/images/bg/bg2.jpg')}}" title="bg2.jpg" width="1920" height="500" class="rev-slidebg" data-no-retina>

									</rs-slide>
									
								</rs-slides>
								<rs-progress class="rs-bottom" style="visibility: hidden !important;"></rs-progress>
							</rs-module>
						</rs-module-wrap>
						<!-- END REVOLUTION SLIDER -->
					</div>
				</div>
			</div>
		</section>

		<!-- Section: About -->
		<section class="bg-white-f5">
			<div class="container">
				<div class="section-content">
					<div class="row">
						
						<div class="col-xl-12">
							<div class="row section-typo-light">
							<!-- 	<div class="col-sm-6 col-lg-2">
									<div class="bg-img-cover bg-no-repeat pt-4 pb-10 mb-30" style="background-image: url(images/about/a1.png);">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
											<div class="icon-box-wrapper">
												<div class="icon-wrapper">
													<a class="icon icon-type-image icon-default">
													<img src="images/icon/Layer-1.png" alt="Image"></a>
												</div>
												<div class="icon-text">
													<h4 class="icon-box-title">43</h4>
													<div class="content">
														<p>LEARNERS</p>
													</div>
												</div>
												<div class="clearfix"></div>
											</div>
										</div>
									</div>
								</div> -->
								<div class="col-sm-6 col-lg-2">
									<div class="bg-img-cover bg-no-repeat pt-4 pb-10 mb-30" style="background-image: url({{asset('assets/newimg/images/about/a3.png')}});">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
											<div class="icon-box-wrapper">
												<div class="icon-wrapper">
													<a class="icon icon-type-image icon-default">
													<img src="{{asset('assets/newimg/images/icon/Layer-4.png')}}" alt="Image"></a>
												</div>
												<div class="icon-text">
													<h4 class="icon-box-title">{{$coursescount}}</h4>
													<div class="content">
														<p>E-LEARNING COURSES</p>
													</div>
												</div>
												<div class="clearfix"></div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-6 col-lg-2">
									<div class="bg-img-cover bg-no-repeat pt-4 pb-10 mb-md-30" style="background-image: url({{asset('assets/newimg/images/about/a2.png')}});">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
											<div class="icon-box-wrapper">
												<div class="icon-wrapper">
													<a class="icon icon-type-image icon-default">
													<img src="{{asset('assets/newimg/images/icon/Layer-3.png')}}" alt="Image"></a>
												</div>
												<div class="icon-text">
													<h4 class="icon-box-title">890</h4>
													<div class="content">
														<p>WEBINARS</p>
													</div>
												</div>
												<div class="clearfix"></div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-6 col-lg-2">
									<div class="bg-img-cover bg-no-repeat pt-4 pb-10" style="background-image: url({{asset('assets/newimg/images/about/a4.png')}});">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
											<div class="icon-box-wrapper">
												<div class="icon-wrapper">
													<a class="icon icon-type-image icon-default">
													<img src="{{asset('assets/newimg/images/icon/Layer-2.png')}}" alt="Image"></a>
												</div>
												<div class="icon-text">
													<h4 class="icon-box-title">{{$seminarcount}}</h4>
													<div class="content">
														<p>SEMINARS</p>
													</div>
												</div>
												<div class="clearfix"></div>
											</div>
										</div>
									</div>
								</div>
									<div class="col-sm-6 col-lg-2">
									<div class="bg-img-cover bg-no-repeat pt-4 pb-10" style="background-image: url({{asset('assets/newimg/images/about/a1.png')}});">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
											<div class="icon-box-wrapper">
												<div class="icon-wrapper">
													<a class="icon icon-type-image icon-default">
													<img src="{{asset('assets/newimg/images/icon/Layer-6.png')}}" alt="Image"></a>
												</div>
												<div class="icon-text">
													<h4 class="icon-box-title">{{$crttrainingcount}}</h4>
													<div class="content">
														<p>CRT TRAININGS</p>
													</div>
												</div>
												<div class="clearfix"></div>
											</div>
										</div>
									</div>
								</div>
									<div class="col-sm-6 col-lg-2">
									<div class="bg-img-cover bg-no-repeat pt-4 pb-10" style="background-image: url({{asset('assets/newimg/images/about/a2.png')}});">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
											<div class="icon-box-wrapper">
												<div class="icon-wrapper">
													<a class="icon icon-type-image icon-default">
													<img src="{{asset('assets/newimg/images/icon/Layer-5.png')}}" alt="Image"></a>
												</div>
												<div class="icon-text">
													<h4 class="icon-box-title">{{$executivebrifing}}</h4>
													<div class="content">
														<p>EXECUTIVE BRIEFINGS</p>
													</div>
												</div>
												<div class="clearfix"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Divider -->


		<!-- Section: Offering -->
		<section class="Homeabout">
			<div class="about-shape">
                                     <img src="{{asset('assets/newimg/images/shape.png')}}" alt="">
                                 </div>
			<div class="container" style="padding-top: 30px;padding-bottom: 30px;">
				<div class="section-content">
					<div class="row">
						<div class="col-lg-7 col-md-12 col-sm-12 col-12">
							
							<div class="section-title">
			                        <h5>About us</h5>
			                        <h2>Exclusive Features</h2>
			                        <p>VidyaKosh is a Learning Management System of NIC providing a platform for learning various concepts on Emerging Technologies namely, Artificial Intelligence and Deep Learning, ELK Stack for Data Analytics, Internet of Things etc. Geographic Information System(GIS), Development of Mobile Apps on Android and iOS Platforms, Network Technologies and its components, Enterpise Archtecture, Cyber Security, Cloud and Data Centre, API Mangement, Agile Development & DevOPs, Software Quality etc.</p>
                               </div>
							<div class="row">
								<div id="ExclusiveFeature" class="owl-carousel owl-theme tm-owl-carousel-3col" data-nav="true" data-autoplay="true" data-loop="true" data-duration="6000" data-smartspeed="2000" data-margin="30" data-stagepadding="0">
									<div class="tm-carousel-item InductionIcon">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="{{asset('assets/newimg/images/icon/i1.png')}}" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20"> Capacity Building</h4>
											</div>
										</div>						
									</div>
								</div>
									<div class="tm-carousel-item InductionIcon">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="{{asset('assets/newimg/images/icon/i2.png')}}" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20"> Individual Grooming</h4>
												
												
											</div>
										</div>								
									</div>
								</div>
									<div class="tm-carousel-item InductionIcon">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="{{asset('assets/newimg/images/icon/i3.png')}}" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20"> Multi Platform Accesibility</h4>
												
												
											</div>
										</div>							
									</div>
								</div>
									<div class="tm-carousel-item InductionIcon">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default  mb-sm-20" style="text-align: center;"> <img src="{{asset('assets/newimg/images/icon/i4.png')}}" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20">Self Assesment</h4>
												
											</div>
										</div>								
									</div>
								</div>
									<div class="tm-carousel-item InductionIcon">
										<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
									<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="{{asset('assets/newimg/images/icon/i5.png')}}" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20">PAN India Access</h4>
												
												
											</div>
										</div>								
									</div>
								</div>
							</div>







								<!-- <div class="col-lg-4 InductionIcon">

									<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="images/icon/i1.png" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20"> Capacity Building</h4>
												
												
											</div>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								<div class="col-lg-4 InductionIcon">
									<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="images/icon/i2.png" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20"> Individual Grooming</h4>
												
												
											</div>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								<div class="col-lg-4 InductionIcon">
									<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="images/icon/i3.png" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20"> Multi Platform Accesibility</h4>
												
												
											</div>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								<div class="col-lg-4 InductionIcon">
									<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default  mb-sm-20" style="text-align: center;"> <img src="images/icon/i4.png" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20">Self Assesment</h4>
												
											</div>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								<div class="col-lg-4 InductionIcon">
									<div class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
										<div class="icon-box-wrapper">
											<div class="icon-wrapper"> <a class="icon icon-type-image icon-default mb-sm-20" style="text-align: center;"> <img src="images/icon/i5.png" alt="Image"> </a></div>
											<div class="icon-text">
												<h4 class="icon-box-title mb-20">PAN India Access</h4>
												
												
											</div>
											<div class="clearfix"></div>
										</div>
									</div>
								</div> -->
							</div>
						</div>
						<div class="col-lg-5 col-md-12 col-sm-12 col-12">
							<div class="mgt-60">
								     <div class="about-image-tow">
                        <img src="{{asset('assets/newimg/images/startup-photos.jpg')}}" alt="about">
                        <div class="about-shape-tow">
                            <img src="{{asset('assets/newimg/images/shape-2.png')}}" alt="shape">
                        </div>
                        <div class="about-shape-three">
                            <img src="{{asset('assets/newimg/images/shape-3.png')}}" alt="shape">
                        </div>
                    </div>      		
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Divider -->

		<!-- Section: Popular Courses -->
		<section class="bg-silver-light pt-3">
			<div class="container" style="padding-top: 15px;">
				<div class="section-title">
					<div class="row justify-content-md-center">
						<div class="col-md-8">
							<div class="text-center">
								<div class="tm-sc  section-title section-title-style1 text-center">
									<div class="title-wrapper">
										
										<h2 class="title" style="margin: 0;"><span class="" style="font-size: 30px;">Trending E-learning Courses</span></h2>
										<div class="title-seperator-line"></div>
										<div class="paragraph" style="margin-bottom:15px">
											<!--<img class="" src="{{asset('assets/newimg/images/icon/dot-icon.png')}}" alt="" width="21" height="15"/>-->
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="section-content">
					<div class="row">
						<div class="col-sm-12">
							<div class="tm-sc tm-sc-lp-list-courses tm-sc-lp-list-courses-carousel owl-dots-light-skin owl-dots-center">
								<div id="learnpress-holder-296838" class="owl-carousel owl-theme tm-owl-carousel-3col" data-nav="true" data-autoplay="true" data-loop="true" data-duration="6000" data-smartspeed="2000" data-margin="30" data-stagepadding="0">
									@foreach($trendingcourse as $trendingcourses)
									<div class="tm-carousel-item mathematics">
										<div class="course-item ">
											<div class="course-thumb"> <a href="{{ route('courses.show', [$trendingcourses->slug]) }}"><img width="360" height="240" src="{{asset('storage/uploads/'.$trendingcourses->course_image)}}" class="img-fullwidth" alt=""/></a></div>
											<div class="course-details">
												
												<h4 class="course-title"> <a href="{{ route('courses.show', [$trendingcourses->slug]) }}">@if(strlen(strip_tags($trendingcourses->title))>25){{substr(strip_tags(ucwords($trendingcourses->title)), 0, 22)}}...@else{{strip_tags(ucwords($trendingcourses->title))}}@endif</a></h4>
                                                 <div class="course-description"> <span class="cat-link"><a href="{{ route('courses.show', [$trendingcourses->slug]) }}">@if(strlen(strip_tags($trendingcourses->description))>=25){{substr(strip_tags($trendingcourses->description), 0, 65)}}...@else{{strip_tags($trendingcourses->description)}} @endif</a></span> </div>
												
												<div class="course-footer d-flex justify-content-between align-items-center">
												   <!--	<div class="course-meta">
													   <span class="player"><i class="fa fa-clock-o"></i> 3 hours 20 min</span>
													</div> -->
														<div class="course-meta">
														<div class="starbase">
													  @for($i=1; $i<=5; $i++)
													    <span class="star"> <i class="fa fa-star-o"></i> </span>	
													  @endfor
													</div>
													
														<div class="overlaystar">
															@php $rat = DB::table('reviews')
														   ->where('reviewable_id', $trendingcourses->course_id)
															->groupBy('reviewable_id')->avg('rating'); 
															@endphp
															@for($i=1; $i<=$rat; $i++)
                                         <span class="star"> <i class="fa fa-star"></i> </span>	
													  @endfor
													</div>
													</div>
													
													<div class="course-meta">
												     <span class="player"><i class="fa fa-play-circle"></i> <?php echo $db=DB::table('lessons')->where('course_id',$trendingcourses->course_id)->count();?> Lessons</span>
											        </div>

												</div>
												
												<div class="course-footer d-flex justify-content-between align-items-center">
													<div class="course-meta">
													   <span class="course__price"><span class="StudentsNo">@php echo $db=DB::table('course_student')->where('course_id',$trendingcourses->course_id)->count();@endphp</span> <span class="course__before-price">Enrolled</span></span>
													</div>
													<div class="course-meta">
												   <a href="{{ route('courses.show', [$trendingcourses->slug]) }}" class="ReadMore">Read More</a>
											        </div>

												</div>
                                           <!--<div class="ReadMore"> Read More</div>-->
													
													

											</div>

										</div>
									</div>
									
									@endforeach
									
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Divider -->


		<!-- Section: Partners Section -->
		<section class="PartnersSec">
			<div class="container" style="padding: 0;">
				<div class="section-content">
					<div class="row">
						<div class="col-sm-12">
							
								<div id="learnpress-holder-296838" class="owl-carousel owl-theme tm-owl-carousel-6col" data-nav="true" data-autoplay="true" data-loop="true" data-duration="6000" data-smartspeed="2000" data-margin="30" data-stagepadding="0">
									<div class="tm-carousel-item">
										<a href="#"><img src="{{asset('assets/newimg/images/partners/01.png')}}" alt=""/></a>									
									</div>
									<div class="tm-carousel-item">
										<a href="#"><img src="{{asset('assets/newimg/images/partners/02.png')}}" alt=""/></a>									
									</div>
									<div class="tm-carousel-item">
										<a href="#"><img src="{{asset('assets/newimg/images/partners/03.png')}}" alt=""/></a>									
									</div>
									<div class="tm-carousel-item">
										<a href="#"><img src="{{asset('assets/newimg/images/partners/04.png')}}" alt=""/></a>									
									</div>
									<div class="tm-carousel-item">
										<a href="#"><img src="{{asset('assets/newimg/images/partners/05.png')}}" alt=""/></a>									
									</div>
									<div class="tm-carousel-item">
										<a href="#"><img src="{{asset('assets/newimg/images/partners/06.png')}}" alt=""/></a>									
									</div>
									<div class="tm-carousel-item">
										<a href="#"><img src="{{asset('assets/newimg/images/partners/07.png')}}" alt=""/></a>									
									</div>
								</div>
						</div>
					</div>
				</div>
			</div>
		</section>
<!--------login and how it work modal start---->
 @include('frontend.layouts.modals.loginModal')
		
<div class="modal fade" id="howItWorkModal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:2px!important;">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                 <div class="modal-header backgroud-style">
 <button type="button" class="close hide-modal" data-dismiss="modal">&times;</button>
                    <div class="gradient-bg"></div>
                    <div class="popup-logo">
                        <img src="{{asset('assets/images/nic1.png')}}" alt="">
                    </div>
                    <div class="popup-text text-center">
                        @if(isset($logo))
                        <p><img src="{{asset('assets/images/'.$logo)}}"></p>
                        @else
                        <p><img src="{{asset('assets/images/nic.png')}}"></p>
                        @endif
                    </div>
                   

                </div>

                <!-- Modal body --> 
                <div class="modal-body" style="padding: 30px;">                   
                   <iframe src="https://www.youtube-nocookie.com/embed/fUiZPKZivnw" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>                  
                </div>
            </div>
        </div>
    </div>
		<!--------login and how it work modal end---->
	</div>
	<!-- end main-content -->
 @include('cookie-consent::index')
        @include('frontend.layouts.partials.footer')

