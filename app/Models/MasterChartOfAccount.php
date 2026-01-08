<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterChartOfAccount extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'created_by', 'updated_by',
     'account_code', 'account_name','account_type','is_auto_head','parent_coa_id',
     'has_leaf','is_active','payment_type_id','is_active'];

     public function child_account()
    {
        return $this->hasMany(MasterChartOfAccount::class, 'parent_coa_id');
    }
    public function parent_account()
    {
        return $this->belongsTo(MasterChartOfAccount::class, 'parent_coa_id','id');
    }

    public function master_coa()
    {
        return $this->belongsTo(ChartOfAccount::class, 'id','master_coa_id');
    }
}
