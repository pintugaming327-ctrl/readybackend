

//slider js
//$(document).ready(function() {
//$('.bxslider').bxSlider({
//auto: true,
//autoControls: true
//});
//});

//carousel slider js
$(document).ready(function() {
	$("#slider-1").owlCarousel({
	  items : 6,
	   itemsDesktopSmall : [1400, 5],
        itemsTablet : [1100, 4],
        itemsTabletSmall : [640, 2],
        itemsMobile : [480, 1],
        	  navigation : true,
        	  pagination : false,
        	  autoPlay : false,
            loop:true,
            rewind: false                   
      });
  function callBack(){
          if($('#slider-1 .owl-item').last().hasClass('active')){
                $('.owl-next').hide();
                $('.owl-prev').show();
                console.log('true');
             }else if($('#slider-1 .owl-item').first().hasClass('active')){
                $('.owl-prev').hide();
                $('.owl-next').show();
                console.log('false');
             }
        }

      $("#slider-new").owlCarousel({
        items : 5,
         itemsDesktopSmall : [1024, 2],
          itemsTablet : [768, 2],
          itemsTabletSmall : [640, 2],
          itemsMobile : [480, 1],
        lazyLoad : true,
        navigation : false,
        pagination : true,
        autoPlay : true
        });
	  
	  $("#slider-2,#slider-3,#slider-4,#slider-5,slider-6").owlCarousel({
	  items :5,
	   itemsDesktopSmall : [1024, 3],
        itemsTablet : [768, 2],
        itemsTabletSmall : false,
        itemsMobile : [480, 1],
	  lazyLoad : true,
	  navigation : true,
	  pagination : false,
	  autoPlay : true
	  });
	  
	  $("#bottomIconSlider").owlCarousel({
	  items :4,
	   itemsDesktopSmall : [1024, 5],
        itemsTablet : [768, 4],
        itemsTabletSmall : false,
        itemsMobile : [480, 2],
	  lazyLoad : true,
	  navigation : false,
	  pagination : false,
	  autoPlay : true
	  });


    $("#headerTextSlider").owlCarousel({
    items :1,
    lazyLoad : true,
    navigation : false,
    pagination : false,
    autoPlay : true
      });
	
	$("#ListSliderCourse").owlCarousel({
    items :9,
    lazyLoad : true,
    navigation : true,
    pagination : false,
    autoPlay : true
    });


 $("#bannerTextSlider").owlCarousel({
    items :7,
     itemsDesktopSmall : [1024, 9],
        itemsTablet : [768, 4],
        itemsTabletSmall : false,
        itemsMobile : [480, 2],
    lazyLoad : true,
    navigation : false,
    pagination : false,
    autoPlay : true
    });
	  
});



	
	 $(document).ready(function() {

$(".hoUp").click(function(){
  $("#" + $(this).attr('data-element')).addClass("hoUphover");
  //$(".pull-up").addClass("active");
});

$(".new_hover").mouseleave(function(){
  $(".new_hover").removeClass("hoUphover");
  //$(".pull-up").addClass("active");
});

})	

//$(".box_grid").on("mouseenter", function() {
//      $(".hover_effect").show();
//}).on("mouseleave", function() {
//      $(".hover_effect").hide();
//});


	

//tab js

  $(document).ready(function() {
	
	  $('#sectionTab-01').easyResponsiveTabs({
		  type: 'default',
		  width: 'auto',
		  fit: true,
		  tabidentify: 'hor_1',
		  activate: function(event) {
			  var $tab = $(this);
			  var $info = $('#nested-tabInfo');
			  var $name = $('span', $info);
			  $name.text($tab.text());
			  $info.show();
		  }
	  });

	
	  $('#sectionTab-02').easyResponsiveTabs({
		  type: 'vertical',
		  width: 'auto',
		  fit: true,
		  tabidentify: 'ver_1',
		  activetab_bg: '#fff',
		  inactive_bg: '#F5F5F5',
		  active_border_color: '#c1c1c1',
		  active_content_border_color: '#5AB1D0'
	  });
	  
	  
	  
	  
	  $("#exclusiveFeatures").owlCarousel({
	  items : 3,
	   itemsDesktopSmall : [1024, 2],
        itemsTablet : [768, 2],
        itemsTabletSmall : [640, 2],
        itemsMobile : [480, 1],
	  lazyLoad : true,
	  navigation : true,
	  pagination : false,
	  autoPlay : true
      });
	  
	    $("#relatedCoursesSd").owlCarousel({
	  items : 2,
	   itemsDesktopSmall : [1024, 2],
        itemsTablet : [768, 2],
        itemsTabletSmall : [640, 2],
        itemsMobile : [480, 1],
	  lazyLoad : true,
	  navigation : true,
	  pagination : false,
	  autoPlay : true
      });
	  
	   $("#footerSlider").owlCarousel({
	  items : 6,
	   itemsDesktopSmall : [1024, 2],
        itemsTablet : [768, 2],
        itemsTabletSmall : [640, 2],
        itemsMobile : [480, 1],
	  lazyLoad : true,
	  navigation : true,
	  pagination : false,
	  autoPlay : true
      });
	  
	    $("#course-area2").owlCarousel({
	  items : 1,
	   itemsDesktopSmall : [1024, 1],
        itemsTablet : [768, 1],
        itemsTabletSmall : [640, 1],
        itemsMobile : [480, 1],
	  lazyLoad : true,
	  navigation : true,
	  pagination : false,
	  autoPlay : true
      });


      $("#trendingCoursesSlider").owlCarousel({
    items : 3,
     itemsDesktopSmall : [1024, 2],
        itemsTablet : [768, 1],
        itemsTabletSmall : [640, 1],
        itemsMobile : [480, 1],
    lazyLoad : true,
    navigation : true,
    pagination : false,
    autoPlay : true
      });


	 
  });
  



