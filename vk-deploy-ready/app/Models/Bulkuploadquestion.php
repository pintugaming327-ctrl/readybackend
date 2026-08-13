<?php

namespace App\Models;
use App\Job;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class Bulkuploadquestion implements ToModel, WithHeadingRow
{
    use Importable;
    private $test;
    public function __construct(array $test = [])
    {
        $this->data = $test;
    }
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
		return "i am here";
        return new Job([
            'company_id'        => $this->data['company_id'] ? $this->data['company_id'] : null,
            'title'             => $row['title'] ? $row['title'] : null,
            'description'       => $row['description'] ? $row['description'] : null,
            'benefits'          => $row['benefits'] ? $row['benefits'] : null,
            'country_id'        => $row['country_id'] ? $row['country_id'] : null,
            'state_id'          => $row['state_id'] ? $row['state_id'] : null,
            'city_id'           => $row['city_id'] ? $row['city_id'] : null,
            'is_freelance'      => $row['is_freelance'] ? $row['is_freelance'] : null,
            'career_level_id'   => $row['career_level_id'] ? $row['career_level_id'] : null,
            'salary_from'       => $row['salary_from'] ? $row['salary_from'] : null,
            'salary_to'         => $row['salary_to'] ? $row['salary_to'] : null,
            'hide_salary'       => $row['hide_salary'] ? $row['hide_salary'] : null,
            'salary_currency'   => $row['salary_currency'] ? $row['salary_currency'] : null,
            'salary_period_id'  => $row['salary_period_id'] ? $row['salary_period_id'] : null,
            'functional_area_id'=> $row['functional_area_id'] ? $row['functional_area_id'] : null,
            'job_type_id'       => $row['job_type_id'] ? $row['job_type_id'] : null,
            'job_shift_id'      => $row['job_shift_id'] ? $row['job_shift_id'] : null,
            'num_of_positions'  => $row['num_of_positions'] ? $row['num_of_positions'] : null,
            'gender_id'         => $row['gender_id'] ? $row['gender_id'] : null,
            'expiry_date'       => date("Y-m-d", strtotime($row['expiry_date'])),
            'degree_level_id'   => $row['degree_level_id'] ? $row['degree_level_id'] : null,
            'job_experience_id' => $row['job_experience_id'] ? $row['job_experience_id'] : null,
            'is_active'         => $row['is_active'] ? $row['is_active'] : null,
            'is_featured'       => $row['is_featured'] ? $row['is_featured'] : null,
            'num_job_views'     => $row['num_job_views'] ? $row['num_job_views'] : null,
            'is_hot'            => $row['is_hot'] ? $row['is_hot'] : null,
            'created_at'        => date("Y-m-d", strtotime($row['created_at'])),
            'updated_at'        => date("Y-m-d", strtotime($row['updated_at'])),
            'search'            => $row['search'] ? $row['search'] : null,
            'slug'              => $row['slug'] ? $row['slug'] : null,
        ]);
    }
    public function headingRow(): int
    {
        return 1;
    }
}