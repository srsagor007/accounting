<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Project extends Model
{
    use HasFactory;

    protected $fillable = [ 
    'theme_id',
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

    public function donor()
    {
        return $this->belongsToMany(Donor::class, 'project_wise_donors', 'project_id', 'donor_id');
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class, 'theme_id');
    }

    public function project_wise_moca()
    {
        return $this->belongsToMany(Project::class, ChartOfAccount::class,'project_id','master_coa_id');
    }
   
    protected static function booted()
    {
        static::created(function ($project) {
          
            $theme = $project->theme;
            if( $project->id >0 &&  $project->id <= 9)
            {
                $code = $theme->theme_code.'-00'.$project->id;
            }
            else if($project->id >9 && $project->id <= 99)
            {
                $code = $theme->theme_code.'-0'.$project->id; 
            }
            else 
            {
                $code =  $theme->theme_code.'-'.$project->id;   
            }
            $project->project_code = $code;
            $project->save();
        });
    }


}
