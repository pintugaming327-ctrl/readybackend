@extends('frontend.layouts.app'.config('theme_layout'))
@section('title', 'Training Calendar | '. app_name() )
@push('after-styles')
@endpush
@section('content')
 <link rel="stylesheet" href="{{asset('new_calendar/cdn_jsdelivr_net_npm_bootstrap@4_6_2_dist_css_bootstrap_min.css')}}">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="{{asset('new_calendar/cdn_datatables_net_1_13_6_css_jquery_dataTables_min.css')}}">
  <!-- DataTables Buttons CSS -->
  <link rel="stylesheet" href="{{asset('new_calendar/cdn_datatables_net_buttons_2_4_2_css_buttons_dataTables_min.css')}}">
  <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
	  <title>Training Calendar</title>
	  <style type="text/css">
		.center {
			position: fixed;
			width: 100px;
			height: 50px;
			top: 32%;
			left: 10%;
			margin-left: -120px;
			margin-top: -25px;
			
		}
		.center1 {
			position: fixed;
			width: 100px;
			height: 50px;
			top: 36%;
			left: 50%;
			margin-left: -120px;
			margin-top: -25px;
			
		}
		.centerDiv {
			margin: 0 auto;
			border: solid 1px black;
			position: absolute;
			left: 0%;
			top: 0%;
			background-color: gray;
			z-index: 100;
			height: 3500px;
			margin-top: -200px;
			width: 4000px;
			margin-left: -300px;
			margin-bottom: -300px;
			
		}

		#newpost {
		display: none;
		}
	
		.form-control:focus, .form-select:focus {
			color: #212529;
			background-color: #fff;
			border-color: #da2d29;
			outline: 0;
			box-shadow: 0 0 0 1px #da2d29;
		}
		.table thead th, .tableheader {
			background-color: #da2d29;
		}
		.calendar {
			font-family: Arial, sans-serif;
			border-collapse: collapse;
			width: 39rem;
			height: 35rem;
			background: aliceblue;
		}
		
		
		.calendar th, .calendar td {
			padding: 8px;
			border: 1px solid #ddd;
			text-align: center;
			position: relative;
			min-width: 5rem;
		}
		
		.calendar th {
			background-color: #da2d29;
			color: white;
		}
		.calendar td {
			cursor: pointer;
		}
		.calendar td:hover {
			background-color: #f0f0f0;
		}
		.icon-btn {
			background: none;
			border: none;
			cursor: pointer;
		}
		.current-date {
			background-color: #ffffff;
			font-weight: 700;
		}
		.event-title {
			position: absolute;
			bottom: -13px;
			left: 50%;
			transform: translate(-50%, -50%);
			background-color: #3d84c6;
			color: white;
			padding: 2px 0px;
			border-radius: 3px;
			white-space: nowrap;
			width: 76%;
			height: 30%;
			transition: transform 0.3s;
			display: flex;
			justify-content: center;
			align-items: center;
		}
		.event-title:hover {
			transform: translate(-50%, -50%) scale(1.1);
		}
		.year-month {
			display: ruby;
			justify-content: space-between;
		}
		.calendar-container {
			width: 39rem;
		}
		.indicator {
			text-align: center;
			margin-block: 10px;
			font-size: 1.2rem;
		}
		.trainingPublishedSpan {
			display: inline-block;
			width: 25px;
			height: 25px;
			background: #3d84c6;
			border-radius: 2px;
			font-size: 1.2rem;
			position: relative;
			top: 5px;
			right: 3px;
			border-radius: 50%;
		}
		.icon-btn {
			background: #77aa9d;
			color: white;
			margin-inline: 10px;
			padding: 0px 20px;
		}
		.dt-button{
			padding: 0.5rem 2rem;
			border: none;
			background: #2e83a0;
			color: white;
			border-radius: 4px;
			position: relative;
			top: 2rem;
		}
		.form-group{
			margin-bottom : 0;
		}
		.active-date{
			background: #ceefff;
		}
		.onlineForm{
			color: #da2d29;
			font-weight: 600;
			transition: transform 0.3s;
		}
		.onlineForm:hover{
			transform: translate scale(1.3);
		}
		#totalTrainingCount{
			color: #3d84c6;
			font-size: 1.5rem;
			font-weight: 800;
		}
		@keyframes spin {
			100% {
			transform: rotate(360deg);
			}
		}
		.qr-code{
			display: block;
			margin-top: 10px;
			width: 3rem;
			cursor : pointer;
		}
		h3, .h3 {
            font-size: 20px;
        }
		h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
			font-weight: 500;
			line-height: 0.5;
			font-size: 16px;
        }
		div.dt-buttons {
			margin-top: -30px;
		}
		div.dt-buttons>.dt-button, div.dt-buttons>div.dt-button-split .dt-button {
			background-color: #60686f !important;
		   color: white !important;
		}
		div.dt-buttons {
            float: right !important;
        }
		.dataTables_filter {
			text-align: center !important;
			float: none !important;
		}
		/* input[type=search] {
			width: 200px !important;
		} */
		.dataTables_wrapper .dataTables_paginate .paginate_button{
           background-color: #da2d29 !important;
        }
		#DataTables_Table_0_paginate{
			color: #fff !important;
		}
		#DataTables_Table_0_previous{
			color: #fff !important;
		}

		#DataTables_Table_0_next{
			color: #fff !important;
		}
		#DataTables_Table_0_processing{
            margin-top: 10px !important;
		}
	canvas {
        display: inline !important;
    }
	.modal-header {
		background-image: none !important;
		background-color: #da2d29 !important;	
	}
	.modal-title{
        color: white !important;
	}
	.cross{
		color: white !important;
	}

	@media (min-width: 601px) {
		.table-responsive {
			overflow-x: hidden !important;
		}
	}
	@media (max-width: 600px) {
		.row {
            display: contents !important;

        }
		#backButtonContainer{
			display: none !important;
		}
	}
	html{
		overflow-x: hidden !important;
	}
	footer{
		overflow-x: hidden !important;
	}

	.row.justify-content-center{
		display: block;
		margin-right: 0;
		margin-left: 0;
	}
	.calendar th, .calendar td {
		font-size: 22px;
	}

	.calendar {
		width: 70rem;
		height: 35rem;
	}
	.indicator {
		text-align: justify;
		margin-left: 4px;
	}
	.current-date {
		color: white;
		background-color: #da2d29;
	}

	.event-title {
		font-size: 12px;
		bottom: -10px;
		left: 41%;
		padding: 0px 0px;
		width: 80%;
		height: 26%;
	}
	.training-Published {
		font-weight: 700;
		font-size: 20px;
	}

	@media (max-width: 767px) {
    
		.calendar {
			width: 35rem;
			height: 25rem;
		}

		.event-title {
			font-size: 12px;
			bottom: -10px;
			left: 41%;
			padding: 0px 0px;
			/* border-radius: 50%; */
			width: 80%;
			height: 26%;
		}
		.training-Published {
			font-size: 15px;
		}
		#totalTrainingCount {
			font-size: 1.2rem;
			font-weight: 800;
		}

		.trainingPublishedSpan {
			width: 20px;
			height: 20px;
			border-radius: 50px;
			font-size: 1.2rem;
			position: relative;
			top: 4px;
		}
		.year-month {
			display: block;
		}

		.form-control {
			display: block;
			width: 43%;
			padding: .375rem .75rem;
		}
	}

	h1.card-title {
		font-size: 25px;
	}
	.card-title {
		margin-bottom: 0;
	}
	input[type=search]{
		background-color: white !important;
		background-image: none !important;
		color: black;
		width: 245px !important;
    }
	label {
        display: block !important;
    }
	.form-control {
		border-radius: 0px !important;
	}
	.select2 .selection .select2-selection {
        height: calc(2.25rem + 0px) !important;
	}
	.select2 .selection .select2-selection .select2-selection__rendered {
		line-height: 18px !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__arrow b {
		margin-top: -7px;
	}
	.form-control:focus{
	   border-color: none !important;
       box-shadow: none !important;
    }
	th.duration.sorting {
		width: 180px !important;
	}
	th.lastnominne.sorting {
		width: 80px !important;
	}
	th.prerequisite.sorting{
		width: 150px !important;
	}
	th.sr-no.sorting_disabled.sorting_asc {
		width: 10px !important;
	}
	td.sr-no.sorting_1 {
		text-align: center;
	}
	td.flyer {
		text-align: center;
	}
	.nav-tabs .nav-link.active {
		background-color: #da2d29; /* your desired color */
		color: white; /* change text color for contrast */
	}

	input.select2-search__field {
		width: 100% !important;		
	}
	ul#myTab {
		cursor: pointer;
	}

	select.form-control:disabled {
  -webkit-appearance: none;  /* Safari and Chrome */
  -moz-appearance: none;     /* Firefox */
  appearance: none;
  background: transparent;   /* Remove background */
  cursor: default;           /* Show default cursor */
  color: #555;               /* Optional: grey text */
  border: 1px solid #ccc;    /* Optional: keep border */
  padding-right: 10px;       /* Adjust padding */
  pointer-events: none;      /* Prevent interaction */
}


  </style>

