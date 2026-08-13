<!DOCTYPE html>
  @if(config('app.display_type') == 'rtl' || (session()->has('display_type') && session('display_type') == 'rtl'))
  <html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
  @else
  <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  @endif
  {{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">--}}
  {{--@else--}}
  {{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}
  {{--@endlangrtl--}}
  <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>@yield('title', app_name())</title>
      <meta name="description" content="@yield('meta_description', 'Training Division NIC HQ')">
      <meta name="author" content="@yield('meta_author', 'Adg Online Solution')">
      @if(config('favicon_image') != "")
      <link rel="shortcut icon" type="image/x-icon" href="{{asset('storage/logos/'.config('favicon_image'))}}"/>
      @endif
      @yield('meta')
      <link rel="stylesheet" href="{{asset('assets/css/bootstrap-multiselect.css')}}">
      <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
      <link rel="stylesheet" href="{{asset('assets/css/fontawesome-all.css')}}">
      <link rel="stylesheet" href="{{asset('assets/dashboard/css/style.css')}}">
      <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.css')}}">
      <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
      <link rel="stylesheet" href="{{asset('assets/dashboard/js/datatable/dataTables.bootstrap4.min.css')}}">
      <link rel="stylesheet" href="{{asset('assets/dashboard/js/datatable/buttons.bootstrap4.min.css')}}">
      <link rel="stylesheet" href="{{asset('assets/js/carousel/owl.carousel.css')}}">
      <link rel="stylesheet" href="{{asset('assets/js/carousel/owl.theme.css')}}">
      <link rel="stylesheet" href="{{asset('css/fontawesome.css')}}">
      <link rel="stylesheet" href="{{asset('assets/css/tooltipster.bundle.min.css')}}">

      
      

      <script src="{{asset('assets/js/jquery.min.js')}}"></script>
      <script src="{{asset('assets/js/popper.min.js')}}"></script>
      <script src="{{asset('assets/js/bootstrap-multiselect_new.min.js')}}"></script>

      <script src="{{asset('assets/dashboard/datatable/js/datatable/jquery.dataTables.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/dataTables.bootstrap4.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/dataTables.buttons.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.bootstrap4.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/datatable/jszip.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/datatable/pdfmake.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/datatable/vfs_fonts.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.html5.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.print.min.js')}}"></script>
      <script src="{{asset('assets/dashboard/js/datatable/datatable/buttons.colVis.min.js')}}"></script>
      <script src="{{asset('assets/js/plugin.js')}}"></script>
      <!--script src="{{asset('assets/js/bootstrap-datepicker.js')}}"></script-->
      
      <script type="text/javascript" src="{{asset('assets/dashboard/js/jqueryvalidator.js')}}"></script>
      <!-- For Useing Encreption -->    
      <script src="{{asset('js/encryption/crypto-js-4.0.0/crypto-js.js')}}"></script>
      <script src="{{asset('js/encryption/Encryption.js')}}"></script>
      <link rel="stylesheet" href="{{asset('css/jquery-ui.css')}}">
      <link rel="stylesheet" href="{{asset('css/jquery.dataTables.min.css')}}"/>
      <link rel="stylesheet" href="{{asset('css/select.dataTables.min.css')}}"/>
      <link rel="stylesheet" href="{{asset('css/buttons.dataTables.min.css')}}"/>
      
      <link href="{{asset('css/bootstrap-toggle.min.css')}}" rel="stylesheet">
      <link rel="stylesheet" href="{{asset('css/jquery.timepicker.min.css')}}">
      <script src="{{asset('assets/dashboard/js/validatemin.js')}}"></script>
      
      @stack('before-styles')
      <!-- Check if the language is set to RTL, so apply the RTL layouts -->
      <!-- Otherwise apply the normal LTR layouts -->
      {{ style(mix('css/backend.css')) }}
      @stack('after-styles')
      <link rel="stylesheet" href="{{asset('css/responsive.css')}}">
        @if((config('app.display_type') == 'rtl') || (session('display_type') == 'rtl'))
          <style>
            .float-left {
                        float: right !important;
                      }
            .float-right {
                        float: left !important;
                      }
          </style>
        @endif
      
  </head>
    <body class="{{ config('backend.body_classes') }}" >

        @include('backend.includes.header')
          <div class="app-body">
            @include('backend.includes.sidebar')
              <main class="main">
                @include('includes.partials.logged-in-as')
                {{--{!! Breadcrumbs::render() !!}--}}
                <div class="container-fluid" style="padding-top: 30px">
                  <div class="animated fadeIn">
                    <div class="content-header">
                      @yield('page-header')
                    </div><!--content-header-->
                    @include('includes.partials.messages')
                    @yield('content')
                  </div><!--animated-->
                </div><!--container-fluid-->
              </main><!--main-->
          </div><!--app-body-->
          @include('backend.includes.footer')
          <!-- Scripts -->
          @stack('before-scripts')
          {!! script(mix('js/manifest.js')) !!}
          {!! script(mix('js/vendor.js')) !!}
          {!! script(mix('js/backend.js')) !!}
        <script src="{{asset('assets/js/bootstrap-multiselect.js')}}"></script>
        <script src="{{asset('js/jquery.timepicker.min.js')}}"></script>
        <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('js/dataTables.buttons.min.js')}}"></script>
        <script src="{{asset('js/buttons.flash.min.js')}}"></script>
        <script src="{{asset('js/jszip.min.js')}}"></script>
        <script src="{{asset('js/pdfmake.min.js')}}"></script>
        <script src="{{asset('js/vfs_fonts.js')}}"></script>
        <script src="{{asset('js/buttons.html5.min.js')}}"></script>
        <script src="{{asset('js/buttons.print.min.js')}}"></script>
        <script src="{{asset('js/buttons.colVis.min.js')}}"></script>
        <script src="{{asset('js/dataTables.select.min.js')}}"></script>
        <script src="{{asset('js/bootstrap-toggle.min.js')}}"></script>
        <script src="{{asset('js/jquery.validate.min.js')}}"></script>
        <script src="{{asset('js/jquery-ui.js')}}"></script>
        <script src="{{asset('js/echo-compiled.js')}}"></script>
        <script type="text/javascript" src="{{asset('assets/dashboard/js/chart.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('assets/dashboard/js/script.js')}}"></script>
        <!--script type="text/javascript" src="{{asset('assets/dashboard/js/bootstrap-datepicker.js')}}"></script-->
        <script type="text/javascript" src="{{asset('assets/dashboard/js/chart.js')}}"></script>
        <script type="text/javascript" src="{{asset('assets/js/carousel/owl.carousel.js')}}"></script>
        <script src="{{asset('js/select2.full.min.js')}}" type="text/javascript"></script>
        <script src="{{asset('js/main.js')}}" type="text/javascript"></script>
        <!--<script src="{{asset('js/feather-icons')}}"></script>-->
        <script src="{{asset('assets/js/tooltipster.bundle.min.js')}}"></script> 
        <script type="text/javascript">
        $(document).ready(function() {
          $('.customtooltip').tooltipster();
        })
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
          "<i class='fa fa-chevron-left'></i>",
          "<i class='fa fa-chevron-right'></i>"],
          pagination : false,
          autoPlay : true
        });
        $('#select_box').change(function () {
          var select=$(this).find(':selected').val();        
          $(".hide").hide();
          $('#' + select).show();
        }).change();
        $(document).ready(function() {
            var table = $('.CustomDataTable').DataTable( {
            lengthChange: false,
            buttons: [ 'copy', 'excel', 'pdf', 'colvis' ]
          });
          table.buttons().container().appendTo( '#example_wrapper .col-md-6:eq(0)' );
        });
        $(document).ready(function() {
          var table = $('.Custom2DataTable').DataTable( {
            lengthChange: false,
            "pageLength": 3
          }); 
        });

      </script>
      <script>
        $(document).ready(function() {
          $('.customtooltip').tooltipster();
        });
      </script>
      <script>
      //carousel slider js
      $(document).ready(function() {
        $(".sliderBoxItems").owlCarousel({
          items :4,
          itemsDesktopSmall : [1024, 2],
          itemsTablet : [768, 2],
          itemsTabletSmall : [640, 2],
          itemsMobile : [480, 1],
          lazyLoad : true,
          navigation : true,
          pagination : false,
          autoPlay : true
        });
      });
      </script> 
      
      <script>
        window._token = '{{ csrf_token() }}';
      </script>
      @stack('after-scripts')
    </body>
      <?php
        if(!empty($courses_list)){?>
          <script type="text/javascript">
            $(document).ready(function(){
              var config = {
                  type: 'bar',
                  data: {
                    labels: @json($courses_list ),
                    //labels: ["AI/ML", "Python", "Data Analytics", "DB Systems", "Cyber/App Security", "Sys Adm", "Int & N/W Tech", "Soft Dev"],
                    datasets: [
                      {
                        label: "Population", 
                        data: @json($course_student_count ),
                        fill: true,
                        borderColor: "rgba(49,172,170,0.9)",
                        backgroundColor:[ "#36a2eb","#ff6384","#ff9f40","#ffcd56","#4bc0c0","#aedb7c","#9666ba","#fd9677","#aedb7c","#9666ba","#fd9677","#aedb7c","#9666ba","#fd9677","#aedb7c","#9666ba","#fd9677","#ff6384"],
                        fill: false,
                        pointRadius: 4,
                        pointHitRadius: 10,
                      },
                      {
                        type: 'line', 
                        label: 'B',
                        // the 1st and last value are placeholders and never get displayed on the chart
                        // to get a straight line, the 1st and last values must match the same value as
                        // the next/prev respectively
                        data: @json($course_student_count ),
                        fill: false,
                        borderWidth: 3,
                        borderColor: "rgba(49,172,170,0.9)",
                        backgroundColor:[ "#36a2eb","#ff6384","#ff9f40","#ffcd56","#4bc0c0","#aedb7c","#9666ba","#fd9677","#aedb7c","#9666ba","#fd9677","#aedb7c","#9666ba","#fd9677","#aedb7c","#9666ba","#fd9677","#ff6384"],
                        borderDash: [5,4],
                        lineTension: 0,
                        //steppedLine: true
                      }
                    ]
                  },
                  options: {
                    responsive: true,
                    legend: {
                      display: false,
                      position: 'bottom',
                    },
                    scales: {
                      yAxes: [{
                        ticks: {
                          beginAtZero: false
                        },
                        scaleLabel: {
                          labelString: 'No of Trainees',
                          display: true,
                        },
                      }]
                    },
                    title: {
                      fontSize: 12,
                      display: true,
                      text: 'Course',
                      position: 'bottom'
                    }
                  },
    
              };
              var myChart;
              change('bar');
              $("#populationPanel #barChartBtn").click(function() {
                change('bar');
              });
              $("#populationPanel #pieChartBtn").click(function() {
                change('scatter');
              });
              $("#populationPanel #lineChartBtn").click(function() {
                change('line');
              });
              function change(newType) {
                var ctx = document.getElementById("trainingChart").getContext("2d");
                // Remove the old chart and all its event handles
                if (myChart) {
                  myChart.destroy();
                }
                // Chart.js modifies the object you pass in. Pass a copy of the object so we can use the original object later
                var temp = jQuery.extend(true, {}, config);
                temp.type = newType;
                //temp.type = newType;
                myChart = new Chart(ctx, temp);
              };
            });
            $(document).ready(function(){
              var config = {
                type: 'line',
                data: {
                  labels: ["Kotputli", "Viratnagar", "Shahpura ", "Phulera", "Jhotwara", "Amer", "Ramgarh", "Bansur", "Baran", "Barmer", "Bikaner", "Churu"],
                  datasets: [{
                    label: "Population",
                    data: [10, 13, 17, 12, 30, 47, 60, 120, 230, 300, 310, 400],
                    fill: true,
                    borderColor: "rgba(49,172,170,0.9)",
                    backgroundColor:[ "#36a2eb","#ff6384","#ff9f40","#ffcd56","#4bc0c0","#aedb7c","#9666ba","#fd9677","#0ec599","#10adf4","#faae1c","#0ec599"],
                    fill: false,
                    pointRadius: 4,
                    pointHitRadius: 10,
                  },]
                },
                options: {
                  responsive: true,
                  legend: {
                    display: false,
                    // position: 'bottom',
                  },
                  scales: {
                    yAxes: [{
                      ticks: {
                        beginAtZero: false
                      },
                      scaleLabel: {
                        labelString: 'Attendees',
                        display: true,
                      },
                    }]
                  },
                  title: {
                    fontSize: 12,
                    display: true,
                    text: 'Webinars Categories',
                    position: 'bottom'
                  }
                },
              
              };
              var myChart;
              change('line');
              $("#schoolCollagePanel #barChartBtn").click(function() {
                change('bar');
              });
              $("#schoolCollagePanel #pieChartBtn").click(function() {
                change('polarArea');
              });
              $("#schoolCollagePanel #lineChartBtn").click(function() {
                change('line');
              });
              function change(newType) {
                var ctx = document.getElementById("webinarsChart").getContext("2d");
                // Remove the old chart and all its event handles
                if (myChart) {
                  myChart.destroy();
                }
                // Chart.js modifies the object you pass in. Pass a copy of the object so we can use the original object later
                var temp = jQuery.extend(true, {}, config);
                temp.type = newType;
                //temp.type = newType;
                myChart = new Chart(ctx, temp);
              };
            });
            //Constituency Details
            $(document).ready(function(){
              var config = {
                type: 'bar',
                data: {
                  labels: @json($years ),
                  datasets: [{
                    label: "Population",
                    data: @json($earning ),
                    fill: true,
                    borderColor: "rgba(49,172,170,0.9)",
                    backgroundColor:[ "#36a2eb","#ff6384","#ff9f40","#ffcd56","#4bc0c0","#aedb7c","#9666ba","#fd9677","#0ec599","#10adf4","#faae1c","#0ec599"],
                    fill: false,
                    pointRadius: 4,
                    pointHitRadius: 10,
                  },]
                },
                options: {
                  responsive: true,
                    legend: {
                      display: false,
                      //position: 'bottom',
                    },
                    scales: {
                      yAxes: [{
                        ticks: {
                          beginAtZero: false
                        },
                        scaleLabel: {
                          labelString: 'INR',
                          display: true,
                        },
                      }]
                    },
                    title: {
                      fontSize: 12,
                      display: true,
                      text: 'Month',
                      position: 'bottom'
                    }
                },
              };
              var myChart;
              change('bar');
              $("#constituencyPanel #barChartBtn").click(function() {
                change('bar');
              });
              $("#constituencyPanel #pieChartBtn").click(function() {
                change('polarArea');
              });
              $("#constituencyPanel #lineChartBtn").click(function() {
                change('line');
              });
              function change(newType) {
                var ctx = document.getElementById("constituencyDetailsChart").getContext("2d");
                // Remove the old chart and all its event handles
                if (myChart) {
                  myChart.destroy();
                }
                // Chart.js modifies the object you pass in. Pass a copy of the object so we can use the original object later
                var temp = jQuery.extend(true, {}, config);
                temp.type = newType;
                //temp.type = newType;
                myChart = new Chart(ctx, temp);
              };
            });
          </script>
          <?php 
        }?>
      
      <script>
      $(function() {//<-- wrapped here
        $('.restrict').on('input', function() {
          this.value = this.value.replace(/[^a-zA-Z@\s]/g, ''); //<-- replace all other than given set of values
        });
      });
    </script>
<script>
$('.limg').change(
   function () {
     var fileExtension = ['png','jpeg','jpg','PNG','JPEG','JPG'];
         if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                alert("Only '.png,.jpeg,.jpg,.PNG,.JPEG',.JPG' formats are allowed.");
    $(".limg").val('');
                return false; 
  }
});
</script>
@if(auth()->check())
<script>
  $.post("{{route('admin.websocket.presence.auth')}}",{_token:"{{csrf_token()}}"}).done(function(response){
    let token = response.token;
    let websocket = new WebSocket(`wss://{{config('session.domain')}}/vidyakosh-presence/${token}`);
  });
</script>
@endif
<!-- <script type="text/javascript">
        $(document).ready(function() {
            function disablePrev() { window.history.forward() }
            window.onload = disablePrev();
            window.onpageshow = function(evt) { if (evt.persisted) disableBack() }
        });
      </script> -->
</html>
