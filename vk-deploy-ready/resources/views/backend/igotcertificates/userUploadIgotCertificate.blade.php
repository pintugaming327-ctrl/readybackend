@extends('backend.layouts.app')

@section('title', 'Upload iGOT Course Certificates '.' | '.app_name())
@push('after-styles')
<style>
    textarea:disabled{
        height: 35px;
    }
    .tab-content
    {
        border: none !important;
    }
   
</style>
@endpush
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="page-title d-inline">Upload iGOT Course Certificates</h3>
    </div>
   
    <div class="card-body">
        <div class="tab-content" > 
            @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
            <form id="igotForm" action="{{ route('admin.igotcertificates.igotcourseCertificates') }}" method="POST" enctype="multipart/form-data">
    @csrf
                <div class = "tableSection2 mt-4 table-responsive">
                    <table class ="table table-bordered table-striped" id="myTable">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Course Name </th>
                                <th>Uploaded Certificate(Max. 600KB)</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                             
                        </tbody>
                    </table><br/>
                    @php
                      $total = count($certificateCount);
                    @endphp
                      @if ($total >= 6)
                     <input type="checkbox" id="igotCertificates" name="igotCertificates" checked disabled value="Yes"/>   
                     @else
                         <input type="checkbox" id="igotCertificates" name="igotCertificates"  value="Yes"/>
                     @endif
                     
                    <label for="igotCertificates"><strong> I am uploading certificates of all the courses completed at iGOT Karmayogi </strong></label>
                    @if ($total >= 6)
                    @else
                    <div class="text-center">
                         <button id="final_submit" class="btn btn-primary" disabled>Final Submit</button><br/><br/>
                    </div>
                    @endif
                </div> 
            
                </form>
        </div>
    </div>
</div>

@stop

@push('after-scripts')
<script>
   $(document).ready(function () {
  $('#igotCertificates').click(function () {
    $('#final_submit').prop("disabled", !$("#igotCertificates").prop("checked")); 
  })
});

document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('igotCertificates');
    const submitButton = document.getElementById('final_submit');

    // Validate files when checkbox or file inputs change
    function validateFiles() {
        const fileInputs = document.querySelectorAll('.certificate-input');
        let validCount = 0;

        fileInputs.forEach(input => {
            const file = input.files[0];
            if (file && file.size <= 600 * 1024) {
                validCount++;
            }
        });

        submitButton.disabled = !(validCount >= 7 && checkbox.checked);
    }

    // Delegate file input change (for dynamic elements)
    document.body.addEventListener('change', function (e) {
        const target = e.target;

        // File size validation
        if (target.classList.contains('certificate-input')) {
            const file = target.files[0];
            if (file && file.size > 600 * 1024) {
                alert("File size must be under 600KB.");
                target.value = '';
            }
            validateFiles();
        }

        // File label update
        if (target.classList.contains('custom-file-input')) {
            const fileName = target.files[0] ? target.files[0].name : "Choose PDF file";
            const label = target.nextElementSibling;
            if (label) {
                label.innerText = fileName;
            }
        }
    });

    // Checkbox change
    checkbox.addEventListener('change', validateFiles);
});

$(document).on('change', '.certificate-input', function () {
    const file = this.files[0];
    if (file && file.size > 600 * 1024) {
        alert("File size must be under 600KB.");
        this.value = '';
    }
    validateFiles(); // You'd define validateFiles similarly
});
</script>
<script>
 $(document).ready(function () {
            var route = '{{route('admin.igotcertificates.get_data')}}';           

            $('#myTable').DataTable({
                processing: true,
                serverSide: false,
                iDisplayLength: 10,
                retrieve: true,
                dom: 'lfBrtip<"actions">',
                buttons: [
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: [ 1, 2 ]

                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: [ 1, 2 ]
                        }
                    },
                    'colvis'
                ],
                ajax: route,
                columns: [
					
                    {data: "DT_RowIndex", name: 'DT_RowIndex'},
                    {data: "title", name: 'title'},    
                    {data: "actions", name: 'actions'}
                ],
               
                createdRow: function (row, data, dataIndex) {
                    $(row).attr('data-entry-id', data.id);
                }
            });
           
        });
</script>
@endpush