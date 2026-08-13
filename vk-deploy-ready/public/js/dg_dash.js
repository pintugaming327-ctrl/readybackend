$('.customtooltip').tooltipster();


/** Upcoming Webinar Slider **/
$("#UpcomingWebinarDash").owlCarousel({
  items : 2,
  margin: 30,
  itemsDesktopSmall : [1024, 1],
  itemsTablet : [768, 1],
  itemsTabletSmall : [640, 1],
  itemsMobile : [480, 1],
  lazyLoad : true,
navigation:true,
navigationText: [
   "<i class='fas fa-chevron-left'></i>",
   "<i class='fas fa-chevron-right'></i>"],
  pagination : false,
  autoPlay : true
  });

/** Dashboard Top Box Slider **/
$("#DashTopBox").owlCarousel({
  items : 4,
  margin: 30,
  itemsDesktopSmall : [1024, 4],
  itemsTablet : [768, 2],
  itemsTabletSmall : [640, 2],
  itemsMobile : [480, 1],
  lazyLoad : true,
navigation:true,
navigationText: [
   "<i class='fas fa-chevron-left'></i>",
   "<i class='fas fa-chevron-right'></i>"],
  pagination : false,
  autoPlay : true
  });



    
$('#select_box').change(function () {
var select=$(this).find(':selected').val();        
 $(".hide").hide();
 $('#' + select).show();

      }).change();




    var table = $('.CustomDataTable').DataTable( {
        lengthChange: false,
        buttons: [ 'copy', 'excel', 'pdf', 'colvis' ]
    } );
 
    table.buttons().container()
        .appendTo( '#example_wrapper .col-md-6:eq(0)' );



    var table = $('.Custom2DataTable').DataTable( {
        lengthChange: false,
        "pageLength": 3
    } ); 
 