//sub menu js
//$(document).ready(function(){
//$('[data-submenu]').submenupicker();
// });

//css change js
$(document).ready(function(){

var gCookie=readCookie('blackcss');
if(gCookie == "blackcss"){
   $('link[href="dist/css/white-bg.css"]').attr('href','dist/css/black-bg.css');
}
  
$('#blackBtn').click(function (){
  
 $('link[href="dist/css/white-bg.css"]').attr('href','dist/css/black-bg.css');
 createCookie('blackcss','blackcss',1);
});
$('#whiteBtn').click(function (){
 $('link[href="dist/css/black-bg.css"]').attr('href','dist/css/white-bg.css');
 createCookie('blackcss','blackcss',-1);
});

//color change js
function createCookie(name,value,days) {
  if (days) {
	  var date = new Date();
	  date.setTime(date.getTime()+(days*1*30*60*1000));
	  var expires = "; expires="+date.toGMTString();
  }
  else var expires = "";
  document.cookie = name+"="+value+expires+"; path=/";
}

function readCookie(name) {
  var nameEQ = name + "=";
  var ca = document.cookie.split(';');
  for(var i=0;i < ca.length;i++) {
	  var c = ca[i];
	  while (c.charAt(0)==' ') c = c.substring(1,c.length);
	  if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
  }
  return null;
}
});

// Reset Font Size
$(document).ready(function(){

var originalFontSize = $('.resentFontPanel').css('font-size');
$(".resetFont").click(function(){
$('.resentFontPanel').css('font-size', originalFontSize);
});
// Increase Font Size
$(".increaseFont").click(function(){
  var currentFontSize = $('.resentFontPanel').css('font-size');
  
  var currentFontSizeNum = parseFloat(currentFontSize, 2);
  
  var newFontSize = currentFontSizeNum*1.2;
  if(newFontSize <=24){
  $('.resentFontPanel').css('font-size', newFontSize);
  return false;
  
  }

});
// Decrease Font Size
$(".decreaseFont").click(function(){
  var currentFontSize = $('.resentFontPanel').css('font-size');
  var currentFontSizeNum = parseFloat(currentFontSize, 2);
  var newFontSize = currentFontSizeNum*0.8;
  if(newFontSize >=10){
  $('.resentFontPanel').css('font-size', newFontSize);
  return false;
  }
});
});



//header fixed

$(window).scroll(function() {
if ($('.menuSection').length) {
    var sticky = $('.menuSection'),
        scroll = $(window).scrollTop();

    if (scroll >= 180) sticky.addClass('fixedBox');
    else sticky.removeClass('fixedBox');
    
  };
});

jQuery(document).ready(function($){
/*
    ==============================================================
       PrettyPhoto Script Start
    ============================================================== */
	if($("area[data-rel^='prettyPhoto']").length){
		$("area[data-rel^='prettyPhoto']").prettyPhoto();
	}
	
	
	
	/*
    ==============================================================
       PrettyPhoto Script Start
    ============================================================== */
	if($(".edu_masonery_thumb a[data-rel^='prettyPhoto']").length){
		$(".edu_masonery_thumb:first a[data-rel^='prettyPhoto']").prettyPhoto({animation_speed:'normal',theme:'light_square',slideshow:3000, autoplay_slideshow: true});
		$(".edu_masonery_thumb:gt(0) a[data-rel^='prettyPhoto']").prettyPhoto({});
	}
	
	/*
    ==============================================================
       PrettyPhoto Script Start
    ============================================================== */
	if($(".gallery a[rel^='prettyPhoto']").length){
		$(".gallery:first a[rel^='prettyPhoto']").prettyPhoto({animation_speed:'normal',theme:'light_square',slideshow:3000, autoplay_slideshow: true});
		$(".gallery:gt(0) a[rel^='prettyPhoto']").prettyPhoto({});
	}
	
});