<section class="breadcrumb-area">
    <div class="inner_home_icon">
        <a href="{{url('/')}}">
            <i class="fa fa-home"></i>
        </a>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-content">
                    <h2 class="breadcrumb__title">Training Programs</h2>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Inner Page Content -->
<section class="container-fluid">
    {{-- <div class="container"> --}}
        <div class="row">
			<div class="card-body">
				<div class="float-right">
					<button type="button" id="show-calendar" class="btn btn-info"><i class="fa fa-calendar" aria-hidden="true"></i></i> Calendar</button>
				</div>
				<div class="container">

					<div class="row tab-c" style="margin-left: 35%;margin-bottom: 5%;">
						<ul class="nav nav-tabs" id="myTab">
							<li class="nav-item">
								<a class="nav-link tab-bar active" value="0">All</a>
							</li>
							<li class="nav-item">
								<a class="nav-link tab-bar"  value="1">Upcoming</a>
							</li>
							<li class="nav-item">
								<a class="nav-link tab-bar" value="2">Completed</a>
							</li>
						</ul>
					</div>

					<div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<label for="year" class="form-label">Select Year:</label>
								<select id="year" class="form-control" >
								</select>
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								<label for="month" class="form-label">Select Month:</label>
								<select id="month"  class="form-control select2">
									<option value="">All</option>
									<option value="3">April</option>
									<option value='4'>May</option>
									<option value="5">June</option>
									<option value="6">July</option>
									<option value="7">August</option>
									<option value="8">September</option>
									<option value="9">October</option>
									<option value="10">November</option>
									<option value="11">December</option>
									<option value="0">January</option>
									<option value="1">February</option>
									<option value="2">March</option>
								</select>
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group" id="venuContainer">
							<label for="venue"  class="form-label">Select Venue:</label>
							<select id="venue" class="form-control select2"> 
								<option></option>
								<option value="*">All</option>
								@foreach($getVenue as $getVenues)
									<option value="{{ $getVenues->id }}">{{ $getVenues->address }}</option>
								@endforeach
							</select>
							</div>
						</div>
					</div>
					<br>
					<div class="">
						<div class="row justify-content-center">
							<div class="calendar-container">
								<div class="cal-data" style="display: none">
									<div class="indicator">
										<div class="training-Published">
											<span class="trainingPublishedSpan"></span> Number of Training Programs - <span id="totalTrainingCount"></span>
										</div>
									</div>
									<table id="calendar" class="calendar"></table>
								</div>	
							</div>	
						</div>
					</div>
				</div>

				<div class="mt-3 table-responsive">
					<table class="table table-bordered table-striped data-table">
						<thead style="color: white;">
							<tr>
								<th>S.No.</th>
								<th>Training name</th>
								<th>Flyer</th>
								<th>Venue</th>
								<th>Duration</th>
								<th>Last date of nomination </th>
								<th>Level of participants </th>
								<th>Prerequisite courses</th>
								<th>QR Code</th>
							</tr>
						</thead>
						<tbody>

						</tbody>
					</table>
				</div>
			</div>
        </div>
    {{-- </div> --}}
