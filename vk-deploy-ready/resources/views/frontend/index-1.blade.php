 @include('frontend.layouts.app1')
 <style type="text/css">
    feature-list a {
    color: #da2d29 !important;
}
       .container {
           max-width: 97% !important;
       }
     .course-tooltip1 {
         position: absolute;
         top: 0;
         left: 0;
         width: 100%;
         z-index: 1;
     }

     .course-tooltip1 .tooltip-label1 {
         background-color: #5c5b5b;
         color: #fff;
         text-transform: uppercase;
         font-weight: 600;
         display: inline-block;
         padding: 4px 10px 4px 12px;
         -webkit-border-radius: 4px 4px 4px 0;
         -moz-border-radius: 4px 4px 4px 0;
         border-radius: 4px 4px 4px 0;
         font-size: 12px;
         position: relative;
     }

     .float-right {
         float: right !important;
     }

     .wrap {
   background: #2c367b;
   color: white;
   height: 49%;
   width: 100%;
   max-width: 100%;
   overflow: hidden;
   box-sizing: border-box;
   padding: 10px;
   border: 1px solid #000;
   border-radius: 7px 0px 0px 5px;

}

.newsTickerCon {
   font-family: 'Open Sans';
   font-weight: 400;
   width: 100%;
   height: 380px;
   overflow: hidden;
   padding: 0;
   margin: 0;
}

.newsTickerCon ul {
   list-style: none;
   position: relative;
   padding: 0px;
   margin: 0px
}

.wrap-1 {
   background: #2c367b;
   color: white;
   height: 49%;
   width: 100%;
   max-width: 100%;
   overflow: hidden;
   box-sizing: border-box;
   padding: 10px;
   border: 1px solid #000;
   border-radius: 7px 0px 0px 5px;
}

.newsTickerCon-1 {
   font-family: 'Open Sans';
   font-weight: 400;
   width: 100%;
   height: 380px;
   overflow: hidden;
   padding: 0;
   margin: 0;
}

.newsTickerCon-1 ul {
   list-style: none;
   position: relative;
   padding: 0px;
   margin: 0px
}

.section-title-2 h2 {
   color: yellow !important;
   text-align: center;
   font-size: 15px;
   margin-top: -5px;
   margin-bottom: -10px;
}

hr {
   border-color: red;
}
span.event-scr{
   font-size: 13px;
}
/* width */
::-webkit-scrollbar {
 width: 5px !important;
}

/* Track */
::-webkit-scrollbar-track {
 box-shadow: inset 0 0 5px grey; 
 border-radius: 10px;
}

/* Handle */
::-webkit-scrollbar-thumb {
 background: red; 
 border-radius: 10px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
 background: #b30000; 
}
h1.page-title {
   color: #c9c9c9;
}

.view-meta {
   margin-top: -27px;
   text-align: right;
}

a.viewMore {
   background: #da2d29;
   font-weight: 100;
   font-size: 12px;
   color: yellow !important;
   padding: 0px 3px;
   border-radius: 2px;
}

h4.icon-box-title {
   color: white;
}

.icon-box-wrapper {
   color: white;
}

.modal-header.mod2 {
   background-image: none;
   padding: 0;
   position: relative;
   padding-left: 15px !important;
}
.modal-dialog.mod2.modal-xl {
   max-width: 80%;
}

.cus-width{
   /* margin-top: 2% !important; 
   margin-bottom: -9% !important; */
   max-width: 13.80% !important;
   margin-top: 2% !important;
   margin-bottom: -9%;
}

.cus-row-width{
   margin-left: 1px;
   margin-right: -66px;
}


/* Media Query For Mobile */

/* On screens that are 992px wide or less, go from four columns to two columns */
@media screen and (max-width: 992px) {  
    .clndr-t{
        list-style-type: disclosure-closed;margin-left:0% !important;
     }
     p.about-t{
    text-align: justify;
}
    .cus-row-width {
        margin-left: 1px !important;
        margin-right: 0px !important;
        margin-top: -5% !important;
    }

    .cus-width {
        max-width: 33% !important;
        margin-top: 8% !important;
       
    }

    .newsTickerCon {
        height: 175px !important;
    }

    .wrap {
        height: 88% !important;
    }
    .bottom-m{
        margin-top: 12% !important;
        margin-bottom: -20% !important;
    }
}

.clndr-t{
        list-style-type: disclosure-closed;margin-left:-56%;
     }

/* On screens that are 600px wide or less, make the columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
    .clndr-t{
        list-style-type: disclosure-closed;margin-left:0%;
     }
     p.about-t{
    text-align: justify;
}
    .cus-row-width {
        margin-left: 1px !important;
        margin-right: 0px !important;
    }

    .cus-width {
        max-width: 50% !important;
        margin-top: 10% !important;
       
    }

    .newsTickerCon {
        height: 175px !important;
    }

    .wrap {
        height: 88% !important;
    }
    .bottom-m{
        margin-top: 15% !important;
        margin-bottom: -30% !important;
    }
}

/* Modal CSS */
.modal {
    background-color: rgb(255 255 255 / 0%);
}
.modal-header.mod2 {
  background: #c6fbe3;
}
thead {
  background: aliceblue;
}
.deep-hover-bg{
  background:antiquewhite !important;
}

.modal-content {
  border-radius: 20px;
}
button.close {
  margin-right: 0px !important;
  margin-top: -5px !important;
}
.modal-title {
    margin-top: 8px;
    margin-bottom: 8px;
}

/* New Code */
.padding250250 {
   padding: 25px 0px;
}
.sectionDivPink {
   background-color: rgba(205, 239, 208, 0.54);
}
.column, .columns {
   padding-right: 10px;
   padding-left: 10px;
   float: left;
   margin: 0.6% 2%;
}

@media (min-width: 980px) {
   .solution-home {
       min-height: 180px !important;
       text-align: center;
       flex: 29%;
   }
}

