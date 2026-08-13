@include('backend.header-dg-dashboard1')
<!-- @extends('backend.layouts.app') -->
<!-- @section('title', 'Dashboard'.' | '.app_name()) -->
<!-- /* ...............create by muzammil.......................*/ -->
@section('content')
<style>
  .CustomModal .modal-header {
    background: #ea5956;
  }
  .app-header{
   display: none !important;
 }
 .sidebar{
  display: none !important;
}
.main{
  margin-left:0px !important;
}
.CustomModal div.dataTables_filter, .Alert-Dash div.dataTables_filter, .most-engagement-dash div.dataTables_filte
{
  position: absolute;
  top: 1px;
  right: 55px;
  color: #555;
  font-size: 15px;
  margin-right: 33%;
  padding-right: 150px;
}
.filterPanelSt .form-control {
  font-size: 14px;
  padding-left: 0;
  color: #000;
  font-weight: 400;
  height: 40px;
  border: 1px solid #d2d2d1;
}
.CustomModal div.dataTables_filter input[type="search"], .Alert-Dash div.dataTables_filter input[type="search"], .most-engagement-dash div.dataTables_filter input[type="search"] {
  background: #fcefef;
  border: 1px solid #555556;
  color: #000;
}
td.details-control {
  cursor: pointer;
  text-align: center !important;
  /*background: url("{{asset('img/details_open.png')}}") no-repeat center center;*/
  text-align: center;
}
tr.shown td.details-control {
  /*background: url("{{asset('img/details_close.png')}}") no-repeat center center;*/
} 
  /* div.dataTables_wrapper div.dataTables_processing {
    top: 50%;
    color: blue !important;
    font-size: xx-large !important;
    opacity: 1 !important;
    text-decoration: none;
  }
  .dataTables_wrapper{
    min-height:400px;
  } */
  .table-striped2 tbody tr:nth-of-type(2n+1) {
    background-color: #f5ebe6;
  }
  #piechart path {
    stroke-opacity: 10 !important;
    slices: {  
     0: {offset: 0.2},
     2: {offset: 0.3}
   },
 }
 .modal-content {
  position: relative;

  display: flex;
  -webkit-box-orient: vertical;
  -webkit-box-direction: normal;

  flex-direction: column;
  width: 70%;
  pointer-events: auto;
  background-color: #fff;
  background-clip: padding-box;
  border: 1px solid rgba(0, 0, 0, 0.2);
  border-radius: 0.3rem;
  outline: 0;
  margin-left: 15%;
}
  /* slices: {  
    1: {offset: 0.2},
    2: {offset: 0.3},
    4: {offset: 0.4},
    5: {offset: 0.5},
  }, */
  .main .container{
    /*margin-top: -60px !important;*/
    padding-left: 0px !important;
    padding-right:  0px !important;
  }
  .bg-custom-1 {
    background-color: #85144b;
  }

  .bg-custom-2 {
    background-image: linear-gradient(15deg, #13547a 0%, #80d0c7 100%);
  }
  .dgnavbar{
    margin-top: -90px !important;
    background-color:#da2d29;
  }
  .figure_border {
    margin: 0 0 1rem;
    margin-bottom: -76px;
    border: 2px  #da2d29;
    border-style: dotted;
  }
  #overlay{ 
    position: fixed;
    top: 0;
    z-index: 100;
    /*width: 100%;*/
    width: 103%;
    margin-left: -30px;
    height:100%;
    display: none;
    background: rgba(0,0,0,0.7);
  }
  .cv-spinner {
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;  
  }
  .spinner {
    width: 90px;
    height: 90px;
    border: 8px #ddd solid;
    border-top: 8px #60686f solid;
    border-radius: 50%;
    animation: sp-anime 0.9s infinite linear;
    margin-left: 100px;
  }
  @keyframes sp-anime {
    100% { 
      transform: rotate(360deg); 
    }
  }
  .is-hide{
    display:none;
  }
  .main_container{
    background-color: white;
  }
/*table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td {
  border-bottom-width: 0;
  pointer-events: none !important;
}*/

.table-striped2 tr{background-color: #8dc5f7;}
.table-striped_color tbody tr:nth-of-type(2n+1) {
  background-color: rgba(143, 165, 217, 0.82) !important;
}
.table-striped_color tbody tr:hover {
  background-color: rgba(143, 165, 217, 0.2) !important;
}
.inline{
  max-width:400px;
  margin:auto;
}
.input-icons i {
  position: absolute;
}

.input-icons {
  width: 100%;
  margin-bottom: 10px;
}

.fa-calendar {
  padding: 10px;
  min-width: 40px;
  /*margin-left: 91px;*/
  /*margin-top: 10px;*/
  color: darkred;
  /*border-left: 1.5px solid gray;*/
  position: relative;
  left: 135px;
  border-left: 1px solid gray;
}
.icon2{
  padding: 10px;
  min-width: 40px;
  /*margin-left: 91px;*/
  /*margin-top: 10px;*/
  color: darkred;
  /*border-left: 1.5px solid gray;*/
  position: relative;
  left: 116px;
  border-left: 1px solid gray;
}

.input-field {
  width: 100%;
  padding: 10px;
  text-align: center;
  margin-bottom: 3px;
}
#ui-datepicker-div{
  border: 1px solid gray;
}
input::placeholder {
 /*color: black !important;*/
 margin-right: 1em !!important;
}       
input[type="text"]::placeholder {
  text-align: left !important;
}input[type="text"]{
  text-align: left !important;
}
.table-hover tbody tr:hover {
  cursor: default !important;
}




</style>
<html>
<head>
  <!-- /* ...............create by muzammil.......................*/ -->
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <!-- <script src="https://code.highcharts.com/modules/exporting.js"></script> -->
  <script src="https://code.highcharts.com/modules/export-data.js"></script>
  <script src="https://code.highcharts.com/modules/accessibility.js"></script>
</head>
<body>

  <!-- loader  -->
  <div id="overlay">
    <div class="cv-spinner">
      <span class="spinner"></span>
      <h4 class="ml-3" style="color:white;">Please wait....</h4>
    </div>
  </div>
  <!-- End loader -->

  <!--  Pan india navbar add by muzammil  -->
  <div class="container-fluid dgnavbar" style="padding:1px !important;  background:da2d29 ;">
    <h4 class="text-center text-white mt-1">NIC Employees Learning Graph - PAN India</h4>
  </div>
  <!-- End pan india navbar -->




  <div class="container-fluid main_container">
    <!-- date filter add by Muzammil -->
    <div class="row input-daterange">
     <div class="col-sm-12 col-md-12 text-center">
      <?php
      if(!empty($request->from_date) && !empty($request->to_date)){
        $from_date = $request->from_date;
        $to_date = $request->to_date;
      }else{
       $from_date = '01-01-2021';
       $to_date = date('d-m-Y');
     }
     ?>
     <form class="form-inline float-right" action="{{ route('admin.dgdashboard') }}"  method="POST" style="margin-top: -33px; margin-bottom: -2px; margin-left: 646px !important; float: left !important;">
       @csrf
       <h5 style="margin-top: 6px; color:black !important;" >Period</h5>
       <div class="form-group p-2">
        <label for="exampleInputName2" style="position: absolute; color:black !important;">From:</label>
        <i class="fa fa-calendar date_icon_from_date"></i>
        <input type="text" id="from_date" class="form-control" name="from_date" value="<?php echo $from_date; ?>" placeholder="01-01-2021" required style="width: 131px; margin-right: 1em; color: black;">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail2" style="position: absolute; color:black !important;">To:</label>
        <i class="fa fa-calendar icon2 date_icon_to_date"></i>
        <input type="text" id="to_date" class="form-control" name="to_date" value="<?php echo $to_date; ?>" placeholder="<?php echo date('d-m-Y');?>" required style="width: 131px; margin-left: -19px; color: black;">
      </div>
      <button type="submit" name="filter" id="filterdate" class="btn btn-primary ml-1 mr-1">Go</button>
      <button type="button" name="refresh" id="refreshdate" onclick="window.location='{{ route('admin.dgdashboard') }}'" class="btn btn-secondary">Refresh</button>
    </form>
  </div>