</section>
<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" role="dialog" aria-hidden="inert">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
         <h5 class="modal-title">QR Code</h5>
        <button type="button" class="close cross" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <canvas id="qrCanvas"  width="400" height="400" style="width:400px; height:400px;"></canvas>
        <br><hr>
        <button id="downloadQrBtn" class="btn btn-primary" disabled>Download QR Code</button>
      </div>
    </div>
  </div>
</div>

@include('frontend.layouts.partials.footer')
@endsection

@push('after-scripts')
    <!-- DataTables JS -->
    <script type="text/javascript" src="{{asset('new_calendar/cdn_datatables_net_1_13_6_js_jquery_dataTables_min.js')}}"></script> 
    <!-- DataTables Buttons JS -->
    <script type="text/javascript" src="{{asset('new_calendar/cdn_datatables_net_buttons_2_4_2_js_dataTables_buttons_min.js')}}"></script>
    <script type="text/javascript" src="{{asset('new_calendar/cdn_datatables_net_buttons_2_4_2_js_buttons_html5_min.js')}}"></script>
    <script type="text/javascript" src="{{asset('new_calendar/cdn_datatables_net_buttons_2.4.2_js_buttons_print_min.js')}}"></script>
    <!-- JSZip and pdfmake for Excel/PDF export -->
    <script type="text/javascript" src="{{asset('new_calendar/cdnjs_cloudflare_com_ajax_libs_jszip_3_10_1_jszip_min.js')}}"></script>
    <script type="text/javascript" src="{{asset('new_calendar/cdnjs_cloudflare_com_ajax_libs_pdfmake_0_2_7_pdfmake_min.js')}}"></script>
    <script type="text/javascript" src="{{asset('new_calendar/cdnjs_cloudflare_com_ajax_libs_pdfmake_0_2_7_vfs_fonts.js')}}"></script>
     <script type="text/javascript" src="{{asset('new_calendar/cdn_rawgit_com_davidshimjs_qrcodejs_gh-pages_qrcode_min.js')}}"></script>
    <script type="text/javascript" src="{{asset('new_calendar/cdn_jsdelivr_net_npm_qrious@4_0_2_dist_qrious_min.js')}}"></script>
    <!-- Bootstrap JS (must come after jQuery) -->
    <script type="text/javascript" src="{{asset('new_calendar/cdn_jsdelivr_net_npm_bootstrap@4_6_2_dist_js_bootstrap_bundle_min.js')}}"></script>
	<!-- SweetAlert2 -->
    <script type="text/javascript" src="{{asset('new_calendar/cdn_jsdelivr_net_npm_sweetalert2@11.js')}}"></script>
	<script src="{{asset('js/select2.full.min.js')}}" type="text/javascript"></script>
