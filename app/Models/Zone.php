<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CommonAttributes;
use App\Concerns\Support;

class Zone extends Model
{
    use HasFactory,CommonAttributes,Support;
    protected $fillable = ['zone_name','company_id' ,'zone_code','is_active'];

    protected static function booted()
    {
        static::created(function ($zone) {
            if( $zone->id >0 &&  $zone->id <= 9)
            {
                $code = '00'.($zone->id);
            }
            else if($zone->id >9 && $zone->id <= 99)
            {
                $code = '0'.$zone->id; 
            }
            else 
            {
                $code = $zone->id;   
            }
            $zone->zone_code = $code;
            $zone->save();
        });
    }
}