</div>
<!-- date filter -->

<!-- pie add by Muzammil -->
  <div class="row pie1_2"> 
    <div class="col-6 ">
      <figure class="highcharts-figure  figure_border">
        <div id="container"></div>
        <p class="highcharts-description"></p>
      </figure>
    </div>
    <div class="col-6 pie2">
      <figure class="highcharts-figure figure_border ">
        <div id="container5"></div>
        <p class="highcharts-description"></p>
      </figure>
    </div>
  </div>

<!-- center pie -->
  <div class="row" style="margin-top:100px; border:2px dotted #da2d29; margin-left: 0px;
  margin-right: 0px;margin-bottom: -75px;"> 
  <div class="col-2"></div>
  <div class="col-8">
    <figure class="highcharts-figure figure3 ">
      <div id="container3"></div>
      <p class="highcharts-description"></p>
    </figure>
  </div> 
  <div class="col-2"></div>
</div>
<!-- center pie -->

<!-- center pie -->
<div class="row" style="margin-top:100px;"> 
  <div class="col-6">
    <figure class="highcharts-figure figure4 figure_border ">
      <div id="container4"></div>
      <p class="highcharts-description"></p>
    </figure>
  </div>
  <div class="col-6">
    <figure class="highcharts-figure figure4 figure_border">
      <div id="container2"></div>
      <p class="highcharts-description"></p>
    </figure>
  </div>
</div>
<!-- center pie -->

<div class="row" style="margin-top:100px"></div>
<!-- </div> -->
</div>


<!-- modal -->
<div class="modal CustomModal trainedusersmodal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">

        <h4 class="modal-title"><div id="webinar"></div><span id="">Trained Users Details in Domain -</span> <span id="category"></span>&nbsp;,&nbsp;<span id="cat_total"></span>&nbsp;,&nbsp;<span id="period"></span></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>


      <div class="container"></div>

      <div class="modal-body">
        <div class="col md-12">
          <table class="table table-hover wrap table-bordered table-striped CustomDataTable trainedusertable">
            <thead>
              <tr>
                <th>Details</th>
                <th>Name</th>
                <th>Email</th>
                <th>Designation</th>
                <th>HOD Name</th>
                <th>State</th>
                <th >Division/<br>State Centre<br>/District</th>
                <th>Total Classroom<br>Trainings Attended</th>
                <th>Total Elearning<br>Courses Completed</th>
                <th>Total Trainings</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>  


<!-- first pie chart and secound data table modal in modal add by muzammil-->
<div class="modal trainedusersubdetails">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #ea5956 !important; color: white;height: 40px;padding-top: 5px; border-bottom: 1px dashed #dee2e6; !important">
    
       
        <h6 style="font-size: 16px;" class="modal-title">Courses Completed By&nbsp;-&nbsp;<span class="total_name"></span>&nbsp;, &nbsp;<span class="designation"></span>&nbsp;, &nbsp;<span id="from_period"></span></h6>
        
        <button type="button" class="close" data-dismiss="modal" style="color:white;">&times;</button>
      </div>
      <div class="modal-header" style="background-color: #ea5956 !important; color: white;height: 40px;padding-top: 5px;">
        <h5 style="font-size: 16px;"  class="modal-title">Details of Classroom Training Attended</h5>
      </div>
     
      <div class="container"></div>
      <div class="modal-body">
        <div class="col md-12" style="margin-bottom:10px;">
          <!-- <h4 class="text-center" style="text-align: center !important;border: 2px solid darkgray;margin-top: -14px;">Classroom Training Details</h4> -->
          <table class="table table-hover wrap table-bordered  table-striped CustomDataTable subuserdetailsa_data_table_classroom table-striped_color">
            <thead>
              <tr>
                <th>S.No.</th>
                <th>Elearning Courses</th>
                <th>Domain</th>
                <th>Training Type</th>
                <th>Coordinated By <br><span style="text-align: center;">(State)</span></th>
                <th>Duration<br><span style="text-align:center;">(Days)</span></th>
                <th>Start Date</th>
                <th>End Date</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
        <hr>
  <!-- first pie chart and secound chart  datatable in modal datatable modal add by muzammil-->
        <div class="header1" style="background: #134774; color: white;width: 102.6%;margin-left: -16px;border-radius: none !important;border-radius: none !important;padding: 7px;margin-bottom: 20px;">
          <h6 style="margin-left: 10px; font-size: 16px;">Details of eLearning Courses Completed</h6>
        </div>
        <div class="col md-12">
          <table class="table table-hover wrap table-bordered table-striped CustomDataTable CustomDataTable subuserdetailsa_data_table table-striped_color">
            <thead>
              <tr>
                <th>S.No.</th>
                <th>Elearning Courses</th>
                <th>Domain</th>
                <th>Sub Domain</th>
                <th>Date Of Completion</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- center chart  modal add by Muzammil -->
<div class="modal CustomModal both_training">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">

        <h4 class="modal-title"><div id="webinar"></div><span id="">Participation in Both eLearning and Classroom Trainings</span>&nbsp;,&nbsp;<span id="both_category">Domain - </span>&nbsp;,&nbsp;<span id="both_cat_total">Total - </span>&nbsp;,&nbsp;<span id="period5"></span></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>


      <div class="container"></div>

      <div class="modal-body">
        <div class="col md-12">
          <table class="table table-hover wrap table-bordered table-striped CustomDataTable both_trainedusertable" >
            <thead>
              <tr>
                <th>Sr No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Designation</th>
                <th>HOD Name</th>
                <th>State</th>
                <th >Division/<br>State Centre<br>/District</th>
                <!-- <th>Total Classroom<br>Training Attended</th> -->
                <!-- <th>Total Elearning<br>Courses Completed</th> -->
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- 3rd chart modal  -->
<div class="modal CustomModal domainwisetrngs">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><div id="webinar"></div><span id=""> Training Conducted in Domain - </span> <span id="domainwisecategory"></span>&nbsp;,&nbsp;<span id="total"></span>&nbsp;,&nbsp;<span id="period3"></span></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="container"></div>

      <div class="modal-body">
        <div class="col md-12">
          <table class="table table-hover text-left wrap table-bordered table-striped CustomDataTable domainusertable" >
            <thead>
              <tr>
                <th>Sr No.</th>
                <!-- <th>Domain Name</th> -->
                <th>Title of Training</th>
                <th>Mode of Training</th>
                <!-- <th>Trainings Types</th> -->
                <th>Target Group</th>
                <th>Duration of Trainings<br>(Days)</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Total Participation in Trainings</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- 4th chart modal  -->

