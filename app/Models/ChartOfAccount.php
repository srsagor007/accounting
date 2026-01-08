<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'master_coa_id',
        'project_id',
        'is_active'
    ];

    public function master_coa()
    {
        return $this->belongsTo(MasterChartOfAccount::class, 'master_coa_id');
    }

    public function projectBudget()
    {
        return $this->hasOne(ProjectBudget::class, 'project_id', 'project_id');
    }
}
