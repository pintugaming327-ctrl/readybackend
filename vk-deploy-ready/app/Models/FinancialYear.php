<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialYear extends Model
{
    protected $fillable = ['name', 'start_date', 'end_date', 'is_current'];

    public static function getCurrent()
    {
        return self::where('is_current', true)->first();
    }
          // A financial year has many work orders
    public function workorders()
    {
        return $this->hasMany(WorkOrder::class, 'financial_year_id');
    }

       public function reimbursements()
    {
        return $this->hasMany(Reimbursement::class, 'financial_year_id');
    }
}
