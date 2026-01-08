<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CommonAttributes;
use App\Concerns\Support;


class Area extends Model
{
    use HasFactory,CommonAttributes,Support;
    protected $fillable = ['area_name','company_id' ,'area_code','zone_id','region_id','is_active'];

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    protected static function booted()
    {
        static::created(function ($area) {
            if( $area->id >0 &&  $area->id <= 9)
            {
                $code = '00'.($area->id);
            }
            else if($area->id >9 && $area->id <= 99)
            {
                $code = '0'.$area->id; 
            }
            else 
            {
                $code = $area->id;   
            }
            $area->area_code = $code;
            $area->save();
        });
    }

}
