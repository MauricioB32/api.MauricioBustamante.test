<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Graduate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'city_id'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function areas()
    {
        return $this->belongsToMany(Area::class,'area_graduates');
    }

    public function titles()
    {
        return $this->belongsToMany(Title::class,'title_graduates');
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class,'company_graduates')->withPivot('area_company');
    }
}