.solution-home {
   background-color: #fff;
   position: relative;
   min-height: 15rem;
   padding: 1.66667rem;
   display: block;
   box-shadow: 2px 2px 4px rgba(0, 0, 0, .25);
   transition: all .2s ease;
}


@media (min-width: 576px) {
   .col-sm-3 {
       -ms-flex: 0 0 33.333333%;
       flex: 0 0 33.333333%;
       max-width: 33.333333%;
   }
}
.solution-home:before {
   width: 0;
   height: 0;
   /* border-top: 30px solid #0d5f57; */
   border-top: 30px solid #da2d29;
   border-right: 30px solid transparent;
   display: inline-block;
   content: '';
   position: absolute;
   top: 0;
   left: 0;
   transition: all .5s ease-in-out;
}
*, ::after, ::before {
   box-sizing: border-box;
}

@media (min-width: 980px) {
   .solution-home {
       min-height: 180px !important;
       text-align: center;
       flex: 29%;
   }
}

.solution-home h4 {
   color: #000000;
   text-transform: uppercase;
   font-weight: 700;
   font-size: 18px;
}

.solution-home ul.feature-list {
   list-style: none;
   padding-left: 0px;
   min-height: 100px;
   height: 100px;
   overflow-y: auto;
   text-align: left;
}

.feature-list li {
   border-bottom: 1px solid rgba(167, 162, 162, 0.23);
   display: block;
   padding: 5px 0 5px 20px;
   outline: none;
}

.feature-list li:before {
   content: "\f00c";
   font-family: FontAwesome;
   display: inline-block;
   margin-left: -1.3em;
   width: 1.8em;
}
*, ::after, ::before {
   box-sizing: border-box;
}

.feature-list a {
   /* color: #488e42 !important; */
   color: #da2d29 !important;
}

.solution-home a {
   color: #0a0a0a;
   text-decoration: none;
   cursor: pointer;
}

.sectionDivPink {
    background-color: #21252914;
}


