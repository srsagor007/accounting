<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
  
    protected $fillable = ['company_name', 'company_address', 'contact_number', 'company_logo', 'company_website',
     'land_phone_number', 'email','is_active','company_address_two',
     'company_address_three','financial_start_month','booking_start_date','registration_no','home_currency','no_of_decimal_places'];

     protected $appends = ['company_photo'];
     protected $casts = [
        'booking_start_date' => 'date',
    ];

     public function getCompanyPhotoAttribute()
     {
         return $this->company_logo && file_exists("storage/{$this->company_logo}")
             ? asset("storage/{$this->company_logo}")
             : '';
             // : asset('theme/media/avatars/avatar3.jpg');
     }
}