<div class="modal CustomModal statewisetrngs">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">

        <h4 class="modal-title"><div id="webinar"></div><span id="">Classroom Training Conducted by States - </span> <span id="statewisecategory"></span>&nbsp;,&nbsp;<span id="total_training"></span>&nbsp;,&nbsp;<span id="period4"></span></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="container mt-3"></div>

      <div class="modal-body">
        <div class="col md-12">
          <table class="table table-hover text-left wrap table-bordered table-striped CustomDataTable statedomainwise" >
            <thead>
              <tr>
                <th>Sr No.</th>
                <th>Domain Name</th>
                <th>Title of Training</th>
                <th>Mode of Training</th>
                <!-- <th>Trainings Types</th> -->
                <th>Target Group</th>
                <th>Duration of Trainings<br>(Days)</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Total Participation in Trainings</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
<script type="text/javascript">

$(function() {
  // debugger;
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

  $("#from_date").datepicker({
    changeMonth: true,
    changeYear: true,
    minDate: new Date((currentYear - 2), 12, 2),
    // dateFormat: 'd-m-y',
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#to_date").datepicker({
   changeMonth: true,
   changeYear: true,
   minDate: new Date((currentYear - 2), 12, 2),
    // dateFormat: 'd-m-y',
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });


    $('.date_icon_from_date').on('click', function() {
      $('#from_date').focus();
    });  

    $('.date_icon_to_date').on('click', function() {
      $('#to_date').focus();
    });

  });

</script>

<script type="text/javascript">
  var colors = ["#3366cc","#dc3912","#ff9900","#109618","#990099","#0099c6","#dd4477","#66aa00","#b82e2e","#316395",
  "#994499","#22aa99","#aaaa11","#6633cc","#e67300","#8b0707","#651067","#329262","#5574a6","#3b3eac","#b77322",
  "#16d620","#b91383","#f4359e","#9c5935","#a9c413","#2a778d","#668d1c","#bea413","#0c5922","#743411",];

// 1 Domain Wise Participation in Classroom Trainings

