<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectBudget extends Model
{
    use HasFactory;
    protected $fillable = ['project_id', 'company_id', 'created_by',
    'budget_year', 'amount','date','start_date','end_date','debit_amount','credit_amount'];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function budget_detail()
    {
        return $this->hasMany(ProjectBudgetDetail::class, 'project_budget_id');
    }

    public function ChartOfAccount()
    {
        return $this->hasMany(ChartOfAccount::class, 'project_id', 'project_id');
    }
}
