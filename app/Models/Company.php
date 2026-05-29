<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_company'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function graduates()
    {
        return $this->belongsToMany(Graduate::class,'company_graduates')->withPivot('area_company');
    }
}