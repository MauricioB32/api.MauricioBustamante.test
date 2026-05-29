<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company_graduate extends Model
{
    use HasFactory;

    protected $table = 'company_graduates';

    protected $fillable = [
        'area_company',
        'graduate_id',
        'company_id'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function graduate()
    {
        return $this->belongsTo(Graduate::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}