<script>
	$(document).ready(function () {

		var tabValue = $('.tab-bar.active').attr('value');

		$('#show-calendar').click(function() {
			$('.cal-data').toggle();
			if ($('.cal-data').is(':visible')) {
				$(this).html('<i class="fa fa-calendar" aria-hidden="true"></i> Hide Calendar');
			} else {
				$(this).html('<i class="fa fa-calendar" aria-hidden="true"></i> Calendar');
			}
		});

		 // Select all nav-link elements inside #myTab
			const tabs = document.querySelectorAll('#myTab .nav-link');

			tabs.forEach(tab => {
				tab.addEventListener('click', function(e) {
				e.preventDefault(); // prevent default link behavior

				// Remove active class from all tabs
				tabs.forEach(t => t.classList.remove('active'));

				// Add active class to clicked tab
				this.classList.add('active');
				});
				$('#venue').val('*').trigger('change');
			});


		$('#venue').select2({
			placeholder: 'Select Venue',
			allowClear: true
		});

				const select = document.getElementById("year");

const today = new Date();
const currentYear = today.getFullYear();
const currentMonth = today.getMonth(); // Jan = 0, April = 3

// If before April, fiscal year started last year
const fiscalStartYear = currentMonth < 3 ? currentYear - 1 : currentYear;

const startYear = 2016;
const numberOfYears = fiscalStartYear - startYear + 1;

for (let i = 0; i < numberOfYears; i++) {
    const year1 = fiscalStartYear - i;
    const year2 = year1 + 1;
    const value = `${year1}-${year2}`;

    const option = document.createElement("option");
    option.value = value;
    option.textContent = value;

    if (i === 0) {
        option.selected = true;
    }

    select.appendChild(option);
}
		
		// const select = document.getElementById("year");
        // const currentYear = new Date().getFullYear(); // e.g., 2025
        // const startYear = 2016;
        // const numberOfYears = currentYear - startYear + 1;

        // for (let i = 0; i < numberOfYears; i++) {
        //     const year1 = currentYear - i;
        //     const year2 = year1 + 1;
        //     const value = `${year1}-${year2}`;

        //     const option = document.createElement("option");
        //     option.value = value;
        //     option.textContent = value;

        //     if (i === 0) {
        //         option.selected = true;
        //     }

        //     select.appendChild(option);
        // }
		// Declare variables
		
		let selectedValueYear = $('#year').val();
		let selectedValueMonth = parseInt($('#month').val(), 10) + 1;
		if (isNaN(selectedValueMonth)) {
			selectedValueMonth = '';
			$('#show-calendar').hide();

		} else {
			selectedValueMonth = String(selectedValueMonth);
			$('#show-calendar').show();
		}
		let selectedValueVenue = $('#venue').val();

	//	if (selectedValueVenue === "*" || selectedValueVenue === "") {
		//	selectedValueVenue = "All";
		//}

		// Fetch data from server
		function fetchTrainingData() {
			var tabValue = $('.tab-bar.active').attr('value');
			$.ajax({
				url: "{{ route('gettrainingcalendar') }}",
				method: 'GET',
				dataType: 'json',
				data: {
					year: selectedValueYear,
					month: selectedValueMonth,
					venue: selectedValueVenue,
					tabValue : tabValue,

				},
				success: function (response) {
					if (response && response.crtdata !== undefined) {
						$("#totalTrainingCount").text(response.crtdata);
					}
					if (response && response.date_data !== undefined) {
							generateCalendar(response.date_data);
					}
				},
				error: function (xhr) {
					console.error("An error occurred: ", xhr.status, xhr.responseText);
					alert("Failed to load training count.");
				}
			});
		}

        function getAllTrainingFullData(tabValue){
			var selectedValueYear = $('#year').val();
			var selectedValueMonth = $('#month').val();
			if (selectedValueMonth != "") {
				selectedValueMonth = parseInt(selectedValueMonth) + 1;
			}
			var selectedValueVenue = $('#venue').val();
            $('.data-table').DataTable().destroy();

			let table = $('.data-table').DataTable({
				processing: false,
				serverSide: false,
				paging: true,           
				searching: true,        
				pageLength: 25,
				lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
				dom: 'Blfrtip',
				ajax: {
					url: "{{ route('getalltrainingcalendardata') }}",
					type: 'POST',
					data: {
						'tabValue' : tabValue,
						'year' : selectedValueYear,
						'month' : selectedValueMonth,
						'venue' : selectedValueVenue,
						'_token' : "{{ csrf_token() }}",
					}
				},

				columns: [
					{data: "DT_RowIndex", name: 'DT_RowIndex', searchable: false, orderable: false, className: 'sr-no'},
					{data: 'title', name: 'title' , className: 'title'},
					{data: 'flyer', name: 'flyer', className: 'flyer'},
					{data: 'venues', name: 'venues', className: 'venues'},
					{data: 'duration', name: 'duration', searchable: true, className: 'duration'},
					{data: 'lastnominne', name: 'lastnominne', searchable: true,className: 'lastnominne'},
					{data: 'designation', name: 'designation',className: 'designation'},
					{data: 'prerequisite', name: 'prerequisite',className: 'prerequisite'},
					{data: 'action', name: 'action', searchable: false, orderable: false},
				],
				drawCallback: function (settings) {
					$(document).off('click', '.qr-placeholder').on('click', '.qr-placeholder', function () {
						const qrData = $(this).data('qr');
						if (!qrData) {
							alert('No QR data available.');
							return;
						}
						if (qrData == "Closed") {
							Swal.fire('<div><br><b style="color:coral;font-size:35px;">Nomination Closed.</b></div>');
							return;
						}
						// Generate QR using qrious and render to canvas
						const canvas = document.getElementById('qrCanvas');
						const qr = new QRious({
							element: canvas,
							size: 600,
							value: qrData,
							level: 'H'
						});
						// Once QR is drawn, overlay logo in center
						const ctx = canvas.getContext('2d');
						const logo = new Image();
						logo.src ='{{ asset('assets/images/vidya_kosh.png') }}';
						logo.onload = function () {
							// const logoSize = canvas.width * 0.1; // 20% of QR code size
							const logoWidth = canvas.width * 0.5;   // 30% of QR code width (increase this as needed)
                            const logoHeight = canvas.height * 0.08; // 15% of QR code height (decrease this as needed)
							const x = (canvas.width - logoWidth) / 2;
							const y = (canvas.height - logoHeight) / 2;

							// Optional: Draw white background to ensure logo visibility
							ctx.fillStyle = "#ffffff";
							ctx.fillRect(x, y, logoWidth, logoHeight);

							// Draw the logo on top
							ctx.drawImage(logo, x, y, logoWidth, logoHeight);
						};

						// Enable download button
						$('#downloadQrBtn').data('qr-canvas-id', 'qrCanvas').prop('disabled', false);

						// Show modal
						$('#qrModal').modal('show');
					});
				},

 
				buttons: [
					
					{
						extend: 'excel',
						exportOptions: {
							columns: [0, 1, 2, 3, 4, 5, 6,7]
						}
					},
					{
						extend: 'csv',
						exportOptions: {
							columns: [0, 1, 2, 3, 4, 5, 6,7]
						}
					},
					{
						extend: 'pdfHtml5',
						orientation: 'landscape',
						pageSize: 'A4',
						exportOptions: {
							columns: [0, 1, 2, 3, 4, 5, 6,7]
						}
					}
				]

			});
		}	

		// Trigger fetch on page load
		$('#venue').val('*').trigger('change');

		getAllTrainingFullData(tabValue);

		$('.tab-bar').click(function(e) {
			 e.preventDefault();
			var tabValue = $(this).attr('value');
			$('.tab-bar').removeClass('active');
			$(this).addClass('active');
			if(tabValue == 1){
				$('#year').prop('disabled', true);
				$('#year').val($('#year option:first').val());
			} else {
				$('#year').prop('disabled', false);
			}
			$('.cal-data').hide();
			if (tabValue == 0) {
				$('#show-calendar').hide();
				$('#month').val("").trigger('change');
				$('#venue').val('*').trigger('change');
			} else {
				$('#show-calendar').hide();
				// $('#venue').val('*').trigger('change');
				$('#month').val("").trigger('change');
				 var currentMonth = new Date().getMonth();
				if (!$('.cal-data').is(':visible')) {
					$('#show-calendar').html('<i class="fa fa-calendar" aria-hidden="true"></i> Show Calendar');
				} else {
					$('#show-calendar').html('<i class="fa fa-calendar" aria-hidden="true"></i> Hide Calendar');
				}
			}
			$('.data-table').DataTable().destroy();
			getAllTrainingFullData(tabValue);
		});




		// Event Listeners
		$('#month').on('change', function (e) {
			e.preventDefault();
			var tabValue = $('.tab-bar.active').attr('value');
			$('#show-calendar').show();
			selectedValueMonth = String(parseInt($('#month').val(), 10) + 1);
			if (isNaN(selectedValueMonth)) {
				selectedValueMonth = '';
				$('#show-calendar').hide();

			} else {
				fetchTrainingData();
			}
			getAllTrainingFullData(tabValue);
		});


		$('#year').on('change', function (e) {
			e.preventDefault();
			selectedValueYear = $(this).val();
			fetchTrainingData();
			getAllTrainingFullData(tabValue);
		});

		$('#venue').on('change', function (e) {
			e.preventDefault();
			selectedValueVenue = $(this).val();
			var tabValue = $('.tab-bar.active').attr('value');
			// if (selectedValueVenue === "*" || selectedValueVenue === "") {
			// 	selectedValueVenue = "All";
			// }
			fetchTrainingData();
		
			getAllTrainingFullData(tabValue);
		});



		
	});



    let currentYear;
    let currentMonth;
	
    function generateCalendar(dateData) {

        let year = document.getElementById("year").value;
        let month = parseInt(document.getElementById("month").value);
        currentMonth = month;

        // Get correct financial year
        year = (month < 3) ? year.split("-")[1] : year.split("-")[0];
        currentYear = parseInt(year);

        let daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        let calendar = document.getElementById("calendar");
        calendar.innerHTML = "";

        // Create calendar header
        let headerRow = calendar.insertRow();
        ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(day => {
            let th = document.createElement('th');
            th.textContent = day;
            headerRow.appendChild(th);
        });

        let firstDay = new Date(currentYear, currentMonth, 1).getDay();
        let row = calendar.insertRow();
        let cellIndex = 0;

        // Fill empty cells before the first day
        for (let i = 0; i < firstDay; i++) {
            row.insertCell();
            cellIndex++;
        }

        // Create calendar cells
        for (let i = 1; i <= daysInMonth; i++) {
            let cell = row.insertCell();
            let formattedDate = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
            cell.textContent = i;
            cell.dataset.date = formattedDate;

            // Highlight current date
            let today = new Date();
            if (today.getFullYear() === currentYear && today.getMonth() === currentMonth && today.getDate() === i) {
                cell.classList.add('current-date');
            }

            
			function formatDateDMY(dateStr) {
				const date = new Date(dateStr);
				const day = String(date.getDate()).padStart(2, '0');
				const month = String(date.getMonth() + 1).padStart(2, '0'); // Months are 0-based
				const year = date.getFullYear();
				return `${day}-${month}-${year}`;
			}

			let trainingInfo = dateData[formattedDate];
			if (trainingInfo && Array.isArray(trainingInfo.titles)) {
				 let k=1;
				let trainingCount = trainingInfo.count;
				let trainingTitles = `<ul>${trainingInfo.titles.map(t => `<li> (${k++}) ${t.title} (${formatDateDMY(t.start_date)} to ${formatDateDMY(t.end_date)}), at ${t.address}</li>`).join('')}</ul>`;
				
				if (trainingCount !== undefined && trainingCount > 0) {
				   

					let title = document.createElement('div');
					title.classList.add('event-title');
					title.textContent = 'No. of Training(s) = ' + trainingCount;

					// Remove this line to disable native browser tooltip:
					// title.setAttribute('title', trainingTitles);

					title.addEventListener('mouseenter', () => {
						document.querySelectorAll('.hover-message').forEach(el => el.remove());

						const message = document.createElement('div');
						message.innerHTML = trainingTitles;
						message.classList.add('hover-message');

						const rect = cell.getBoundingClientRect();
						message.style.cssText = `
							position: absolute;
							background-color: #f9f9f9;
							border: 1px solid #ccc;
							padding: 6px 10px;
							border-radius: 4px;
							top: ${rect.top + window.scrollY + 30}px;
							left: ${rect.left + window.scrollX}px;
							z-index: 1000;
							font-size: 13px;
							max-width: 500px;
							pointer-events: none;
						`;

						document.body.appendChild(message);
					});

					title.addEventListener('mouseleave', () => {
						document.querySelectorAll('.hover-message').forEach(el => el.remove());
					});

					cell.appendChild(title);
				}

	
				}	

            // Add click handler
            cell.addEventListener('click', function () {
                document.querySelectorAll('td.active-date').forEach(td => td.classList.remove('active-date'));
                this.classList.add('active-date');

                let trainingCount = dateData[this.dataset.date];
                if (trainingCount !== undefined && trainingCount > 0) {
					var onClickGetDate = this.dataset.date;
					
					var selectedValueVenue_4 = $('#venue').val();

					
					// if (selectedValueVenue_4 === "*" || selectedValueVenue_4 === "") {
			        //     selectedValueVenue_4 = "All";
		            // }
					$('#venue').on('change', function () {
						selectedValueVenue_4 = $(this).val();
						// if (selectedValueVenue_4 === "*" || selectedValueVenue_4 === "") {
						// 	selectedValueVenue_4 = "All";
						// }
					});

					// getTrainingFullData(onClickGetDate,selectedValueVenue_4);

					
                    
                } else {
					var onClickGetDate_1= this.dataset.date;					
					var selectedValueVenue_5 = $('#venue').val();				
					
					// if (selectedValueVenue_5 === "*" || selectedValueVenue_5 === "") {
			        //     selectedValueVenue_5 = "All";
		            // }
					$('#venue').on('change', function () {
						selectedValueVenue_5 = $(this).val();
						// if (selectedValueVenue_5 === "*" || selectedValueVenue_5 === "") {
						// 	selectedValueVenue_5 = "All";
						// }
					});
					getTrainingFullData(onClickGetDate_1,selectedValueVenue_5);

					
				
                }
            });

            cellIndex++;
            if (cellIndex % 7 === 0 && i !== daysInMonth) {
                row = calendar.insertRow();
            }
        }
    }
    function getFinancialYear(year, month) {
        document.getElementById("month").value = month;
        return month < 3 ? `${year - 1}-${year}` : `${year}-${year + 1}`;
    }

    // Load calendar on page load
    window.addEventListener("DOMContentLoaded", function () {
        let today = new Date();
		var activeTabValue = $('.tab-bar.active').attr('value');
		let fy = getFinancialYear(today.getFullYear(), today.getMonth());
		if ((activeTabValue == 0) || (activeTabValue == 1) || (activeTabValue == 2)) {
			let fy = getFinancialYear(today.getFullYear(), "");
		} 
		
        document.getElementById("year").value = fy;
    });
    
   function getTrainingFullData(onClickGetDate, selectedValueVenue) {

		$('.data-table').DataTable().destroy();

		let table = $('.data-table').DataTable({

			processing: true,
			serverSide: true,
			paging: true,
			searching: true,
			lengthChange: true,
			pageLength: 25,
			lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
			dom: 'Blfrtip',
			ajax: {
				url: "{{ route('gettrainingcalendardata') }}",
				type: 'GET',
				data: function (d) {
					d.date = onClickGetDate;
					d.venue = selectedValueVenue;
				},
			},

			columns: [
					{data: "DT_RowIndex", name: 'DT_RowIndex', searchable: false, orderable: false, className: 'sr-no'},
					{data: 'title', name: 'title' , className: 'title'},
					{data: 'flyer', name: 'flyer', className: 'flyer'},
					{data: 'venues', name: 'venues', className: 'venues'},
					{data: 'duration', name: 'duration', searchable: true, className: 'duration'},
					{data: 'lastnominne', name: 'lastnominne', searchable: true,className: 'lastnominne'},
					{data: 'designation', name: 'designation',className: 'designation'},
					{data: 'prerequisite', name: 'prerequisite',className: 'prerequisite'},
					{data: 'action', name: 'action', searchable: false, orderable: false},
				],
	
			
			drawCallback: function (settings) {
				$(document).off('click', '.qr-placeholder').on('click', '.qr-placeholder', function () {
					const qrData = $(this).data('qr');

					if (!qrData) {
						alert('No QR data available.');
						return;
					}

					if (qrData == "Closed") {
						Swal.fire('<div><br><b style="color:coral;font-size:35px;">Nomination Closed.</b></div>');
						return;
					}


					// Generate QR using qrious and render to canvas
					const canvas = document.getElementById('qrCanvas');
					const qr = new QRious({
						element: canvas,
						size: 600,
						value: qrData,
						level: 'H'
					});

					// Once QR is drawn, overlay logo in center
					const ctx = canvas.getContext('2d');
					const logo = new Image();
					logo.src ='{{ asset('assets/images/vidya_kosh.png') }}'; 

					logo.onload = function () {
						const logoWidth = canvas.width * 0.5;
						const logoHeight = canvas.height * 0.08;
						const x = (canvas.width - logoWidth) / 2;
						const y = (canvas.height - logoHeight) / 2;
						ctx.fillStyle = "#ffffff";
						ctx.fillRect(x, y, logoWidth, logoHeight);

						ctx.drawImage(logo, x, y, logoWidth, logoHeight);
					};

					$('#downloadQrBtn').data('qr-canvas-id', 'qrCanvas').prop('disabled', false);
					$('#qrModal').modal('show');
				});
			},

			buttons: [
				{
					extend: 'excel',
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5, 6,7]
					}
				},
				{
					extend: 'csv',
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5, 6,7]
					}
				},
				{
					extend: 'pdfHtml5',
					orientation: 'landscape',
					pageSize: 'A4',
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5, 6,7]
					}
				}
			]

		});
	}


	$('#downloadQrBtn').on('click', function () {
		const canvasId = $(this).data('qr-canvas-id');
		const canvas = document.getElementById(canvasId);

		if (canvas) {
			const dataURL = canvas.toDataURL('image/png');
			const link = document.createElement('a');
			link.href = dataURL;
			link.download = 'training-apply-qr-code.png';
			document.body.appendChild(link);
			link.click();
			document.body.removeChild(link);
		} else {
			alert('QR code canvas not found.');
		}
	});


	

</script>

@endpush