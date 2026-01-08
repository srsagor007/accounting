<?php

namespace App\Models;
use App\Traits\CommonAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Donor extends Model
{
    use HasFactory,CommonAttributes;

    protected $fillable = ['donor_name','company_id','donor_code', 'donor_person', 'donor_type','phone_no','address','email','website','is_active'];

    protected static function booted()
    {
        static::created(function ($donor) {
            if( $donor->id >0 &&  $donor->id <= 9)
            {
                $code = '00'.($donor->id);
            }
            else if($donor->id >9 && $donor->id <= 99)
            {
                $code = '0'.$donor->id; 
            }
            else 
            {
                $code = $donor->id;   
            }
            $donor->donor_code = $code;
            $donor->save();
        });
    }

}