.section-title p {
    font-size: 17px !important;
}

 </style>
 <!-- Start main-content -->
 <div class="main-content-area">
     <!-- Section: home -->
     <section id="home" class="">
         <div class="container-fluid p-0">
             <div class="row">
                 <div class="col">
                     <!-- START Home Slider REVOLUTION SLIDER 6.0.8 -->
                     <p class="rs-p-wp-fix"></p>
                     <rs-module-wrap id="rev_slider_2_1_wrapper" data-alias="home-slider" data-source="gallery">
                         <rs-module id="rev_slider_2_1" style="display:none;" data-version="6.0.8">
                             <rs-slides>
                               
                             @foreach($banners as $i => $item)
                                    <a href="{{ $item->img_url ?? '#' }}" target="_blank">
                                        <rs-slide data-key="rs-{{ 4 + $i }}" data-title="Slide">
                                            <img src="{{ asset('assets/newimg/images/bg/' . $item->banner) }}" title="bg1.jpg" class="rev-slidebg " data-no-retina>
                                        </rs-slide>
                                        </a>

                                    @endforeach
                               <!-- <a  href="https://cbpssubscriber.mygov.in/aff/fr9Ap8608OHWeScK" onclick="return confirm('You are being redirected to an external website. Please note that Vidyakosh Portal cannot be held responsible for external websites content &amp; privacy policies.');"  target="_blank">
                                 <rs-slide data-key="rs-3" data-title="Slide">
                                     <img src="{{ asset('assets/img/banner.jpg') }}" title="banner.jpg" class="rev-slidebg " data-no-retina>
                                 </rs-slide> </a> -->
                                 
                                 <rs-slide class="slider3" data-key="rs-3" data-title="gallery"
                                     data-thumb="{{ asset('assets/newimg/images/bg/bannner2-01.jpg') }}"
                                     data-anim="ei:d;eo:d;s:1000;r:0;t:fade;sl:0;">
                                     <img src="{{ asset('assets/newimg/images/bg/bannner2-01.jpg') }}" title="bg2.jpg"
                                         width="1920" height="500" class="rev-slidebg" data-no-retina>
                                     <rs-layer id="slider-2-slide-5-layer-6" data-type="text" data-rsp_ch="on"
                                         data-xy="x:c;y:m;yo:-59px,-33px,-33px,-16px;"
                                         data-text="w:normal;s:120,99,75,52;l:120,105,79,58;ls:-1px,0px,0px,0px;fw:900;a:center;"
                                         data-dim="w:880px,726px,551px,476px;" data-frame_0="y:-50,-41,-31,-19;"
                                         data-frame_1="st:1500;sp:1000;sR:1500;" data-frame_999="o:0;st:w;sR:6500;"
                                         ><img src="{{ asset('assets/newimg/images/bg/3dImg.png') }}"
                                             class="3dImgbanner"> </rs-layer>

                                 </rs-slide>
                                 <rs-slide data-key="rs-2" data-title="Slide"
                                     data-thumb="{{ asset('assets/newimg/images/bg/bg2.jpg') }}"
                                     data-anim="ei:d;eo:d;s:1000;r:0;t:fade;sl:0;">
                                     <img src="{{ asset('assets/newimg/images/bg/bg2.jpg') }}" title="bg2.jpg" class="rev-slidebg" data-no-retina>

                                 </rs-slide>

                                 <rs-slide data-key="rs-1" data-title="Slide"
                                data-thumb="{{ asset('assets/newimg/images/bg/bg1old.jpg') }}"
                                data-anim="ei:d;eo:d;s:1000;r:0;t:fade;sl:0;">
                                <img src="{{ asset('assets/newimg/images/bg/bg1old.jpg') }}" title="bg1old.jpg"
                                    class="rev-slidebg" data-no-retina>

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
      {{--
     <section class="bg-white-f5">
        <div class="section-content">
            <div class="row cus-row-width">
                <div class="col-sm-6 col-lg-2 cus-width">
                    <div class="wrap">
                        <div class="section-title-2" style="margin-bottom: -15px;">
                            <h2 style="text-align: center;">Ongoing Trainings/Events</h2>
                            <hr>
                        </div>
                        <div class="newsTickerCon">
                            <ul class="newsTicker">
                              @if (count($ongoingTraining) > 0)
                              
                              @foreach ($ongoingTraining as $ongoingtrining)
                              @php
                                   $start_date = \Carbon\Carbon::parse($ongoingtrining['start_date'])->format('d-m-Y');
                                   $end_date = \Carbon\Carbon::parse($ongoingtrining['end_date'])->format('d-m-Y');
                                   $tier = '';
                                   $batch = '';
                                   if ($ongoingtrining['tier'] > 0){
                                       $tier = ', Tier-'. $ongoingtrining['tier'];
                                   }
                                   if ($ongoingtrining['batch'] > 0){
                                       $batch = ', Batch-' . $ongoingtrining['batch'];
                                   }
                               @endphp
                                 <li>
                                     <strong>Training/Event :</strong> <span class="event-scr">{{ $ongoingtrining['title'] }}</span><br>
                                     <strong>Start/End Date :</strong> <span class="event-scr">{{ $start_date }} to {{ $end_date }}</span> <br>
                                     <strong>Venue :</strong> <span class="event-scr">{{ $ongoingtrining['address'] }}, {{ $ongoingtrining['state'] }}</span> <br>
                                     <hr>
                                 </li>
                             @endforeach
                              @else
                              <span> <h1 class="page-title" style="font-size:25px; text-align:center">No <br>Ongoing Trainings/Events</h1></span>
                              @endif
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2 cus-width">
                    <div class="bg-img-cover bg-no-repeat pt-4 pb-10 mb-30"
                        style="background-image: url({{ asset('assets/newimg/images/about/a3.png') }});">
                        <div
                            class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
                            <div class="icon-box-wrapper">
                                <div class="icon-wrapper">
                                    <a class="icon icon-type-image icon-default">
                                        <img src="{{ asset('assets/newimg/images/icon/Layer-4.png') }}"
                                            alt="Image"></a>
                                </div>
                                <div class="icon-text">
                                    <h4 class="icon-box-title">
                                        {{ isset($coursescount) ? $coursescount : 0 }}
                                    </h4>
                                    <div class="content">
                                        <p>E-LEARNING COURSES</p>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2 cus-width">
                    <div class="bg-img-cover bg-no-repeat pt-4 pb-10 mb-md-30"
                        style="background-image: url({{ asset('assets/newimg/images/about/a2.png') }});">
                        <div
                            class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
                            <div class="icon-box-wrapper">
                                <div class="icon-wrapper">
                                    <a class="icon icon-type-image icon-default">
                                        <img src="{{ asset('assets/newimg/images/icon/Layer-3.png') }}"
                                            alt="Image"></a>
                                </div>
                                <div class="icon-text">
                                    <h4 class="icon-box-title">{{ isset($webinars) ? $webinars : 0 }}
                                    </h4>
                                    <div class="content">
                                        <p>WEBINARS</p>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2 cus-width">
                    <div class="bg-img-cover bg-no-repeat pt-4 pb-10"
                        style="background-image: url({{ asset('assets/newimg/images/about/a4.png') }});">
                        <div
                            class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
                            <div class="icon-box-wrapper">
                                <div class="icon-wrapper">
                                    <a class="icon icon-type-image icon-default">
                                        <img src="{{ asset('assets/newimg/images/icon/Layer-2.png') }}"
                                            alt="Image"></a>
                                </div>
                                <div class="icon-text">
                                    <h4 class="icon-box-title">
                                        {{ isset($seminarcount) ? $seminarcount : 0 }}
                                    </h4>
                                    <div class="content">
                                        <p>SEMINARS</p>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2 cus-width">
                    <div class="bg-img-cover bg-no-repeat pt-4 pb-10"
                        style="background-image: url({{ asset('assets/newimg/images/about/a1.png') }});">
                        <div
                            class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
                            <div class="icon-box-wrapper">
                                <div class="icon-wrapper">
                                    <a class="icon icon-type-image icon-default">
                                        <img src="{{ asset('assets/newimg/images/icon/Layer-6.png') }}"
                                            alt="Image"></a>
                                </div>
                                <div class="icon-text">
                                    <h4 class="icon-box-title">
                                        {{ isset($crttrainingcount) ? $crttrainingcount : 0 }}</h4>
                                    <div class="content">
                                        <p>TRAININGS</p>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2 cus-width">
                    <div class="bg-img-cover bg-no-repeat pt-4 pb-10"
                        style="background-image: url({{ asset('assets/newimg/images/about/a2.png') }});">
                        <div
                            class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-center iconbox-centered-in-responsive icon-position-icon-top">
                            <div class="icon-box-wrapper">
                                <div class="icon-wrapper">
                                    <a class="icon icon-type-image icon-default">
                                        <img src="{{ asset('assets/newimg/images/icon/Layer-5.png') }}"
                                            alt="Image"></a>
                                </div>
                                <div class="icon-text">
                                    <h4 class="icon-box-title">
                                        {{ isset($executivebrifing) ? $executivebrifing : 0 }}</h4>
                                    <div class="content">
                                        <p>EXECUTIVE BRIEFINGS</p>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2 cus-width bottom-m">
                    <a href="" data-toggle="modal" data-target="#traningView"> 
                   <div class="wrap-1">
                        <div class="section-title-2" style="margin-bottom: -15px;">
                            <h2 style="text-align: center;">Upcoming Trainings/Events</h2>
                            <hr>
                        </div>
                        <div class="newsTickerCon-1">
                            <ul class="newsTicker-1">
                            

                            @if (count($upcomingTraining) > 0)
                              @foreach ($upcomingTraining as $upcomingtrining)
                              @php
                                   $start_date = \Carbon\Carbon::parse($upcomingtrining['start_date'])->format('d-m-Y');
                                   $end_date = \Carbon\Carbon::parse($upcomingtrining['end_date'])->format('d-m-Y');

                                   $tier = '';
                                   $batch = '';
                                   if ($upcomingtrining['tier'] > 0){
                                       $tier = ', Tier-'. $upcomingtrining['tier'];
                                   }
                                   if ($upcomingtrining['batch'] > 0){
                                       $batch = ', Batch-' . $upcomingtrining['batch'];
                                   }
                               @endphp
                                 <li>
                                     <strong>Training/Event :</strong> <span class="event-scr">{{ $upcomingtrining['title'] }}</span><br>
                                     <strong>Start/End Date :</strong> <span class="event-scr">{{ $start_date }} to {{ $end_date }} </span><br>
                                     <strong>Venue :</strong> <span class="event-scr">{{ $upcomingtrining['address'] }}, {{ $upcomingtrining['state'] }}</span> <br>
                                     <hr>
                                 </li>
                             @endforeach
                              @else
                              <span> <h1 class="page-title" style="font-size:25px; text-align:center">No <br>Upcoming Trainings/Events</h1></span>
                              @endif
                              
                            </ul>
                           </div>
                       </div>
                       </a>
                       
                       <div class="view-meta">
                            <a href=""class="viewMore">View More</a>
                        </div>

                </div>
            </div>
        </div>

    </section> --}}
     <!-- End Divider -->


     <!-- Section: Offering -->
     <section class="Homeabout">
         <div class="about-shape">
             <img src="{{ asset('assets/newimg/images/shape.png') }}" alt="">
         </div>
         <div class="container" style="padding-top: 30px;padding-bottom: 30px;">
             <div class="section-content">
                 <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                         <div class="section-title">
                             <h2>About VidyaKosh</h2>
                             <!-- <h2>Exclusive Features</h2> -->
                             <p class="about-t">VidyaKosh is a Learning Management System of NIC providing a platform for learning
                                 various concepts on Emerging Technologies namely, Artificial Intelligence and Deep
                                 Learning, ELK Stack for Data Analytics, Internet of Things etc. Geographic Information
                                 System(GIS), Development of Mobile Apps on Android and iOS Platforms, Network
                                 Technologies and its components, Enterpise Archtecture, Cyber Security, Cloud and Data
                                 Centre, API Mangement, Agile Development & DevOPs, Software Quality etc.</p>
                         </div>
                         <div class="row">
                            {{-- <div id="ExclusiveFeature" class="owl-carousel owl-theme tm-owl-carousel-3col"
                                 data-nav="true" data-autoplay="true" data-loop="true" data-duration="6000"
                                 data-smartspeed="2000" data-margin="30" data-stagepadding="0">
                                 <div class="tm-carousel-item InductionIcon">
                                     <div
                                         class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
                                         <div class="icon-box-wrapper">
                                             <div class="icon-wrapper"> <a
                                                     class="icon icon-type-image icon-default mb-sm-20"
                                                     style="text-align: center;"> <img
                                                         src="{{ asset('assets/newimg/images/icon/i1.png') }}"
                                                         alt="Image"> </a></div>
                                             <div class="icon-text">
                                                 <h4 class="icon-box-title mb-20"> Capacity Building</h4>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tm-carousel-item InductionIcon">
                                     <div
                                         class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
                                         <div class="icon-box-wrapper">
                                             <div class="icon-wrapper"> <a
                                                     class="icon icon-type-image icon-default mb-sm-20"
                                                     style="text-align: center;"> <img
                                                         src="{{ asset('assets/newimg/images/icon/i2.png') }}"
                                                         alt="Image"> </a></div>
                                             <div class="icon-text">
                                                 <h4 class="icon-box-title mb-20"> Individual Grooming</h4>


                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tm-carousel-item InductionIcon">
                                     <div
                                         class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
                                         <div class="icon-box-wrapper">
                                             <div class="icon-wrapper"> <a
                                                     class="icon icon-type-image icon-default mb-sm-20"
                                                     style="text-align: center;"> <img
                                                         src="{{ asset('assets/newimg/images/icon/i3.png') }}"
                                                         alt="Image"> </a></div>
                                             <div class="icon-text">
                                                 <h4 class="icon-box-title mb-20"> Multi Platform Accesibility</h4>


                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tm-carousel-item InductionIcon">
                                     <div
                                         class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
                                         <div class="icon-box-wrapper">
                                             <div class="icon-wrapper"> <a
                                                     class="icon icon-type-image icon-default  mb-sm-20"
                                                     style="text-align: center;"> <img
                                                         src="{{ asset('assets/newimg/images/icon/i4.png') }}"
                                                         alt="Image"> </a></div>
                                             <div class="icon-text">
                                                 <h4 class="icon-box-title mb-20">Self Assesment</h4>

                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="tm-carousel-item InductionIcon">
                                     <div
                                         class="tm-sc tm-sc-icon-box icon-box icon-top tm-iconbox-icontype-image text-left iconbox-centered-in-responsive icon-position-icon-top mb-30 mb-lg-0 mb-md-50">
                                         <div class="icon-box-wrapper">
                                             <div class="icon-wrapper"> <a
                                                     class="icon icon-type-image icon-default mb-sm-20"
                                                     style="text-align: center;"> <img
                                                         src="{{ asset('assets/newimg/images/icon/i5.png') }}"
                                                         alt="Image"> </a></div>
                                             <div class="icon-text">
                                                 <h4 class="icon-box-title mb-20">PAN India Access</h4>


                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>







                             {{-- <!-- <div class="col-lg-4 InductionIcon">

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
                                 <img src="{{ asset('assets/newimg/images/startup-photos.jpg') }}" alt="about">
                                 <div class="about-shape-tow">
                                     <img src="{{ asset('assets/newimg/images/shape-2.png') }}" alt="shape">
                                 </div>
                                 <div class="about-shape-three">
                                     <img src="{{ asset('assets/newimg/images/shape-3.png') }}" alt="shape">
                                 </div>
                             </div>
                         </div>
                     </div> --}}
                 </div>
             </div>
         </div>
     </section>
     <!-- End Divider -->

     
    <section class="bodySection  sectionDivPink trainingbg padding250250">
       <div class="container-fluid" style="width:75%">
           <div class="row form-group">
               <div class="col-sm-3 whitebg solution-home columns">
                   <h4>UPCOMING TRAININGS/EVENTS</h4>
                       <li class="clndr-t"> <a href="{{url('training-calendar')}}" target="_blank">Training Calendar</a> </li>
                       <hr style="margin-top: 2px; margin-bottom: 2px;">
                   <ul class="feature-list">
                       
                       <ul class="newsTicker-1">
                           @if (count($upcomingTraining) > 0)
                             @foreach ($upcomingTraining as $upcomingtrining)
                             @php
                                  $start_date = \Carbon\Carbon::parse($upcomingtrining['start_date'])->format('d-m-Y');
                                  $end_date = \Carbon\Carbon::parse($upcomingtrining['end_date'])->format('d-m-Y');

                                  $tier = '';
                                  $batch = '';
                                  if ($upcomingtrining['tier'] > 0){
                                      $tier = ', Tier-'. $upcomingtrining['tier'];
                                  }
                                  if ($upcomingtrining['batch'] > 0){
                                      $batch = ', Batch-' . $upcomingtrining['batch'];
                                  }
                              @endphp
                                <li>
                                    <strong>Training/Event :</strong> <span class="event-scr">{{ $upcomingtrining['title'] }}</span><br>
                                    <strong>Start/End Date :</strong> <span class="event-scr">{{ $start_date }} to {{ $end_date }} </span><br>
                                    <strong>Venue :</strong> <span class="event-scr">{{ $upcomingtrining['address'] }}</span> <br>
                                    <hr>
                                </li>
                            @endforeach
                             @else
                             <span> <h1 class="page-title" style="font-size:25px; text-align:center">No <br>Upcoming Trainings/Events</h1></span>
                             @endif
                             
                           </ul>
                   </ul>
                   @if (count($upcomingTraining) > 0)
                        <span data-toggle="modal" data-target="#moreTrainingsModal" style="float: right;color:#da2d29;cursor: pointer;">More</span>
                    @endif
               </div>
               <div class="col-sm-3 whitebg solution-home columns">
                   <h4><span class="text-lowercase">i</span>GOT Karmayogi</h4>
                   <ul class="feature-list">
                        <li><a class="citizenLinks" href="#">Onboarded - <span style="color:#1b27bd"> 5495 </span></a></li>
                        <li><a class="citizenLinks" href="#">Enrolled in at least 1 course - <span style="color:#1b27bd"> 3419 </span></a></li>
                        <li><a class="citizenLinks" href="#">Completed at least 1 course - <span style="color:#1b27bd"> 2949 </span></a></li>
                        <li><a class="citizenLinks" href="#">Active% - <span style="color:#1b27bd"> *62% </span></a></li>
                        <li><a class="citizenLinks" href="#">Total Completions - <span style="color:#1b27bd"> 21196 </span></a></li>
                        <li><a class="citizenLinks" href="#">Total Enrolments - <span style="color:#1b27bd"> 28638 </span></a></li>
                        <li><a class="citizenLinks" href="#">Completed 4 Hours of Learning  - <span style="color:#1b27bd"> 2122 </span></a></li>
                   </ul>
               </div>
               <div class="col-sm-3 whitebg solution-home columns">
                   <h4>ORGANIZATION LINKS</h4>
                   <ul class="feature-list">
                       <li> <a href="https://dii.nic.in/" target="_blank">DII</a> </li>
                       <li><a href="https://www.nic.in/" target="_blank"> NIC </a></li>
                       <li><a href="https://www.igotkarmayogi.gov.in/" target="_blank"> iGOT </a></li>
                       <li><a href="https://negd.gov.in/training-schedule/" target="_blank"> NeGD </a></li>
                   </ul>
               </div>
               <div class="col-sm-3 whitebg solution-home columns">
                   <h4>Ongoing Trainings/Events</h4>
                   <ul class="feature-list">
                       <ul class="newsTicker">
                            @if (count($ongoingTraining) > 0)
                            @foreach ($ongoingTraining as $ongoingtrining)
                            @php
                                $start_date = \Carbon\Carbon::parse($ongoingtrining['start_date'])->format('d-m-Y');
                                $end_date = \Carbon\Carbon::parse($ongoingtrining['end_date'])->format('d-m-Y');
                                $tier = '';
                                $batch = '';
                                if ($ongoingtrining['tier'] > 0){
                                    $tier = ', Tier-'. $ongoingtrining['tier'];
                                }
                                if ($ongoingtrining['batch'] > 0){
                                    $batch = ', Batch-' . $ongoingtrining['batch'];
                                }
                            @endphp
                            <li>
                                <strong>Training/Event :</strong> <span class="event-scr">{{ $ongoingtrining['title'] }}</span><br>
                                <strong>Start/End Date :</strong> <span class="event-scr">{{ $start_date }} to {{ $end_date }}</span> <br>
                                <strong>Venue :</strong> <span class="event-scr">{{ $ongoingtrining['address'] }}</span> <br>
                                <hr>
                            </li>
                        @endforeach
                            @else
                            <span> <h1 class="page-title" style="font-size:25px; text-align:center">No <br>Ongoing Trainings/Events</h1></span>
                            @endif
                        </ul>
                   </ul>
                   @if (count($ongoingTraining) > 0)
                        <span data-toggle="modal" data-target="#ongoingTrainingsModal" style="float: right;color:#da2d29;cursor: pointer;">More</span>
                    @endif
               </div>
               <div class="col-sm-3 whitebg solution-home columns">
                   <h4>Dashboard</h4>
                   <ul class="feature-list">
                       <li> <a href="{{url('new-dashboard')}}" target="_blank"> Dashboard</a> </li>
                   </ul>
               </div>
               <div class="col-sm-3 whitebg solution-home columns">
                   <h4>MANAGEMENT ACTIVITY</h4>
                   <ul class="feature-list" style="min-height: 30px; height: 31px; overflow-y: hidden;">
                       <li> <a href="{{route('parichay-login')}}" target="_blank">Training Management</a> </li>
                   </ul>
               </div>
           </div>
       </div>
   </section>



     <!-- Section: Popular Courses -->
     <section class="bg-silver-light pt-3">
         <div class="container" style="padding-top: 15px;">
             <div class="section-title">
                 <div class="row justify-content-md-center">
                     <div class="col-md-8">
                         <div class="text-center">
                             <div class="tm-sc  section-title section-title-style1 text-center">
                                 <div class="title-wrapper">

                                     <h2 class="title" style="margin: 0;"><span class=""
                                             style="font-size: 30px;">Trending E-learning Courses</span></h2>
                                     <div class="title-seperator-line"></div>
                                     <div class="paragraph" style="margin-bottom:15px">
                                         <!--<img class="" src="{{ asset('assets/newimg/images/icon/dot-icon.png') }}" alt="" width="21" height="15"/>-->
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
                         <div
                             class="tm-sc tm-sc-lp-list-courses tm-sc-lp-list-courses-carousel owl-dots-light-skin owl-dots-center">
                             <div id="learnpress-holder-296838" class="owl-carousel owl-theme tm-owl-carousel-5col"
                                 data-nav="true" data-autoplay="true" data-loop="true" data-duration="6000"
                                 data-smartspeed="2000" data-margin="30" data-stagepadding="0">
                                 @foreach ($trendingcourse as $trendingcourses)
                                     <div class="tm-carousel-item mathematics">

                                         <div class="course-item ">
                                             @if (isset($level))
                                                 @foreach ($level as $leveldata)
                                                     @if ($trendingcourses->difficulty_id == $leveldata->id)
                                                         <div class="course-tooltip1">
                                                             <span
                                                                 class="tooltip-label1 float-right">{{ $leveldata->name }}</span>
                                                         </div>
                                                     @endif
                                                 @endforeach
                                             @endif

                                             <div class="course-thumb"> <a
                                                     href="{{ route('courses.show', [$trendingcourses->slug]) }}">
                                                     @if ($trendingcourses->course_image != '')
                                                         <img width="360" height="240"
                                                             src="{{ asset('storage/uploads/' . $trendingcourses->course_image) }}"
                                                             class="img-fullwidth" alt="" />
                                                     @else
                                                         <img width="360" height="240"
                                                             src="{{ asset('email/Sample-Course.png') }}"
                                                             class="img-fullwidth" alt="" />
                                                     @endif
                                                 </a>

                                             </div>

                                             <div class="course-details">

                                                 <h4 class="course-title">
                                                     <a href="{{ route('courses.show', [$trendingcourses->slug]) }}">
                                                         @if (strlen(strip_tags($trendingcourses->title)) > 25)
                                                             {{ substr(strip_tags(ucwords($trendingcourses->title)), 0, 22) }}...@else{{ strip_tags(ucwords($trendingcourses->title)) }}
                                                         @endif
                                                     </a>
                                                 </h4>
                                                 <div class="course-description"> <span class="cat-link">
                                                         <a href="{{ route('courses.show', [$trendingcourses->slug]) }}">
															@if (isset($trendingcourses->description))
																{{strlen( strip_tags($trendingcourses->description)) > 25 ? strip_tags($trendingcourses->description) : substr(strip_tags($trendingcourses->description), 0, 65) }}
															@endif
                                                         </a>
														</span> 
														
												</div>

                                                 <div
                                                     class="course-footer d-flex justify-content-between align-items-center">
                                                     <!--	<div class="course-meta">
             <span class="player"><i class="fa fa-clock-o"></i> 3 hours 20 min</span>
             </div> -->
                                                     <div class="course-meta">
                                                         <div class="starbase">
                                                             @for ($i = 1; $i <= 5; $i++)
                                                                 <span class="star"> <i class="fa fa-star-o"></i>
                                                                 </span>
                                                             @endfor
                                                         </div>

                                                         <div class="overlaystar">

                                                             @for ($i = 1; $i <= $trendingcourses->ratingCourse->average('rating'); $i++)
                                                                 <span class="star"> <i class="fa fa-star"></i>
                                                                 </span>
                                                             @endfor
                                                         </div>
                                                     </div>

                                                     <div class="course-meta">
                                                         <span class="player"><i class="fa fa-play-circle"></i>
                                                             {{ $trendingcourses->lessons_count }} Lessons</span>
                                                     </div>

                                                 </div>

                                                 <div
                                                     class="course-footer d-flex justify-content-between align-items-center">
                                                     <div class="course-meta">
                                                         <span class="course__price"><span
                                                                 class="StudentsNo">{{ $trendingcourses->students2_count }}</span>
                                                             <span class="course__before-price">Enrolled</span></span>
                                                     </div>
                                                     <div class="course-meta">
                                                         <a href="{{ route('courses.show', [$trendingcourses->slug]) }}"
                                                             class="ReadMore">Read More</a>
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

                         <div id="learnpress-holder-296838" class="owl-carousel owl-theme tm-owl-carousel-6col"
                             data-nav="true" data-autoplay="true" data-loop="true" data-duration="6000"
                             data-smartspeed="2000" data-margin="30" data-stagepadding="0">
                             <div class="tm-carousel-item">
                                 <a href="https://www.g20.in/en/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/g20-logo2.png') }}"
                                         style="margin-top:10px;" alt="" /></a>
                             </div>
                             <div class="tm-carousel-item">
                                 <a href="https://evisitors.nic.in/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/01.png') }}"
                                         alt="" /></a>
                             </div>
                             <div class="tm-carousel-item">
                                 <a href="https://egazette.nic.in/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/02.png') }}"
                                         alt="" /></a>
                             </div>
                             <div class="tm-carousel-item">
                                 <a href="https://www.india.gov.in/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/03.png') }}"
                                         alt="" /></a>
                             </div>
                             <div class="tm-carousel-item">
                                 <a href="https://www.mygov.in/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/04.png') }}"
                                         alt="" /></a>
                             </div>
                             <div class="tm-carousel-item">
                                 <a href="https://pmnrf.gov.in/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/05.png') }}"
                                         alt="" /></a>
                             </div>
                             <div class="tm-carousel-item">
                                 <a href="https://www.digitalindia.gov.in/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/06.png') }}"
                                         alt="" /></a>
                             </div>
                             <div class="tm-carousel-item">
                                 <a href="https://www.makeinindia.com/" target="_blank"><img
                                         src="{{ asset('assets/newimg/images/partners/07.png') }}"
                                         alt="" /></a>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>
     <!--------login and how it work modal start---->


     <div class="modal fade" id="howItWorkModal" tabindex="-1" role="dialog" aria-hidden="true"
         style="margin-top:2px!important;">
         <div class="modal-dialog">
             <div class="modal-content">

                 <!-- Modal Header -->
                 <div class="modal-header backgroud-style">
                     <button type="button" class="close hide-modal" data-dismiss="modal">&times;</button>
                     <div class="gradient-bg"></div>
                     <div class="popup-logo">
                         <img src="{{ asset('assets/images/nic1.png') }}" alt="">
                     </div>
                     <div class="popup-text text-center">
                         @if (isset($logo))
                             <p><img src="{{ asset('assets/images/' . $logo) }}"></p>
                         @else
                             <p><img src="{{ asset('assets/images/nic.png') }}"></p>
                         @endif
                     </div>


                 </div>

             </div>
         </div>
     </div>
     <!--------login and how it work modal end---->
 </div>

 <div class="modal fade" id="moreTrainingsModal" tabindex="-1" role="dialog" aria-labelledby="moreTrainingsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                <div class="modal-header" style="background-image: none;background-color:#da2d29">
                    <h5 class="modal-title" id="moreTrainingsModalLabel" style="color:white;    margin-left: 15px;">ALL UPCOMING TRAININGS/EVENTS</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:white;">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body"  style="height: 560px;overflow-y: auto;">
                    @foreach ($upcomingTraining as $upcomingtrining)
                        @php
                            $start_date = \Carbon\Carbon::parse($upcomingtrining['start_date'])->format('d-m-Y');
                            $end_date = \Carbon\Carbon::parse($upcomingtrining['end_date'])->format('d-m-Y');
                            $tier = $upcomingtrining['tier'] > 0 ? ', Tier-' . $upcomingtrining['tier'] : '';
                            $batch = $upcomingtrining['batch'] > 0 ? ', Batch-' . $upcomingtrining['batch'] : '';
                        @endphp
                        <div class="training-item mb-3">
                            <strong>Training/Event :</strong> <span class="event-scr">{{ $upcomingtrining['title'] }}</span><br>
                            <strong>Start/End Date :</strong> <span class="event-scr">{{ $start_date }} to {{ $end_date }}</span><br>
                            <strong>Venue :</strong> <span class="event-scr">{{ $upcomingtrining['address'] }}</span><br>
                            <hr>
                        </div>
                    @endforeach
                </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="ongoingTrainingsModal" tabindex="-1" role="dialog" aria-labelledby="ongoingTrainingsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                <div class="modal-header" style="background-image: none;background-color:#da2d29">
                    <h5 class="modal-title" id="ongoingTrainingsModalLabel" style="color:white;    margin-left: 15px;">Ongoing Trainings/Events</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:white;">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body"  style="height: 560px;overflow-y: auto;">
                    @foreach ($ongoingTraining as $ongoingtrining)
                        @php
                            $start_date = \Carbon\Carbon::parse($ongoingtrining['start_date'])->format('d-m-Y');
                            $end_date = \Carbon\Carbon::parse($ongoingtrining['end_date'])->format('d-m-Y');
                            $tier = $ongoingtrining['tier'] > 0 ? ', Tier-' . $ongoingtrining['tier'] : '';
                            $batch = $ongoingtrining['batch'] > 0 ? ', Batch-' . $ongoingtrining['batch'] : '';
                        @endphp
                        <div class="training-item mb-3">
                            <strong>Training/Event :</strong> <span class="event-scr">{{ $ongoingtrining['title'] }}</span><br>
                            <strong>Start/End Date :</strong> <span class="event-scr">{{ $start_date }} to {{ $end_date }}</span><br>
                            <strong>Venue :</strong> <span class="event-scr">{{ $ongoingtrining['address'] }}</span><br>
                            <hr>
                        </div>
                    @endforeach
                </div>
                </div>
            </div>
        </div>
        
 <!-- end main-content -->
 <div class="modal fade" id="traningView" tabindex="-1" role="dialog" aria-labelledby="traningViewLabel" aria-hidden="true">
 <div class="modal-dialog mod2 modal-xl" role="document">
   <div class="modal-content">
     <div class="modal-header mod2">
       <h5 class="modal-title" id="traningViewLabel">Upcoming Trainings/Events</h5>
       <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true">&times;</span>
       </button>
     </div>
     <div class="modal-body" style="overflow-y: auto; max-height: calc(100vh - 120px);">
     <table class="table table-bordered table-sm">
   <thead>
     <tr>
       <th>Sr.No</th>
       <th>Trainings/Events</th>
       <th>Start/End Date</th>
       <th>Venue</th>
     </tr>
   </thead>
   <tbody>
   @if (count($upcomingTraining) > 0)
   @php $sr=1; @endphp
       @foreach ($upcomingTraining as $upcomingtrining)
       @php
           $start_date = \Carbon\Carbon::parse($upcomingtrining['start_date'])->format('d-m-Y');
           $end_date = \Carbon\Carbon::parse($upcomingtrining['end_date'])->format('d-m-Y');

           $tier = '';
           $batch = '';
           if ($upcomingtrining['tier'] > 0){
               $tier = ', Tier-'. $upcomingtrining['tier'];
           }
           if ($upcomingtrining['batch'] > 0){
               $batch = ', Batch-' . $upcomingtrining['batch'];
           }
       @endphp
       <tr>
           <td style="text-align: center;">{{$sr}}</td>
           <td>{{ $upcomingtrining['title'] }}</td>
           <td style="text-align: center;">{{ $start_date }} to {{ $end_date }}</td>
           <td>{{ $upcomingtrining['address'] }}, {{ $upcomingtrining['state'] }}</td>
       </tr>
       @php $sr++; @endphp
       @endforeach
       @else
       <span> <h1 class="page-title" style="font-size:30px; text-align:center">No <br>Upcoming Trainings/Events</h1></span>
       @endif

     
   </tbody>
 </table>
     </div>
   </div>
 </div>
</div>


 @include('cookie-consent::index')
 @include('frontend.layouts.partials.footer')
 <script>
var x = 0,
   container = $('.container-mq'),
   items = container.find('li'),
   containerHeight = 0,
   numberVisible = 2,
   intervalSec = 3000;

if (!container.find('li:first').hasClass("first")) {
   container.find('li:first').addClass("first");
}

items.each(function() {
   if (x < numberVisible) {
       containerHeight = containerHeight + $(this).outerHeight();
       x++;
   }
});

container.css({
   height: containerHeight,
   overflow: "hidden"
});

function vertCycle() {
   var firstItem = container.find('li.first').html();

   container.append('<li>' + firstItem + '</li>');
   firstItem = '';
   container.find('li.first').animate({
       marginTop: "-50px"
   }, 600, function() {
       $(this).remove();
       container.find('li:first').addClass("first");
   });
}

if (intervalSec < 700) {
   intervalSec = 700;
}

var init = setInterval("vertCycle()", intervalSec);

container.hover(function() {
       clearInterval(init);
   },
   function() {
       init = setInterval("vertCycle()", intervalSec);
   });

// 
var mq = 0,
   containerMq = $('.container-mq-1'),
   items = containerMq.find('li'),
   containerHeightMq = 0,
   numberVisibleMq = 2,
   intervalSecMq = 2500;

if (!containerMq.find('li:first').hasClass("first")) {
   containerMq.find('li:first').addClass("first");
}

items.each(function() {
   if (mq < numberVisibleMq) {
       containerHeightMq = containerHeightMq + $(this).outerHeight();
       mq++;
   }
});

containerMq.css({
   height: containerHeightMq,
   overflow: "hidden"
});

function vertCycleMq() {
   var firstItem = containerMq.find('li.first').html();

   containerMq.append('<li>' + firstItem + '</li>');
   firstItem = '';
   containerMq.find('li.first').animate({
       marginTop: "-50px"
   }, 600, function() {
       $(this).remove();
       containerMq.find('li:first').addClass("first");
   });
}

if (intervalSecMq < 700) {
   intervalSecMq = 700;
}

var init = setInterval("vertCycleMq()", intervalSecMq);

container.hover(function() {
       clearInterval(init);
   },
   function() {
       init = setInterval("vertCycleMq()", intervalSecMq);
   });








$(document).ready(function(e) {
   var newsNum = $(".newsTicker li").length;

   var totalNews_H = 0;
   for (var i = 0; i < newsNum; i++) {
       var news_H = $(".newsTicker li").eq(i).outerHeight(true);
       totalNews_H = totalNews_H + news_H;
   }

   $(".newsTicker").css('height', totalNews_H + 'px');

   var speed = 1,
       animAmount, animInterval;

   animateNews();

   function animateNews() {
       $(".newsTicker li").eq(0).animate({
           'marginTop': '-=' + speed + 'px'
       }, 1, function() {
           animAmount = speed;
           var animNews_H = $(".newsTicker li").eq(0).outerHeight(true);

           if (animAmount >= animNews_H) {
               $(this).parent().append($(this));
               $(this).removeAttr('style');
           }

           animInterval = setTimeout(function() {
               animateNews();
           }, 50);
       });
   }

   $(".newsTicker").hover(function() {
       clearTimeout(animInterval);
       $(".newsTicker li").eq(0).stop();
   }, function() {
       animateNews();
   });




   var newsNumSc = $(".newsTicker-1 li").length;

   var totalNews_HSc = 0;
   for (var i = 0; i < newsNumSc; i++) {
       var news_H = $(".newsTicker-1 li").eq(i).outerHeight(true);
       totalNews_HSc = totalNews_HSc + news_H;
   }

   $(".newsTicker-1").css('height', totalNews_HSc + 'px');

   var speedSc = 1,
       animAmountSc, animIntervalSc;

   animateNewsSc();

   function animateNewsSc() {
       $(".newsTicker-1 li").eq(0).animate({
           'marginTop': '-=' + speedSc + 'px'
       }, 1, function() {
           animAmountSc = speedSc;
           var animNews_HSc = $(".newsTicker-1 li").eq(0).outerHeight(true);

           if (animAmountSc >= animNews_HSc) {
               $(this).parent().append($(this));
               $(this).removeAttr('style');
           }

           animIntervalSc = setTimeout(function() {
               animateNewsSc();
           }, 50);
       });
   }

   $(".newsTicker-1").hover(function() {
       clearTimeout(animIntervalSc);
       $(".newsTicker-1 li").eq(0).stop();
   }, function() {
       animateNewsSc();
   });
});
</script>