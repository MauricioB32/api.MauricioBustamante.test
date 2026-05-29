<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Title extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_title'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function graduates()
    {
        return $this->belongsToMany(Graduate::class,'title_graduates');
    }
}