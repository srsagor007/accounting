<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CommonAttributes;
use App\Concerns\Support;

class Branch extends Model
{
    use HasFactory,CommonAttributes,Support;
    protected $fillable = ['branch_name','company_id' ,'branch_code','zone_id','region_id','area_id','is_active'];

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function branch_project()
    {
        return $this->belongsToMany(Project::class, BranchWiseProject::class);
    }

    protected static function booted()
    {
        static::created(function ($branch) {
            if( $branch->id >0 &&  $branch->id <= 9)
            {
                $code = '00'.($branch->id);
            }
            else if($branch->id >9 && $branch->id <= 99)
            {
                $code = '0'.$branch->id; 
            }
            else 
            {
                $code = $branch->id;   
            }
            $branch->branch_code = $code;
            $branch->save();
        });
    }
}
