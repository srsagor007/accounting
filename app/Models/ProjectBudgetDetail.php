<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectBudgetDetail extends Model
{
    use HasFactory;
    protected $fillable = ['project_budget_id', 'chart_of_account_id', 'amount','debit_amount','credit_amount'];

    public function ChartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id');
    }
}
