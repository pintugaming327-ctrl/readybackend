var calendarFull = $('#calendarFull').fullCalendar({
    header: {
        left: 'prevYear,prev,next,nextYear  today',
        center: 'title',
        right: ''
    },
    defaultView: 'month',
    editable: false,
    eventSources: [
        {
            url: 'gettrainingcalendar',
            type: 'get',
            dataType: 'json',
            success: function (response) {
                var eventdata = [];
                $.each(response, function (stdkey, stdValue) {
                    var textMsg = stdValue.status == 0 ? ' (Tentative)' : '';
                    var title = stdValue.title + textMsg;
                    var start = stdValue.start_date;
                    var end = stdValue.end_date;
                    var textColor = "white";
                    var classname = 'fc-bg-deep' + stdValue.category_id;
                    eventdata.push({
                        title: title,
                        start: start,
                        end: end,
                        className: classname,
                        textColor: textColor,
                        training_title: stdValue.title,
                    });
                });
                calendarFull.fullCalendar('removeEvents');
                calendarFull.fullCalendar('addEventSource', eventdata); // Add events to the calendar

                // Export CSV button click event
                // $('#exportCSV').on('click', function() {
                //     var events = eventdata.map(function(event) {
                //         return {
                //             Title: event.title,
                //             Start: event.start,
                //             End: event.end
                //         };
                //     });
                //     var csv = Papa.unparse(events);
                //     var blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                //     var link = document.createElement('a');
                //     var url = URL.createObjectURL(blob);
                //     link.setAttribute('href', url);
                //     link.setAttribute('download', 'calendar.csv');
                //     link.style.visibility = 'hidden';
                //     document.body.appendChild(link);
                //     link.click();
                //     document.body.removeChild(link);
                // });
            },
        }
    ],
    select: function (start, end, jsEvent, view) {
        var checkdate = moment(start, 'DD.MM.YYYY').format('YYYY-MM-DD');
        alldatatraining(checkdate);
        $('#event-modal').modal('show');
    },
    eventClick: function(event, jsEvent, view) {
        getDataByTitle(event.training_title);
        $('#event-modal').modal('show');
    },
    selectHelper: true,
    selectable: true,
    snapDuration: '00:10:00',
});



var token =  $('meta[name="csrf-token"]').attr('content');
function alldatatraining(checkdate) {
	var datevel = checkdate;
	var url = 'trainingcalendar';
	$("#tabledata").html('');
	$.ajax({
		url: url,
		method: "post",
		dataType: "json",
		data: {'date': datevel,'_token':token},
		success: function (response) {
            
			var eventdata = [];
			$.each(response, function (stdkey, stdValue) {
                var start_date = moment(stdValue.start_date).format('DD-MM-YYYY');
				var end_date = moment(stdValue.end_date).format('DD-MM-YYYY');
                var lastnominne = '';
                if ((stdValue.lastnominne == '0000-00-00 00:00:00') || (stdValue.lastnominne == null)) {
                    lastnominne = 'Not Applicable';
                }  else {
                    lastnominne = moment(stdValue.lastnominne).format('DD-MM-YYYY');
                }
              
                $('#tabledata').append('<tr><td>' + (stdkey + 1) + '</td><td>' + stdValue.title + '</td><td>' + start_date + ' to ' + end_date + '</td><td>' + stdValue.type + '</td><td>' + stdValue.address + ',' + stdValue.state + '</td><td>' + stdValue.designations_list + '</td><td>' + stdValue.trainingforsname + '</td><td>' + stdValue.name + '</td><td>' + lastnominne + '</td>'+stdValue.download_pdf+'</tr>');				// $('#tabledata').append('<tr><td>' + (stdkey + 1) + '</td><td>' + stdValue.title + '</td><td>' + start_date + ' to ' + end_date + '</td><td>' + stdValue.type + '</td><td>' + stdValue.address + ',' + stdValue.state + '</td><td>' + stdValue.designations_list + '</td><td>' + stdValue.trainingforsname + '</td><td>' + stdValue.name + '</td></tr>');

			});

		},
	});

}

function getDataByTitle(title) {
	var url = 'get-training-title-data';
	$("#tabledata").html('');
	$.ajax({
		url: url,
		method: "post",
		dataType: "json",
		data: {'title': title,'_token':token},
		success: function (response) {
			$.each(response, function (stdkey, stdValue) {
				var start_date = moment(stdValue.start_date).format('DD-MM-YYYY');
				var end_date = moment(stdValue.end_date).format('DD-MM-YYYY');
                var lastnominne = '';
                if ((stdValue.lastnominne == '0000-00-00 00:00:00') || (stdValue.lastnominne == null)) {
                    lastnominne = 'Not Applicable';
                }  else {
                    lastnominne = moment(stdValue.lastnominne).format('DD-MM-YYYY');
                }
				// $('#tabledata').append('<tr><td>' + (stdkey + 1) + '</td><td>' + stdValue.title + '</td><td>' + start_date + ' to ' + end_date + '</td><td>' + stdValue.type + '</td><td>' + stdValue.address + ',' + stdValue.state + '</td><td>' + stdValue.designations_list + '</td><td>' + stdValue.trainingforsname + '</td><td>' + stdValue.name + '</td></tr>');
				$('#tabledata').append('<tr><td>' + (stdkey + 1) + '</td><td>' + stdValue.title + '</td><td>' + start_date + ' to ' + end_date + '</td><td>' + stdValue.type + '</td><td>' + stdValue.address + ',' + stdValue.state + '</td><td>' + stdValue.designations_list + '</td><td>' + stdValue.trainingforsname + '</td><td>' + stdValue.name + '</td><td>' + lastnominne + '</td>'+stdValue.download_pdf+'</tr>');
            });
		},
	});
}