//scroll bar script
//$(document).ready(function(){
	//$('.slimscrollPanel').slimScroll({
   // height: '195px'
//});
//$('.slimscrollPanel-0').slimScroll({
 //   height: '210px'
//});

//$('.slimscrollPanel-1').slimScroll({
   // height: '235px'
//});

//$('.slimscrollPanel-2').slimScroll({
  //  height: '245px'
//});

///$('.slimscrollPanel-4').slimScroll({
//height: '320px'
//});


//});

//pdf new window script

function openChild(file,windowmn,val)
{
 	if(parseInt(val)==1)
	{
		if(!confirm('This link shall take you to a page/website outside this website.For any query regarding the contents of the linked page/website, please contact the webmaster of the concerned website.'))
			return false;
	}
	else if(val==5)
	{
		  childWindow=window.open(file,windowmn,'width=600,height=500,screenX=100,screenY=0,scrollbars=yes,menubar=no,location=no,toolbar=no,resizable=yes');
		childWindow.focus();
		return false;
	}
	else if(parseInt(val)!=0)
	{ 
		var arr=file.split(".");
		var ext=arr[arr.length-1].toLowerCase();
		if(ext=="pdf" || ext=="doc" || ext=="xls" || ext=="ppt" || ext=="docx" || ext=="jpg"  || ext=="jpeg" || ext=="gif"  || ext=="png" || ext=="txt") {
		
		}
		else
		{
			if(!confirm('This link shall take you to a page/website outside this website.'))
				return false;
		}
	}
  
    childWindow=window.open(file,windowmn,'width=800,height=500,screenX=100,screenY=0,scrollbars=yes,menubar=yes,location=yes,toolbar=yes,resizable=yes,addressbar=yes,top=100');
	childWindow.focus();
	return false;
}




//left menu slider



//$(document).ready(function() {
//datepicker
// $('.datepicker').datepicker()
 //   .on(picker_event, function(e) {
        // `e` here contains the extra attributes
   // }); 	
//});	
	
	// Reset Font Size
$(document).ready(function(){

var originalFontSize = $('.RightSection').css('font-size');
$(".resetFont").click(function(){
$('.RightSection').css('font-size', originalFontSize);
});
// Increase Font Size
$(".increaseFont").click(function(){
  var currentFontSize = $('.RightSection').css('font-size');
  
  var currentFontSizeNum = parseFloat(currentFontSize, 2);
  
  var newFontSize = currentFontSizeNum*1.2;
  if(newFontSize <=24){
  $('.RightSection').css('font-size', newFontSize);
  return false;
  
  }

});
// Decrease Font Size
$(".decreaseFont").click(function(){
  var currentFontSize = $('.RightSection').css('font-size');
  var currentFontSizeNum = parseFloat(currentFontSize, 2);
  var newFontSize = currentFontSizeNum*0.8;
  if(newFontSize >=10){
  $('.RightSection').css('font-size', newFontSize);
  return false;
  }
});
});



//css change js
$(document).ready(function(){

var gCookie=readCookie('blackcss');
if(gCookie == "blackcss"){
   $('link[href="css/white-bg.css"]').attr('href','css/black-bg.css');
    
}
  
$('#blackBtn').click(function (){
  
 $('link[href="css/white-bg.css"]').attr('href','css/black-bg.css');
 
 createCookie('blackcss','blackcss',1);
});
$('#whiteBtn').click(function (){
 $('link[href="css/black-bg.css"]').attr('href','css/white-bg.css');
 createCookie('blackcss','blackcss',-1);
});

//color change js
function createCookie(name,value,days) {
  if (days) {
	  var date = new Date();
	  date.setTime(date.getTime()+(days*1*30*60*1000));
	  var expires = "; expires="+date.toGMTString();
  }
  else var expires = "";
  document.cookie = name+"="+value+expires+"; path=/";
}

function readCookie(name) {
  var nameEQ = name + "=";
  var ca = document.cookie.split(';');
  for(var i=0;i < ca.length;i++) {
	  var c = ca[i];
	  while (c.charAt(0)==' ') c = c.substring(1,c.length);
	  if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
  }
  return null;
}


});











	 