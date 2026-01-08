<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CommonAttributes;
use App\Concerns\Support;

class Theme extends Model
{
    use HasFactory , CommonAttributes , Support;
    protected $fillable = ['theme_name','company_id' ,'theme_code','is_active'];

    protected static function booted()
    {
        static::created(function ($theme) {
            if( $theme->id >0 &&  $theme->id <= 9)
            {
                $code = '0'.($theme->id);
            }
            else 
            {
                $code = $theme->id;   
            }
            $theme->theme_code = $code;
            $theme->save();
        });
    }
}
