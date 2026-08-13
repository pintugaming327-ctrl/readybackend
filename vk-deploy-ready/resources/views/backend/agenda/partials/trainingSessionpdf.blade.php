<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Training Session</title>
    <link rel="stylesheet" href="{{'assets/css/bootstrap.min.css'}}">
    {{-- <link rel="stylesheet" href="{{asset('assets/css/fontawesome-all.css')}}"> --}}
    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;

        }

        p {
            font-size: 12px;
            word-wrap: break-word;
            line-height: 2.5;
        }

        td,
        th {
            border: 1px solid #dddddd;
            /* text-align: left; */
            /* padding: 4px; */
            word-wrap: break-word;
        }

        th {
            font-size: 10px;
            word-wrap: break-word;

        }

        td {
            font-size: 10px;
            /* word-wrap: break-word; */
            max-width: 1px;
            line-height: 3.0;

        }

        tbody tr:nth-child(even) {
            background-color: #dddddd;
        }

        .underline {
            text-decoration: underline;
        }

        table,
        th,
        td {
            /* border: 1px solid black; */
            /* padding: 5px; */
        }

        table {
            /* border-spacing: 5px; */
        }

        hr {
            display: block;
            text-align: center;
            height: 1px;
            width: 35%;
            border: 0;
            margin-top: 0;
            border-top: 1px solid #000;
            /* margin: 1em 0; */
            padding: 0;
        }
    </style>
</head>

<body>
    <div class="container ">
        <h6 class="text-center">Training/Event Schedule</h6>
        <hr>

        <br>
        @if (!empty($allSessions))

            <div>
                <p class="text-dark lh-1"><strong>Training Name:</strong> {{ $crt->title }}, ({{ $crt->track->name }})
                </p>
                <p><strong>Training Duration:</strong> {{ date('d-m-Y', strtotime($crt->start_date)) }} to
                    {{ date('d-m-Y', strtotime($crt->end_date)) }}</p>
                <p><strong>Training Venue:</strong> {{ $crt->venue->address }}</p>
            </div>

            <table class="table table-bordered " id="trainingsessions" style="border: 1px solid black;float:left;">
                <thead>
                    <tr>
                        <th class="text-center" style="width:10px;"><span
                                style="display: inline;word-wrap: break-word;">@lang('labels.general.sr_no')</span></th>
                        <th class="text-center" style="width:50px;">Date</th>
                        <th class="text-center" style="width:60px;">Duration</th>
                        {{-- <th class="text-center" style="width:40px;">Time To</th> --}}
                        {{-- <th>Session<br><br>Type</th> --}}
                        <th class="sessionTitle">Session Title</th>
                        {{-- <th style="width:30px;">Resource<br><br>Type</th> --}}
                        <th style="width:130px;">Resource Person/Remarks</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($allSessions as $session)
                        <tr class="dynamictr">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($session->session_date)->format('d-m-Y') }}
                            </td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($session->session_from)->format('H:i') }} to
                                {{ \Carbon\Carbon::parse($session->session_to)->format('H:i') }}</td>
                            {{-- <td class="text-center">
                                        </td> --}}
                            {{-- <td>{{ $session->session_type }}</td> --}}
                            <td>{{ $session->session_title }}</td>
                            {{-- <td> @if ($session->resource_type == 2)
                                        Other
                                        @elseif($session->resource_type == 1)
                                        External
                                        @elseif($session->resource_type == 0)
                                        Internal
                                        @endif
                                    </td> --}}
                            <td>
                                @if ($session->resource_type == 0)
                                    @php
                                        $resource_person = '';
                                        $resource_person = DB::table('users')
                                            ->where('id', $session->resource_person)
                                            ->value(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"));
                                    @endphp
                                    {{ $resource_person }}
                                @elseif($session->resource_type == 1)
                                    @php
                                        $resource_person = '';
                                        $resource_person = DB::table('faculty')
                                            ->where('id', $session->resource_person)
                                            ->value('faculty.name');
                                    @endphp
                                    {{ $resource_person }}
                                @elseif($session->resource_type == 2)
                                    {{ $session->remark }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif
    </div>
</body>

</html>
