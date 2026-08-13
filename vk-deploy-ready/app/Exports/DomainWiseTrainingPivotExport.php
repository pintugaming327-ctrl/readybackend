<?php
namespace App\Exports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
class DomainWiseTrainingPivotExport implements FromArray, WithHeadings, ShouldAutoSize
{
    protected $pivotData;
    protected $financialYears;
    protected $totalsPerYear;
    protected $grandTotalTrainings;
    protected $grandTotalParticipants;
    public function __construct($pivotData, $financialYears, $totalsPerYear, $grandTotalTrainings, $grandTotalParticipants)
    {
        $this->pivotData = $pivotData;
        $this->financialYears = $financialYears;
        $this->totalsPerYear = $totalsPerYear;
        $this->grandTotalTrainings = $grandTotalTrainings;
        $this->grandTotalParticipants = $grandTotalParticipants;
    }
    public function headings(): array
    {
        $headings = ['Domain Name'];
        foreach ($this->financialYears as $year) {
            $headings[] = "{$year} (T/P)";
        }
        $headings[] = 'Total Trainings';
        $headings[] = 'Total Participants';
        return $headings;
    }
    public function array(): array
    {
        $rows = [];
        foreach ($this->pivotData as $domainRow) {
            $row = [$domainRow['domain']];
            foreach ($this->financialYears as $year) {
                $data = $domainRow['years'][$year] ?? ['trainings' => 0, 'participants' => 0];
                $row[] = "{$data['trainings']} / {$data['participants']}";
            }
            $row[] = $domainRow['total_trainings'];
            $row[] = $domainRow['total_participants'];
            $rows[] = $row;
        }
        // Add total row
        $totalRow = ['Total'];
        foreach ($this->financialYears as $year) {
            $tr = $this->totalsPerYear[$year]['trainings'] ?? 0;
            $pr = $this->totalsPerYear[$year]['participants'] ?? 0;
            $totalRow[] = "{$tr} / {$pr}";
        }
        $totalRow[] = $this->grandTotalTrainings;
        $totalRow[] = $this->grandTotalParticipants;
        $rows[] = $totalRow;
        return $rows;
    }
}
