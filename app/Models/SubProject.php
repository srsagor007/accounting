<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubProject extends Model
{
    use HasFactory;
    protected $fillable = [ 
        'theme_id',
        'project_id',
        'donor_id',
        'project_code',
        'project_name',
        'short_name',
        'is_core_project',
        'project_area',
        'currency_type',
        'amount',
        'approval_type',
        'project_approval_authority',
        'approval_ref_number',
        'approval_date',
        'start_date',
        'end_date',
        'company_id',
        'is_active'];

    protected $casts = [
            'start_date' => 'date',
            'end_date' => 'date',
            'approval_date' => 'date'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    protected static function booted()
    {
        static::created(function ($subproject) {
            if( $subproject->id >0 &&  $subproject->id <= 9)
            {
                $code = '00'.($subproject->id);
            }
            else if($subproject->id >9 && $subproject->id <= 99)
            {
                $code = '0'.$subproject->id; 
            }
            else 
            {
                $code = $subproject->id;   
            }
            $subproject->project_code = $code;
            $subproject->save();
        });
    }
}