Highcharts.chart('container', {
  chart: {
    plotBackgroundColor: null,
    plotBorderWidth: null,
    plotShadow: false,
    type: 'pie'
  },
  title: {
    text: 'Domain Wise Participation in Classroom Trainings',
    style: {
     color: 'blue',

   }


 },
 credits: {
  enabled: false
},
tooltip: {
  pointFormat: '<b>{point.percentage:.1f}%</b>'
},
accessibility: {
  point: {
    valueSuffix: '%'
  }
},
colors:colors,
plotOptions: {
  pie: {
    size:'80%',
    allowPointSelect: true,
    cursor: 'pointer',
    hoverOffset: 120,
    dataLabels: {
      enabled: true,
      format: "<b>{point.name}</b><br>({point.y} Officers)"
    }
  }
},
series: [{
  name: '',
  colorByPoint: true,
  point:{
    events:{
      click: function (event) {
          // debugger;
          var selectedItem = this.name;
          if (selectedItem) {
            var d = new Date();
            var month = d.getMonth()+1;
            var day = d.getDate();
            var output = ((''+day).length<2 ? '0' : '') + day + '-' +
            ((''+month).length<2 ? '0' : '') + month + '-' +
            d.getFullYear();

            var topping = this.name;
            var from_date = $('#from_date').val();
            var fdate = '01-01-2021';
            var tdate = output;
            var to_date = $('#to_date').val();
            if((from_date = $('#from_date').val()) != ''){
              $("#period").html('Period : '+from_date+' To '+to_date+'');
            }else{
              $("#period").html('Period : '+fdate+' To '+tdate+'');

            }
            var APP_URL = {!! json_encode(url('/')) !!};
            var url_route = APP_URL+"/user/traineduserdetails";
            $('.trainedusertable').DataTable().clear().destroy();
              // debugger;
              var table = $('.trainedusertable').DataTable({
                "scrollX": true,
                "scrollY": 300,
                "processing": true,
                "language": {
                  // "processing": '<h3><b>Processing...</b></h3>'
                  "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'

                },
                lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                dom: 'Blfrtip',
                buttons: 
                [

                {
                 extend: 'pdfHtml5',
                 orientation: 'landscape',
                 pageSize: 'LEGAL',
                 exportOptions: {
                  columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                },
                customize: function(doc) {
                  doc.defaultStyle.alignment = 'center';
                  doc.styles.tableHeader.alignment = 'center';

                } 

              },
              {
                extend: 'csv',
                footer: false

              },
              {
                extend: 'excel',
                footer: false
              }

              ],
              "ajax":{
               "url": url_route,
               "dataType": "json",
               "type": "POST",
               "data":{ domain:topping,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
             },

             "columns": [

             { "data": "sno" , "width":"3%" },
             { "data": "name" , "width":"10%" },
             { "data": "email" , "width":"10%" },
             { "data": "designation" , "width":"10%" },
             { "data": "hod_name" , "width":"15%" },
             { "data": "state" , "width":"10%" },
             { "data": "office_name" , "width":"15%" },
             { "data": "trngtot" ,"width":"3%" },
             { "data": "course_count" ,"width":"3%" },
             {
              "target":     '0',
              "className": 'details-control',
              "orderable": false,
              "data":'total',
                // "defaultContent": '',
                "width": "3%",
                "createdCell":  function (td, cellData, rowData, row, col) {
                  // debugger;
                  $(td).attr('data_id', rowData.userid);
                  $(td).attr('name', rowData.name);
                  $(td).attr('designation', rowData.designation);
                  $(td).attr('email', rowData.email);
                },
              },



              ],

              "order": [[0, 'asc']]

            });

              $('.trainedusertable tbody').off().on('click', 'td.details-control', function () {
              // debugger;
              var tr = $(this).closest('tr');
              var row = table.row(tr);
              var userid=$(this).attr("data_id");
              var name=$(this).attr("name");
              var designation=$(this).attr("designation");
              var email=$(this).attr("email");

              // console.log(name);
              if (row.child.isShown()){
                row.child.hide();
                tr.removeClass('shown');
              }else {
                trainingsdetails_classroom(row.child,userid,name,designation,email);
                trainingsdetails(row.child,userid);
                // tr.addClass('shown');
                $(".trainedusersubdetails").modal('show');
              }
            });
              $(".trainedusersmodal").modal('show');
              $("#category").html(this.name);
            // $("#category").html(this.name);
            // $("#cat_total").html(this.y);
            $("#cat_total").html('Total Participations - '+this.y+'');
            
            // $('#user_name').html(this.name);
            function trainingsdetails_classroom(callback,userid,name,designation,email){

              var d = new Date();
              var month = d.getMonth()+1;
              var day = d.getDate();
              var output = ((''+day).length<2 ? '0' : '') + day + '-' +
              ((''+month).length<2 ? '0' : '') + month + '-' +
              d.getFullYear();

              var from_date = $('#from_date').val();
              var fdate = '01-01-2021';
              var tdate = output;
              var to_date = $('#to_date').val();
              if((from_date = $('#from_date').val()) != ''){
                $("#from_period").html('Period : '+from_date+' To  '+to_date+'');
              }else{
                $("#from_period").html('Period :  '+fdate+' To  '+tdate+'');
              }

              $(".total_name").html(name);
              $(".designation").html(designation);
              $(".email").html(email);

              var APP_URL = {!! json_encode(url('/')) !!};
              var url_route = APP_URL+"/user/traineduser_subdetails_classroom";
              $('.subuserdetailsa_data_table_classroom').DataTable().clear().destroy();

              var table = $('.subuserdetailsa_data_table_classroom').DataTable({
                "scrollX": true,
                "scrollY": 150,
                "processing": true,
                "language": {
                        // "processing": '<h3><b>Processing...</b></h3>'
                        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:#2b3071 !important;"></i>'

                      },
                      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                      dom: 'lBfrtip',
                      buttons: [
                      {
                        extend: 'pdfHtml5',
                        orientation : 'portrait',
                        pageSize : 'LEGAL',
                        exportOptions: {
                          columns: [0, 1, 2, 3, 4,5,6]
                        },
                        customize: function(doc) {
                          doc.defaultStyle.alignment = 'center';
                          doc.styles.tableHeader.alignment = 'center';

                        } 

                      },
                      {
                        extend: 'csv',
                        footer: false

                      },
                      {
                        extend: 'excel',
                        footer: false
                      }
                      ],

                      "ajax":{
                       "url": url_route,
                       "dataType": "json",
                       "type": "POST",
                       "data":{ domain:userid,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
                     },

                     "columns": [
                     { "data": "tsno" , "width": "3%" },
                     { "data": "ttitle" , "width": "15%" },
                     { "data": "domain" , "width": "15%" },
                     { "data": "training_for" , "width": "10%" },
                     { "data": "state" , "width": "10%" },
                     { "data": "tduration" , "width": "3%" },
                     { "data": "start_date" , "width": "10%" },
                     { "data": "end_date" , "width": "10%" }

                     ],
                     "order": [[0, 'asc']]


                   });
            }

            function trainingsdetails(callback,userid){
              // debugger;
              var d = new Date();
              var month = d.getMonth()+1;
              var day = d.getDate();
              var output = ((''+day).length<2 ? '0' : '') + day + '-' +
              ((''+month).length<2 ? '0' : '') + month + '-' +
              d.getFullYear();

              var from_date = $('#from_date').val();
              var fdate = '01-01-2021';
              var tdate = output;
              var to_date = $('#to_date').val()

              if((from_date = $('#from_date').val()) != ''){
                $("#to_period").html('Period : '+from_date+' To  '+to_date+'');
              }else{
                $("#to_period").html('Period : '+fdate+' To  '+tdate+'');
              }
              var APP_URL = {!! json_encode(url('/')) !!};
              var url_route = APP_URL+"/user/traineduser_subdetails";
              $('.subuserdetailsa_data_table').DataTable().clear().destroy();
              var table = $('.subuserdetailsa_data_table').DataTable({
                "scrollX": true,
                "scrollY": 200,
                "processing": true,
                "language": {
                        // "processing": '<h3><b>Processing...</b></h3>'
                        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:#2b3071 !important;"></i>'

                      },
                      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                      dom: 'lBfrtip',
                      buttons: [
                      {
                        extend: 'pdfHtml5',
                        orientation : 'portrait',
                        pageSize : 'LEGAL',
                        exportOptions: {
                          columns: [0, 1, 2, 3, 4]
                        },
                        customize: function(doc) {
                          doc.defaultStyle.alignment = 'center';
                          doc.styles.tableHeader.alignment = 'center';

                        } 

                      },
                      {
                        extend: 'csv',
                        footer: false

                      },
                      {
                        extend: 'excel',
                        footer: false
                      }
                      ],
                      "ajax":{
                       "url": url_route,
                       "dataType": "json",
                       "type": "POST",
                       "data":{ domain:userid,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
                     },

                     "columns": [

                     { "data": "sno", "width": "5%" },
                     { "data": "title", "width": "20%" },
                     { "data": "domain_name", "width": "20%" },
                     { "data": "sub_domain", "width": "20%" },
                     { "data": "created_at", "width": "15%" }

                     ],
                     "order": [[0, 'asc']]


                   });              
            }

          }
        }
      }
    } ,   
    data: [
    <?= $graphdatahighchart ?>
    ]
  }]
});

var colors = ["#3366cc","#dc3912","#ff9900","#109618","#990099","#0099c6","#dd4477","#66aa00","#b82e2e","#316395",
"#994499","#22aa99","#aaaa11","#6633cc","#e67300","#8b0707","#651067","#329262","#5574a6","#3b3eac","#b77322",
"#16d620","#b91383","#f4359e","#9c5935","#a9c413","#2a778d","#668d1c","#bea413","#0c5922","#743411"];


// 2 Domain Wise Participation in eLearning Courses

Highcharts.chart('container5', {
  chart: {
    plotBackgroundColor: null,
    plotBorderWidth: null,
    plotShadow: false,
    type: 'pie'
  },
  title: {
    text: 'Domain Wise Participation in eLearning Courses ',
    style: {
     color: 'blue',

   }

 },
 credits: {
  enabled: false
},
tooltip: {
  pointFormat: '<b>{point.percentage:.1f}%</b>'
},
accessibility: {
  point: {
    valueSuffix: '%'
  }
},
colors:colors,
plotOptions: {
  pie: {
    size:'80%',
    allowPointSelect: true,
    cursor: 'pointer',
    hoverOffset: 120,
    dataLabels: {
      enabled: true,
      format: '<b>{point.name}</b><br/> ({point.y} Officers)'
    }
  }

},
series: [{
  name: 'trainings',
  colorByPoint: true,
  point:{
    events:{
      click: function (event) {
// alert(this.name);
var selectedItem = this.name;
if (selectedItem) {

  var d = new Date();
  var month = d.getMonth()+1;
  var day = d.getDate();
  var output = ((''+day).length<2 ? '0' : '') + day + '-' +
  ((''+month).length<2 ? '0' : '') + month + '-' +
  d.getFullYear();

  var topping = this.name;

  var from_date = $('#from_date').val();
  var fdate = '01-01-2021';
  var tdate = output;
  var to_date = $('#to_date').val();
  if((from_date = $('#from_date').val()) != ''){
    $("#period").html('Period : '+from_date+' To  '+to_date+'');
  }else{
    $("#period").html('Period : '+fdate+' To '+tdate+'');

  }
  //  alert('The user selected ' + topping);
  var APP_URL = {!! json_encode(url('/')) !!};
  var url_route = APP_URL+"/user/traineduserdetails-elearning";
  $('.trainedusertable').DataTable().clear().destroy();
  var table = $('.trainedusertable').DataTable( {
    "scrollX": true,
    "scrollY": 300,
    "processing": true,
    "language": {
        // "processing": '<h3><b>Processing...</b></h3>'
        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'

      },
      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
      buttons: [
      {
        extend: 'pdfHtml5',
        orientation: 'landscape',
        pageSize: 'LEGAL',
        exportOptions: {
         columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
       },
       customize: function(doc) {
        doc.defaultStyle.alignment = 'center';
        doc.styles.tableHeader.alignment = 'center';

      } 

    },
    {
      extend: 'csv',
      footer: false

    },
    {
      extend: 'excel',
      footer: false
    }
    ],
    "ajax":{
     "url": url_route,
     "dataType": "json",
     "type": "POST",
     "data":{ domain:topping,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
   },

   "columns": [


   { "data": "sno" , "width": "3%" },
   { "data": "name" , "width": "10%" },
   { "data": "email" , "width": "10%" },
   { "data": "designation" , "width": "10%" },
   { "data": "hod_name" , "width": "10%" },
   { "data": "state" , "width": "10%" },
   { "data": "office_name" , "width": "10%" },
   { "data": "trngtot" , "width": "4%" },
   { "data": "course_count" ,"width": "4%" },
   {
    "className":'details-control',
    "orderable": false,
    "data":'total',
      // "defaultContent": '',
      "width": "3%",
      "createdCell":  function (td, cellData, rowData, row, col) {
        // debugger;
        $(td).attr('data_id', rowData.userid);
        $(td).attr('name', rowData.name);
        $(td).attr('designation', rowData.designation);
        $(td).attr('email', rowData.email);

      },
    },



    ],
    "order": [[0, 'asc']]

  });
  $(".trainedusersmodal").modal('show');
  $("#category").html(this.name)
  $("#cat_total").html('Total Participations - '+this.y+'');
  $('.trainedusertable tbody').off().on('click', 'td.details-control', function () {
    // debugger;
    var tr = $(this).closest('tr');
    var row = table.row(tr);
    var userid=$(this).attr("data_id");
    var name=$(this).attr("name");
    var designation=$(this).attr("designation");
    var email=$(this).attr("email");
    if (row.child.isShown()) {
      row.child.hide();
      tr.removeClass('shown');
    } else {
      trainingsdetails_elearning1(row.child,userid,name,designation,email);
      trainingsdetails_elearning(row.child,userid);
      $(".trainedusersubdetails").modal('show');
      // tr.addClass('shown');
    }
  });
  function trainingsdetails_elearning1(callback,userid,name,designation,email){
    var d = new Date();
    var month = d.getMonth()+1;
    var day = d.getDate();
    var output = ((''+day).length<2 ? '0' : '') + day + '-' +
    ((''+month).length<2 ? '0' : '') + month + '-' +
    d.getFullYear();

    var from_date = $('#from_date').val();
    var fdate = '01-01-2021';
    var tdate = output;
    var to_date = $('#to_date').val();
    if((from_date = $('#from_date').val()) != ''){
      $("#from_period").html('Period : '+from_date+' To  '+to_date+'');
    }else{
      $("#from_period").html('Period : '+fdate+' To - '+tdate+'');

    }

    $(".total_name").html(name);
    $(".designation").html(designation);
    $(".email").html(email);

    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/traineduser_subdetails_elearning1";
    $('.subuserdetailsa_data_table_classroom').DataTable().clear().destroy();

    var table = $('.subuserdetailsa_data_table_classroom').DataTable({
      "scrollX": true,
      "scrollY": 150,
      "processing": true,
      "language": {
                        // "processing": '<h3><b>Processing...</b></h3>'
                        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:#2b3071 !important;"></i>'

                      },
                      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                      dom: 'lBfrtip',
                      buttons: [
                      {
                        extend: 'pdfHtml5',
                        orientation : 'portrait',
                        pageSize : 'LEGAL',
                        exportOptions: {
                          columns: [0, 1, 2, 3, 4,5,6]
                        },
                        customize: function(doc) {
                          doc.defaultStyle.alignment = 'center';
                          doc.styles.tableHeader.alignment = 'center';

                        } 

                      },
                      {
                        extend: 'csv',
                        footer: false

                      },
                      {
                        extend: 'excel',
                        footer: false
                      }
                      ],

                      "ajax":{
                       "url": url_route,
                       "dataType": "json",
                       "type": "POST",
                       "data":{ domain:userid,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
                     },

                     "columns": [
                     { "data": "tsno" , "width": "3%" },
                     { "data": "ttitle" , "width": "15%" },
                     { "data": "domain" , "width": "15%" },
                     { "data": "training_for" , "width": "10%" },
                     { "data": "state" , "width": "10%" },
                     { "data": "tduration" , "width": "3%" },
                     { "data": "start_date" , "width": "10%" },
                     { "data": "end_date" , "width": "10%" }

                     ],
                     "order": [[0, 'asc']]


                   });



  }
  function trainingsdetails_elearning(callback,userid) {

    var d = new Date();
    var month = d.getMonth()+1;
    var day = d.getDate();
    var output = ((''+day).length<2 ? '0' : '') + day + '-' +
    ((''+month).length<2 ? '0' : '') + month + '-' +
    d.getFullYear();

    var from_date = $('#from_date').val();
    var fdate = '01-01-2021';
    var tdate = output;
    var to_date = $('#to_date').val();
    if((from_date = $('#from_date').val()) != ''){
      $("#to_period").html('Period : '+from_date+' To  '+to_date+'');
    }else{
      $("#to_period").html('Period : '+fdate+' To  '+tdate+'');

    }

    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/traineduser_subdetails_elearning";
    $('.subuserdetailsa_data_table').DataTable().clear().destroy();

    var table = $('.subuserdetailsa_data_table').DataTable({
      "scrollX": true,
      "scrollY": 200,
      "processing": true,
      "language": {
                        // "processing": '<h3><b>Processing...</b></h3>'
                        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:#2b3071 !important;"></i>'

                      },
                      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                      dom: 'lBfrtip',
                      buttons: [
                      {
                        extend: 'pdfHtml5',
                        orientation : 'portrait',
                        pageSize : 'LEGAL',
                        exportOptions: {
                          columns: [0, 1, 2, 3, 4]
                        },
                        customize: function(doc) {
                          doc.defaultStyle.alignment = 'center';
                          doc.styles.tableHeader.alignment = 'center';

                        } 

                      },
                      {
                        extend: 'csv',
                        footer: false

                      },
                      {
                        extend: 'excel',
                        footer: false
                      }
                      ],
                      "ajax":{
                       "url": url_route,
                       "dataType": "json",
                       "type": "POST",
                       "data":{ domain:userid,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
                     },

                     "columns": [

                     { "data": "sno", "width": "5%" },
                     { "data": "title", "width": "20%" },
                     { "data": "domain_name", "width": "20%" },
                     { "data": "sub_domain", "width": "20%" },
                     { "data": "created_at", "width": "15%" }

                     ],
                     "order": [[0, 'asc']]


                   }); 




  }
}
}
}
},   
data: [
<?= $elearninggraphdata ?>
]
}]
});          


//3 Domain Wise Total Classroom Trainings Conducted 

var colors = ["#3366cc","#dc3912","#ff9900","#109618","#990099","#0099c6","#dd4477","#66aa00","#b82e2e","#316395",
"#994499","#22aa99","#aaaa11","#6633cc","#e67300","#8b0707","#651067","#329262","#5574a6","#3b3eac","#b77322",
"#16d620","#b91383","#f4359e","#9c5935","#a9c413","#2a778d","#668d1c","#bea413","#0c5922","#743411"];
Highcharts.chart('container4', {
  chart: {
    plotBackgroundColor: null,
    plotBorderWidth: null,
    plotShadow: false,
    type: 'pie'
  },
  title: {
    text: 'Domain Wise Total Classroom Trainings Conducted',
    style: {
     color: 'blue',

   }

 },
 credits: {
  enabled: false
},
tooltip: {
  pointFormat: '<b>{point.percentage:.1f}%</b>'
},
accessibility: {
  point: {
    valueSuffix: '%'
  }
},
colors:colors,
plotOptions: {
  pie: {
    size:'80%',
    allowPointSelect: true,
    cursor: 'pointer',
    hoverOffset: 120,
    dataLabels: {
      enabled: true,
      format: '<b>{point.name}</b><br/>({point.y})'
    }
  }

},
series: [{
  name: 'Trainings',
  colorByPoint: true,
  point:{
    events:{
      click: function (event) {
// alert(this.name);
var selectedItem = this.name;
if (selectedItem) {
  var d = new Date();
  var month = d.getMonth()+1;
  var day = d.getDate();
  var output = ((''+day).length<2 ? '0' : '') + day + '-' +
  ((''+month).length<2 ? '0' : '') + month + '-' +
  d.getFullYear();

  var from_date = $('#from_date').val();
  var fdate = '01-01-2021';
  var tdate = output;
  var to_date = $('#to_date').val();
  if((from_date = $('#from_date').val()) != ''){
    $("#period3").html('Period : '+from_date+' To  '+to_date+'');
  }else{
    $("#period3").html('Period : '+fdate+' To  '+tdate+'');

  }

  var topping = this.name;
  //  alert('The user selected ' + topping);
  var APP_URL = {!! json_encode(url('/')) !!};
  var url_route = APP_URL+"/user/traineduserdetails-total-trainings";
  $('.domainusertable').DataTable().clear().destroy();
  var table = $('.domainusertable').DataTable( {
    "scrollX": true,
    "scrollY": 300,
    "processing": true,
    "language": {
        // "processing": '<h3><b>Processing...</b></h3>'
        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'

      },
      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
      buttons: [
      {
        extend: 'pdfHtml5',
        orientation : 'portrait',
        pageSize : 'LEGAL',
        exportOptions: {
         columns: [0, 1, 2, 3, 4, 5, 6, 7]
       },
       customize: function(doc) {
        doc.defaultStyle.alignment = 'center';
        doc.styles.tableHeader.alignment = 'center';

      } 

    },
    {
      extend: 'csv',
      footer: false

    },
    {
      extend: 'excel',
      footer: false
    }
    ],
    "ajax":{
     "url": url_route,
     "dataType": "json",
     "type": "POST",
     "data":{ domain:topping,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
   },

   "columns": [
   {
    "className":      'details-control',
    "orderable":      false,
    "data":           "sno",
    "defaultContent": '',
    "width": "3%",
    "createdCell":  function (td, cellData, rowData, row, col) {
      $(td).attr('data_id', rowData.userid);

    },
  },

    // { "data": "name" , "width": "10%" },
    { "data": "title" , "width": "15%" },
    { "data": "mode_of_Training", "width": "8%" },
    // { "data": "training_type" , "width": "5%"},
    { "data": "training_for", "width": "15%"},
    { "data": "duration_of_training" , "width": "3%"},
    { "data": "start_date", "width": "10%" },
    { "data": "end_date" , "width": "10%"},
    { "data": "participation_training" , "width": "3%"}



    ],
    "order": [[0, 'asc']]

  });

  $('.domainusertable tbody').off().on('click', 'td.details-control', function () {
    // debugger;
    var tr = $(this).closest('tr');
    var row = table.row(tr);
    var userid=$(this).attr("data_id");
    if (row.child.isShown()) {
      row.child.hide();
      tr.removeClass('shown');
    } else {
      trainingsdetails(row.child,userid);
      tr.addClass('shown');
    }
  });
  $(".domainwisetrngs").modal('show');
  $("#domainwisecategory").html(this.name);
  $("#total").html('Total classroom Trainings - '+this.y+'');
  function trainingsdetails(callback,userid) {
    // debugger;
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/traineduser_subdetails_total_trainings";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
      data:{ userid:userid,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        var thead = '',  tbody = '';

        thead += '<tr><th class="text-center" style="width:10%">S.No.</th><th style="width:25%">ELearning Courses</th><th style="width:25%">Domain</th><tr>';

        if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td style="text-align:center;">' + d.sno + '</td><td style="text-align:left;">' + d.title + '</td><td style="text-align:left;">'+d.domain_name +' </td></tr>';

          });
        }else{
          tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
        }
        var tab='<table style="width:60%" class="table table-hover nowrap table-bordered table-striped2 no-footer">' + thead + tbody + '</table>';
        var thead = '',  tbody = '';

        thead += '<tr><th colspan="5" style="text-align:center">Classroom Training Details</th></tr><tr><th>S.No.</th><th>Elearning Courses</th><th>Domain</th><th>Training Type</th><th>Duration</th><tr>';
        if(data.data1.length>0){

          $.each(data.data1, function (i, d) {
            tbody += '<tr><td class="text-center">' + d.tsno + '</td><td style="text-align:left">' + d.ttitle + '</td><td style="text-align:left">' + d.domain + '</td><td style="text-align:left">' + d.training_for + '</td><td>' + d.tduration + '</td></tr>';

          });
        }else{
          tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
        }
        var tab1='<table style="width:80%" class="table table-hover nowrap table-bordered table-striped2 no-footer">' + thead + tbody + '</table>';

        callback($(tab+''+tab1)).show();

            // callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
  }
}
}
}
},

data: [
<?= $domainwisetrngchart ?>
]
}]
});

// 4 State Wise Classroom Trainings Conducted

Highcharts.chart('container2', {
  chart: {
    plotBackgroundColor: null,
    plotBorderWidth: null,
    plotShadow: false,
    type: 'pie'
  },
  title: {
    text: 'State Wise Classroom Trainings Conducted',
    style: {
     color: 'blue',

   }
 },
 credits: {
  enabled: false
},
tooltip: {
  pointFormat: '<b>{point.percentage:.1f}%</b>'
},
accessibility: {
  point: {
    valueSuffix: '%'
  }
},
colors:colors,
plotOptions: {
  pie: {
    size:'80%',
    allowPointSelect: true,
    cursor: 'pointer',
    hoverOffset: 120,
    dataLabels: {
      enabled: true,
      format: '<b>{point.name}</b><br/>({point.y})'
    }
  }

},
series: [{
  name: 'Trainings',
  colorByPoint: true,

  point:{
    events:{
      click: function (event) {
// alert(this.name);
// debugger;
console.log(this);
// alert(this.y);
var selectedItem = this.name;
if (selectedItem) {

  var d = new Date();
  var month = d.getMonth()+1;
  var day = d.getDate();
  var output = ((''+day).length<2 ? '0' : '') + day + '-' +
  ((''+month).length<2 ? '0' : '') + month + '-' +
  d.getFullYear();

  var from_date = $('#from_date').val();
  var fdate = '01-01-2021';
  var tdate = output;
  var to_date = $('#to_date').val();
  if((from_date = $('#from_date').val()) != ''){
    $("#period4").html('Period : '+from_date+' To  '+to_date+'');
  }else{
    $("#period4").html('Period : '+fdate+' To  '+tdate+'');

  }

  var topping = this.name;
  //  alert('The user selected ' + topping);
  var APP_URL = {!! json_encode(url('/')) !!};
  var url_route = APP_URL+"/user/traineduserdetails-state-trainings";
  $('.statedomainwise').DataTable().clear().destroy();
  var table = $('.statedomainwise').DataTable( {
    "scrollX": true,
    "scrollY": 300,
    "processing": true,
    "language": {
        // "processing": '<h3><b>Processing...</b></h3>'
        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'

      },
      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
      buttons: [
      {
        extend: 'pdfHtml5',
        footer: false,
        orientation : 'portrait',
        pageSize : 'LEGAL',
        exportOptions: {
         columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
       },
       customize: function(doc) {
        doc.defaultStyle.alignment = 'center';
        doc.styles.tableHeader.alignment = 'center';

      }

    },
    {
      extend: 'csv',
      footer: false

    },
    {
      extend: 'excel',
      footer: false
    }
    ],
    "ajax":{
     "url": url_route,
     "dataType": "json",
     "type": "POST",
     "data":{ domain:topping,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
   },

   "columns": [
   {
    "className":      'details-control',
    "orderable":      false,
    "data":           "sno",
    "defaultContent": '',
    "width": "3%",
    "createdCell":  function (td, cellData, rowData, row, col) {
      $(td).attr('data_id', rowData.userid);

    },
  },
  { "data": "name" , "width": "10%" },
  { "data": "title" , "width": "15%" },
  { "data": "mode_of_Training", "width": "8%" },
    // { "data": "training_type" , "width": "5%"},
    { "data": "training_for", "width": "20%"},
    { "data": "duration_of_training" , "width": "3%"},
    { "data": "start_date", "width": "15%" },
    { "data": "end_date" , "width": "15%"},
    { "data": "participation_training" , "width": "4%"}

    ],
    "order": [[0, 'asc']]

  });

  $('.statedomainwise tbody').off().on('click', 'td.details-control', function () {
    // debugger;
    var tr = $(this).closest('tr');
    var row = table.row(tr);
    var userid=$(this).attr("data_id");
    if (row.child.isShown()) {
      row.child.hide();
      tr.removeClass('shown');
    } else {
      trainingsdetails(row.child,userid);
      tr.addClass('shown');
    }
  });
  $(".statewisetrngs").modal('show');
  $("#statewisecategory").html(this.name);
  $("#total_training").html('Total Classroom Trainings - '+this.y+'');
  function trainingsdetails(callback,userid) {
    // debugger;
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/traineduser_subdetails_total_trainings";
    $.ajax({
      url:url_route,
      dataType: "json",
      type: "POST",
      data:{ userid:userid,_token:"{{csrf_token()}}" },
      complete: function (response) {
        var data = JSON.parse(response.responseText);
        var thead = '',  tbody = '';

        thead += '<tr><th class="text-center" style="width:10%">S.No.</th><th style="width:25%">ELearning Courses</th><th style="width:25%">Domain</th><tr>';

        if(data.recordsTotal>0){
          $.each(data.data, function (i, d) {
            tbody += '<tr><td style="text-align:center;">' + d.sno + '</td><td style="text-align:left;">' + d.title + '</td><td style="text-align:left;">'+d.domain_name +' </td></tr>';

          });
        }else{
          tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
        }
        var tab='<table style="width:60%" class="table table-hover nowrap table-bordered table-striped2 no-footer">' + thead + tbody + '</table>';
        var thead = '',  tbody = '';

        thead += '<tr><th colspan="5" style="text-align:center">Classroom Training Details</th></tr><tr><th>S.No.</th><th>Elearning Courses</th><th>Domain</th><th>Training Type</th><th>Duration</th><tr>';
        if(data.data1.length>0){

          $.each(data.data1, function (i, d) {
            tbody += '<tr><td class="text-center">' + d.tsno + '</td><td style="text-align:left">' + d.ttitle + '</td><td style="text-align:left">' + d.domain + '</td><td style="text-align:left">' + d.training_for + '</td><td>' + d.tduration + '</td></tr>';

          });
        }else{
          tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
        }
        var tab1='<table style="width:80%" class="table table-hover nowrap table-bordered table-striped2 no-footer">' + thead + tbody + '</table>';

        callback($(tab+''+tab1)).show();

            // callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();
          },
          error: function () {
            $('#output').html('Bummer: there was an error!');
          }
        });
  }
}
}
}
},

data: [
<?= $graphdatahighchart1 ?>
]
}]
});

// 5 Doomain Wise Participation in Both eLearning and Classroom Trainings
var colors = ["#3366cc","#dc3912","#ff9900","#109618","#990099","#0099c6","#dd4477","#66aa00","#b82e2e","#316395",
"#994499","#22aa99","#aaaa11","#6633cc","#e67300","#8b0707","#651067","#329262","#5574a6","#3b3eac","#b77322",
"#16d620","#b91383","#f4359e","#9c5935","#a9c413","#2a778d","#668d1c","#bea413","#0c5922","#743411"];
Highcharts.chart('container3', {
  chart: {
    plotBackgroundColor: null,
    plotBorderWidth: null,
    plotShadow: false,
    type: 'pie'
  },
  title: {
    text: 'Domain Wise Participation in Both eLearning and Classroom Trainings',
    style: {
     color: 'blue',

   }
 },
 credits: {
  enabled: false
},
tooltip: {
  pointFormat: '{series.cat_name}: <b>{point.percentage:.1f}%</b>'
},
accessibility: {
  point: {
    valueSuffix: '%'
  }
},
colors:colors,
plotOptions: {
  pie: {
    size:'80%',
    allowPointSelect: true,
    cursor: 'pointer',
    hoverOffset: 120,
    dataLabels: {
      enabled: true,
      format: '<b>{point.name}</b><br/>({point.y})'
    }
  }

},
series: [{
  name: 'officers',
  colorByPoint: true,
  point:{

    events:{
      click: function (event) {
        var selectedItem = this.name;
          // console.log(selectedItem);
          if (selectedItem) {
            var d = new Date();
            var month = d.getMonth()+1;
            var day = d.getDate();
            var output = ((''+day).length<2 ? '0' : '') + day + '-' +
            ((''+month).length<2 ? '0' : '') + month + '-' +
            d.getFullYear();

            var fdate = '01-01-2021';
            var tdate = output;

            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();

            if((from_date = $('#from_date').val()) != ''){
              $("#period5").html('Period : '+from_date+' To  '+to_date+'');
            }else{
              $("#period5").html('Period : '+fdate+' To  '+tdate+'');

            }
            // $("#period5").html('Total Users - '+this.y+'');
            var topping = this.name;
            var APP_URL = {!! json_encode(url('/')) !!};
            var url_route = APP_URL+"/user/traineduserdetail_both_elearning_and_classroom";
            $('.both_trainedusertable').DataTable().clear().destroy();
            var table = $('.both_trainedusertable').DataTable({
              "scrollX": true,
              "scrollY": 300,
              "processing": true,
              "language": {
                  // "processing": '<h3><b>Processing...</b></h3>'
                  "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'

                },
                lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
                dom: 'lBfrtip',
                buttons: [
                {
                  extend: 'pdfHtml5',
                  orientation : 'portrait',
                  pageSize : 'LEGAL',
                  exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6]
                  },
                  customize: function(doc) {
                    doc.defaultStyle.alignment = 'center';
                    doc.styles.tableHeader.alignment = 'center';

                  }


                },
                {
                  extend: 'csv',
                  footer: false

                },
                {
                  extend: 'excel',
                  footer: false
                }
                ],
                "ajax":{
                 "url": url_route,
                 "dataType": "json",
                 "type": "POST",
                 "data":{ domain:topping,from_date:from_date,to_date:to_date,_token:"{{csrf_token()}}" }
               },

               "columns": [
               {
                "className": 'details-control',
                "orderable": false,
                "data":    "sno",
                "defaultContent": '',
                "width": "3%",
                "createdCell":  function (td, cellData, rowData, row, col) {
                  $(td).attr('data_id', rowData.userid);

                },
              },

              { "data": "name" , "width":"10%" },
              { "data": "email" , "width":"10%" },
              { "data": "designation" , "width":"10%" },
              { "data": "hod_name" , "width":"15%" },
              { "data": "state" , "width":"10%" },
              { "data": "office_name" , "width":"15%" },
              // { "data": "trngtot" ,"width":"3%" },
              // { "data": "course_count" ,"width":"3%" }



              ],
              "order": [[0, 'asc']]

            });

            $('.both_trainedusertable tbody').off().on('click', 'td.details-control', function () {
              // debugger;
              var tr = $(this).closest('tr');
              var row = table.row(tr);
              var userid=$(this).attr("data_id");
              if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
              }else {
                trainingsdetails(row.child,userid);
                tr.addClass('shown');
              }
            });
            $(".both_training").modal('show');
            $("#both_category").html('Domain - '+this.name+'');
            $("#both_cat_total").html('Total Users - '+this.y+'');
            // $("#cat_total").html('Total Participations - '+this.y+'');
            function trainingsdetails(callback,userid) {
              // debugger;
              var APP_URL = {!! json_encode(url('/')) !!};
              var url_route = APP_URL+"/user/traineduser_subdetails";
              $.ajax({
                url:url_route,
                dataType: "json",
                type: "POST",
                data:{ userid:userid,_token:"{{csrf_token()}}" },
                complete: function (response) {
                  var data = JSON.parse(response.responseText);
                  var thead = '',  tbody = '';

                  thead += '<tr><th class="text-center" style="width:10%">S.No.</th><th style="width:25%">ELearning Courses</th><th style="width:25%">Domain</th><tr>';

                  if(data.recordsTotal>0){
                    $.each(data.data, function (i, d) {
                      tbody += '<tr><td style="text-align:center;">' + d.sno + '</td><td style="text-align:left;">' + d.title + '</td><td style="text-align:left;">'+d.domain_name +' </td></tr>';

                    });
                  }else{
                    tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
                  }
                  var tab='<table style="width:60%" class="table table-hover nowrap table-bordered table-striped2 no-footer">' + thead + tbody + '</table>';
                  var thead = '',  tbody = '';

                  thead += '<tr><th colspan="5" style="text-align:center">Classroom Training Details</th></tr><tr><th>S.No.</th><th>Elearning Courses</th><th>Domain</th><th>Training Type</th><th>Duration</th><tr>';
                  if(data.data1.length>0){

                    $.each(data.data1, function (i, d) {
                      tbody += '<tr><td class="text-center">' + d.tsno + '</td><td style="text-align:left">' + d.ttitle + '</td><td style="text-align:left">' + d.domain + '</td><td style="text-align:left">' + d.training_for + '</td><td>' + d.tduration + '</td></tr>';

                    });
                  }else{
                    tbody += '<tr><td colspan="5" style="text-align:center;">No Record Found</td></tr>';
                  }
                  var tab1='<table style="width:80%" class="table table-hover nowrap table-bordered table-striped2 no-footer">' + thead + tbody + '</table>';

                  callback($(tab+''+tab1)).show();
                    // callback($('<table class="table table-hover table-bordered table-striped no-footer dataTable table2">' + thead + tbody + '</table>')).show();
                  },
                  error: function () {
                    $('#output').html('Bummer: there was an error!');
                  }
                });
            }
          }
        }
      }

    },
    data: [
    <?= $facultydetailschart ?>
    ]
  }]
});

// 6  Domain wise resource persion 

// Highcharts.chart('container6', {
//   chart: {
//     plotBackgroundColor: null,
//     plotBorderWidth: null,
//     plotShadow: false,
//     type: 'pie'
//   },
//   title: {
//     text: 'Domain wise resource person',
//     style: {
//          color: 'blue',

//       }
//   },
//   credits: {
//         enabled: false
//     },
//   tooltip: {
//     pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
//   },
//   accessibility: {
//     point: {
//       valueSuffix: '%'
//     }
//   },
//   colors:colors,
//   plotOptions: {
//     pie: {
//       size:'80%',
//       allowPointSelect: true,
//       cursor: 'pointer',
//       hoverOffset: 120,
//       dataLabels: {
//         enabled: true,
//         format: '<b>{point.name}</b><br/> ({point.y} officers)'
//       }
//     }

//   },
//   series: [{
//     name: 'officers',
//     colorByPoint: true,
//     point:{

//     },
//     data: [
//       <?= $facultydetailschart ?>
//     ]
//   }]
// });


</script>
<script type="text/javascript">
  $(document).ready(function(){
    $(".headerToggle").click(function(){
      $(".headerBars").slideToggle();
      $("i", this).toggleClass("fa fa-bars fa fa-times");
    });
  });
  function showforgetForm(){
    $('#forgetForm').attr('style','display:block');
    $('#loginForm').attr('style','display:none');
  }
  function showloginForm(){
    $('#loginForm').attr('style','display:block');
    $('#forgetForm').attr('style','display:none');
  }
</script>

<!-- loader script  -->
<script type="text/javascript">

  jQuery(function($){
    // debugger
    $(document).ajaxSend(function() {
      $("#overlay").fadeIn(100); 
    });
    
    $('.graph_static').click(function(){
      $.ajax({
        type: 'GET',
        success: function(data){
          console.log(data);
        }
      }).done(function() {
        setTimeout(function(){
          $("#overlay").fadeOut(100);
        },100);
      });
    }); 
  });
</script>
<!-- loader script end  -->


@endsection
