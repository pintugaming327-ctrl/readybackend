<!DOCTYPE html>
<html>
<head>
    <style>
        table { border-collapse: collapse; width: 100%; font-size: 12px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
    </style>
</head>
<body>
    <h3>Domain Wise Training Report</h3>
    <table>
        <thead>
            <tr>
                <th>Domain Name</th>
                @foreach ($financialYears as $year)
                    <th>{{ $year }}<br>(T / P)</th>
                @endforeach
                <th>Total Trainings</th>
                <th>Total Participants</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pivotData as $row)
                <tr>
                    <td>{{ $row['domain'] }}</td>
                    @foreach ($financialYears as $year)
                        @php
                            $data = $row['years'][$year] ?? ['trainings' => 0, 'participants' => 0];
                        @endphp
                        <td>{{ $data['trainings'] }} / {{ $data['participants'] }}</td>
                    @endforeach
                    <td>{{ $row['total_trainings'] }}</td>
                    <td>{{ $row['total_participants'] }}</td>
                </tr>
            @endforeach
            <tr>
                <th>Total</th>
                @foreach ($financialYears as $year)
                    <th>{{ $totalsPerYear[$year]['trainings'] ?? 0 }} / {{ $totalsPerYear[$year]['participants'] ?? 0 }}</th>
                @endforeach
                <th>{{ $grandTotalTrainings }}</th>
                <th>{{ $grandTotalParticipants }}</th>
            </tr>
        </tbody>
    </table>
</body>
</html>
