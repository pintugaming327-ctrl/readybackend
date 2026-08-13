@extends('backend.layouts.app')
@section('title', 'Your Performance' . ' | ' . app_name())
@section('content')
    <style type="text/css">
        div.dataTables_wrapper div.dataTables_processing {
            top: 50%;
            color: blue !important;
            font-size: xx-large !important;
            opacity: 1 !important;
            text-decoration: none;
        }

        .dataTables_wrapper {
            min-height: 400px;
        }

        .table th,
        .table td {

            text-align: center;
        }
        .table th {align-content: center;}
        .button {
            width: 100px;
            height: 35px;
            font-family: 'Roboto', sans-serif;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
            color: #fff;
            background-color: #535553c2;
            border: none;
            border-radius: 4px;
            box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease 0s;
            cursor: pointer;
            outline: none;
            margin-left: 90%;
        }

        .button:hover {
            background-color: #282d28c2;
            box-shadow: 0px 8px 15px rgba(15, 13, 13, 0.51);
            color: #fff;
            font-size: 17px;
            transform: translateY(-2px);
        }

        .performance_ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #e9e9e9;
        }

        .performance_li {
            float: left;
        }

        .performance_li .performance_a {
            display: block;
            color: #333333;
            text-align: center;
            padding: 10px;
            text-decoration: none;
            margin: 2px
        }

        a.performance_a.active {
            color: white;
            background-color: red;
        }

        a.performance_a {
            border: 1px solid #c5c5c5;
            background: #f6f6f6;
            font-weight: normal;
            color: #454545;
            text-align: center;
        }
    </style>
    <?php use App\Models\Userdetail; ?>
    <div class="card">
        <div class="card-header">
            <h3 class="page-title d-inline">Your Performance</h3>
            <div class="float-right">
            </div>
        </div>
        <div class="card-body">
            <ul class="performance_ul">
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2025') }}"
                        class="performance_a active">2025-2026</a> </li>
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2024') }}"
                        class="performance_a ">2024-2025</a> </li>
                <li class="performance_li"> <a href="{{ route('admin.employeeperformances.2023') }}"
                        class="performance_a  ">2023-2024</a> </li>
                <li class="performance_li">
                    <a href="{{ route('admin.employeeperformance') }}" class="performance_a ">2022-2023</a>
                </li>
            </ul>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button class="button" onclick="exportexcel()">Export</button>
                    </div>
                    <div class="col-12" id="tblannualreport">
                        <div class="table-responsive">
                            <?php
                                $prevdate = date('d-M-Y', strtotime(' -1 day'));
                            ?>

                            <table id="myTable" class="table table-bordered table-striped  dt-select newmytable">
                                <thead>
                                    <tr>
                                        <th colspan="9" class="text-center" style="font-size:15px;border:1px solid #000">
                                          Your performance during the Financial Year
                                            2025–2026</th>
                                    </tr>

                                    <tr>
                                        <th rowspan="3" style="border:1px solid #000"></th>
                                        <th rowspan="3" style="border:1px solid #000">iGOT <br>   (min learning hrs)</th>
                                        <th rowspan="3" style="border:1px solid #000">Webinars <br>  (min learning hrs)</th>
                                        <th colspan="4" style="border:1px solid #000">VidyaKosh</th>
                                        
                                        <th rowspan="3" style="border:1px solid #000">Total (learning hrs)</th>
                                        <th rowspan="3" style="border:1px solid #000"> Other Courses <br>  Total (learning hrs)</th>
                                        
                                    </tr>
                                    <tr>
                                        <th colspan="2" style="border:1px solid #000">TDP</th>
                                        <th colspan="2" style="border:1px solid #000">MDP</th>
                                    </tr>
                                    <tr>
                                        <th style="border:1px solid #000">Mandatory Courses <br> (min learning hrs)</th>
                                        <th style="border:1px solid #000">Course for Selection <br> (min learning hrs)</th>

                                        <th style="border:1px solid #000">Mandatory Courses <br> (min learning hrs)</th>
                                        <th style="border:1px solid #000">Courses for Selection <br> (min learning hrs)</th>

                                        
                                    </tr>
                                </thead>


                                <tbody>
                                   
                                    <tr style="height: 60px;font-weight:bold">
                                       @if (
                                            $designation_id == 1 || $designation_id == 2 || $designation_id == 3 || $designation_id == 4 || $designation_id == 5)
                                            <td style="border:1px solid #000">Allocated hours</td>
                                            <td style="border:1px solid #000">50</td>
                                            <td style="border:1px solid #000">50</td>
                                            <td style="border:1px solid #000">40</td>
                                            <td style="border:1px solid #000">40</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">200</td>
                                            <td style="border:1px solid #000">As per choice</td>
                                        @elseif($designation_id == 6 || $designation_id == 7)
                                            <td style="border:1px solid #000">Allocated hours</td>
                                            <td style="border:1px solid #000">50</td>
                                            <td style="border:1px solid #000">50</td>
                                            <td style="border:1px solid #000">30</td>
                                            <td style="border:1px solid #000">30</td>
                                            <td style="border:1px solid #000">20</td>
                                            <td style="border:1px solid #000">20</td>
                                            <td style="border:1px solid #000">200</td>
                                            <td style="border:1px solid #000">As per choice</td>
                                        @elseif($designation_id == 8)
                                            <td style="border:1px solid #000">Allocated hours</td>
                                            <td style="border:1px solid #000">25</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">20</td>
                                            <td style="border:1px solid #000">30</td>
                                            <td style="border:1px solid #000">15</td>
                                            <td style="border:1px solid #000">100</td>
                                            <td style="border:1px solid #000">As per choice</td>
                                        @elseif($designation_id == 9 || $designation_id == 10 || $designation_id == 42)
                                            <td style="border:1px solid #000">Allocated hours</td>
                                            <td style="border:1px solid #000">20</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">As per choice</td>
                                        @elseif($designation_id == 15 || $designation_id == 16 || $designation_id == 17)
                                            <td style="border:1px solid #000">Allocated hours</td>
                                            <td style="border:1px solid #000">70</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">100</td>
                                            <td style="border:1px solid #000">As per choice</td>
                                        @else
                                            <td style="border:1px solid #000">Allocated hours</td>
                                            <td style="border:1px solid #000">80</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">-</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">10</td>
                                            <td style="border:1px solid #000">100</td>
                                            <td style="border:1px solid #000">As per choice</td>
                                        @endif
                                    </tr>

                                     <tr>
                                        <td style="border:1px solid #000">Your Performance</td>
                                        <td style="border:1px solid #000">{{$IgotInHrs}}</td>
                                        <td style="border:1px solid #000">{{$webinarInHrs}}</td>
                                        {{-- <td style="border:1px solid #000">{{ $webinarInHrs }}</td> --}}
                                        <td style="border:1px solid #000">{{ $tdpMandatryHrs }}</td>
                                        <td style="border:1px solid #000">{{ $tdpSelHrs }}</td>
                                        <td style="border:1px solid #000">{{ $mdpMandatryHrs }}</td>
                                        <td style="border:1px solid #000">{{ $mdpSelHrs }}</td>
                                        <td style="border:1px solid #000">{{ $totalCoursesCompleted }}</td>
                                        <td style="border:1px solid #000">{{$otherSelHrs}}</td>
                                    </tr>


                                </tbody>


                                <br>
                            </table>

                        </div>
                        <br>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('after-scripts')
    <script type="text/javascript" href="{{ asset('tabletoexcel/FileSaver.min.js') }}"></script>
    <script type="text/javascript" href="{{ asset('tabletoexcel/xlsx.core.min.js') }}"></script>
    <script type="text/javascript" href="https://unpkg.com/tableexport@5.2.0/dist/js/tableexport.min.js"></script>
    <script type="text/javascript">
        function exportexcel() {

            var htmltable = document.getElementById('tblannualreport');
            var html = htmltable.outerHTML;
            window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
        }
    </script>
@endpush
