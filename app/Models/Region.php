<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CommonAttributes;
use App\Concerns\Support;

class Region extends Model
{
    use HasFactory,Support,CommonAttributes;
    protected $fillable = ['region_name','company_id' ,'region_code','zone_id','is_active'];

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }

    protected static function booted()
    {
        static::created(function ($region) {
            if( $region->id >0 &&  $region->id <= 9)
            {
                $code = '00'.($region->id);
            }
            else if($region->id >9 && $region->id <= 99)
            {
                $code = '0'.$region->id; 
            }
            else 
            {
                $code = $region->id;   
            }
            $region->region_code = $code;
            $region->save();
        });
    }
}
