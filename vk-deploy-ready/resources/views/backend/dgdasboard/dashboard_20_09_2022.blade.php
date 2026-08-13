@extends('backend.layouts.app')
@section('title', 'Dashboard'.' | '.app_name())

@section('content')
<style>
  .CustomModal div.dataTables_filter, .Alert-Dash div.dataTables_filter, .most-engagement-dash div.dataTables_filter {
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
    /*background: url("{{asset('img/details_open.png')}}") no-repeat center center;*/
    cursor: pointer;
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

/* slices: {  1: {offset: 0.2},
                    2: {offset: 0.3},
                    4: {offset: 0.4},
                    5: {offset: 0.5},
          }, */

        </style>

        <html>
        <head>
          <script src="https://code.highcharts.com/highcharts.js"></script>
          <script src="https://code.highcharts.com/modules/exporting.js"></script>
          <script src="https://code.highcharts.com/modules/export-data.js"></script>
          <script src="https://code.highcharts.com/modules/accessibility.js"></script>







        </head>
        <body>
          <div class="card">
            <div class="card-body">
              <div class="row"> 
               <div class="col-6">
                <figure class="highcharts-figure">
                  <div id="container"></div>
                  <p class="highcharts-description">
                  </p>
                </figure>
              </div>
              <div class="col-6">
                <figure class="highcharts-figure">
                  <!-- <div id="container1"></div> -->
                  <div id="container5"></div>
                  <p class="highcharts-description">

                  </p>
                </figure>
              </div>
            </div>

            <div class="row" style="margin-top:100px"> 
             <div class="col-6">
              <figure class="highcharts-figure">
                <div id="container4"></div>
                <p class="highcharts-description">
                </p>
              </figure>
            </div>
            <div class="col-6">
              <figure class="highcharts-figure">
                <div id="container2"></div>
                <p class="highcharts-description">

                </p>
              </figure>
            </div>
          </div>

          <div class="row" style="margin-top:100px"> 
       <!-- <div class="col-6">
          <figure class="highcharts-figure">
  <div id="container2"></d iv>
  <p class="highcharts-description">
  </p>
</figure>
</div> -->
<div class="col-6">
  <figure class="highcharts-figure">
    <div id="container3"></div>
    <p class="highcharts-description">

    </p>
  </figure>
</div>
<div class="col-6">
  <figure class="highcharts-figure">
    <div id="container5"></div>
    <p class="highcharts-description">

    </p>
  </figure>
</div>
</div>

</div>

  <!-- <div class="col-12">
    <div id="piechart1" style="width: 1200px; height: 600px;">
  </div>
</div> -->


</div>
</div>
</div>

<div class="modal CustomModal trainedusersmodal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">

        <h4 class="modal-title"><div id="webinar"></div><span id="">Trained Users Details</span><span id="category">Trained Users Details</span></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>


      <div class="container">



      </div>

      <div class="modal-body">
        <div class="col md-12">
          <table class="table table-hover nowrap table-bordered table-striped CustomDataTable trainedusertable" >
            <thead>
              <tr>
                <th></th>

                <th>Name</th>

                <th>Email</th>
                <th>Designation</th>
                <th>HOD Name</th>
                <th>State</th>
                <th >Division/<br>State Centre<br>/District</th>
                <th>Total Classroom<br>Training Attended</th>
                <th>Total Elearning<br>Courses Completed</th>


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
  var colors = ["#7cb5ec", "#434348", "#90ed7d", "#f7a35c", "#8085e9", "#f15c80", "#e4d354", "#2b908f", "#f45b5b", "#91e8e1","#2f7ed8", "#0d233a", "#8bbc21", "#910000", "#1aadce",
  "#492970", "#f28f43", "#77a1e5", "#c42525", "#a6c96a","#3366cc","#dc3912","#ff9900","#109618","#990099","#0099c6","#dd4477","#66aa00","#b82e2e","#316395",
  "#994499","#22aa99","#aaaa11","#6633cc","#e67300","#8b0707","#651067","#329262","#5574a6","#3b3eac","#b77322",
  "#16d620","#b91383","#f4359e","#9c5935","#a9c413","#2a778d","#668d1c","#bea413","#0c5922","#743411"];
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
      size:'70%',
      allowPointSelect: true,
      cursor: 'pointer',
      hoverOffset: 120,
      dataLabels: {
        enabled: true,
        format: "<b>{point.name}</b><br>({point.y} Officers)"
        // format: '<b>{point.name}</b>: {point.percentage:.1f} %'
      }
    }

  },
  series: [{
    name: '',
    colorByPoint: true,
    point:{
      events:{
        click: function (event) {
// alert(this.name);
var selectedItem = this.name;
if (selectedItem) {
  var topping = this.name;
  //  alert('The user selected ' + topping);
  var APP_URL = {!! json_encode(url('/')) !!};
  var url_route = APP_URL+"/user/traineduserdetails";
  $('.trainedusertable').DataTable().clear().destroy();
  var table = $('.trainedusertable').DataTable( {
    "scrollX": true,
    "processing": true,
    "language": {
        // "processing": '<h3><b>Processing...</b></h3>'
        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'

      },
      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
      buttons: [
      'excel', 'pdf'
      ],
      "ajax":{
       "url": url_route,
       "dataType": "json",
       "type": "POST",
       "data":{ domain:topping,_token:"{{csrf_token()}}" }
     },

     "columns": [
     {
      "className":      'details-control',
      "orderable":      false,
      "data":           "sno",
      "defaultContent": '',
      "width": "10%",
      "createdCell":  function (td, cellData, rowData, row, col) {
        $(td).attr('data_id', rowData.userid);

      },
    },

    { "data": "name" },
    { "data": "email" },
    { "data": "designation" },
    { "data": "hod_name"},
    { "data": "state" },
    { "data": "office_name" },
    { "data": "trngtot" },
    { "data": "course_count" }



    ],
    "order": [[0, 'asc']]

  });

  $('.trainedusertable tbody').off().on('click', 'td.details-control', function () {
    debugger;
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
  $(".trainedusersmodal").modal('show');
  $("#category").html(this.name)
  function trainingsdetails(callback,userid) {
    debugger;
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
} ,   
data: [
<?= $graphdatahighchart ?>
]
}]
});

var colors = ["#3366cc","#dc3912","#ff9900","#109618","#990099","#0099c6","#dd4477","#66aa00","#b82e2e","#316395",
"#994499","#22aa99","#aaaa11","#6633cc","#e67300","#8b0707","#651067","#329262","#5574a6","#3b3eac","#b77322",
"#16d620","#b91383","#f4359e","#9c5935","#a9c413","#2a778d","#668d1c","#bea413","#0c5922","#743411"];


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
    size:'70%',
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

  name: '',
  colorByPoint: true,
  point:{
    events:{
      click: function (event) {
// alert(this.name);
var selectedItem = this.name;
if (selectedItem) {
  var topping = this.name;
  //  alert('The user selected ' + topping);
  var APP_URL = {!! json_encode(url('/')) !!};
  var url_route = APP_URL+"/user/traineduserdetails-elearning";
  $('.trainedusertable').DataTable().clear().destroy();
  var table = $('.trainedusertable').DataTable( {
    "scrollX": true,
    "processing": true,
    "language": {
        // "processing": '<h3><b>Processing...</b></h3>'
        "processing": '<i class="fa fa-spinner fa-pulse fa-10x fa-fw" style="font-size:100px;color:rgb(245, 75, 75);"></i>'

      },
      lengthMenu: [[10,25,50,100, -1], [10,25,50,100, "All"]],
      dom: 'lBfrtip',
      buttons: [
      'excel', 'pdf'
      ],
      "ajax":{
       "url": url_route,
       "dataType": "json",
       "type": "POST",
       "data":{ domain:topping,_token:"{{csrf_token()}}" }
     },

     "columns": [
     {
      "className":      'details-control',
      "orderable":      false,
      "data":           null,
      "defaultContent": '',
      "width": "10%",
      "createdCell":  function (td, cellData, rowData, row, col) {
        $(td).attr('data_id', rowData.userid);

      },
    },

    { "data": "name" },
    { "data": "email" },
    { "data": "designation" },
    { "data": "hod_name"},
    { "data": "state" },
    { "data": "office_name" },
    { "data": "trngtot" },
    { "data": "course_count" }



    ],
    "order": [[0, 'asc']]

  });

  $('.trainedusertable tbody').off().on('click', 'td.details-control', function () {
    debugger;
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
  $(".trainedusersmodal").modal('show');
  function trainingsdetails(callback,userid) {
    debugger;
    var APP_URL = {!! json_encode(url('/')) !!};
    var url_route = APP_URL+"/user/traineduser_subdetails_elearning";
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
} ,   
data: [
<?= $graphdatahighchart ?>
]

}]
});          

// Highcharts.chart('container3', {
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
//     data: [
//       <?= $facultydetailschart ?>
//     ]
//   }]
// });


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
  pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
},
accessibility: {
  point: {
    valueSuffix: '%'
  }
},
colors:colors,
plotOptions: {
  pie: {
    allowPointSelect: true,
    cursor: 'pointer',
    hoverOffset: 120,
    dataLabels: {
      enabled: true,
      format: '<b>{point.name}</b><br/> ({point.y} Trainings)'
    }
  }

},
series: [{
  name: 'Trainings',
  colorByPoint: true,
  data: [
  <?= $graphdatahighchart1 ?>
  ]
}]
});

// Highcharts.chart('container1', {
//   chart: {
//     plotBackgroundColor: null,
//     plotBorderWidth: null,
//     plotShadow: false,
//     type: 'pie'
//   },
//   title: {
//     text: 'Domain wise participation in online training',
//     style: {
//          color: 'blue',

//       }

//   },
//   credits: {
//         enabled: false
//     },
//   tooltip: {
//     pointFormat: '<b>{point.y} officers</b>'
//   },
//   accessibility: {
//     point: {
//       valueSuffix: '%'
//     }
//   },
//   colors:colors,
//   plotOptions: {
//     pie: {
//       allowPointSelect: true,
//       cursor: 'pointer',
//       hoverOffset: 120,
//       dataLabels: {
//         enabled: true,
//         format: '<b>{point.name}</b><br/> ({point.y} Officers)'
//       }
//     }

//   },
//   series: [{
//     name: 'officers',
//     colorByPoint: true,
//     data: [
//      
//     ]
//   }]
// });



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
  pointFormat: '<b>{point.y} Trainings</b>'
},
accessibility: {
  point: {
    valueSuffix: '%'
  }
},
colors:colors,
plotOptions: {
  pie: {
    size:'70%',
    allowPointSelect: true,
    cursor: 'pointer',
    hoverOffset: 120,
    dataLabels: {
      enabled: true,
      format: '<b>{point.name}</b><br/>( {point.y} Trainings)'
    }
  }

},
series: [{
  name: 'Trainings',
  colorByPoint: true,
  data: [
  <?= $domainwisetrngchart ?>
  ]
}]
});


</script>
@endsection
