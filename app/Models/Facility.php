<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = ['code', 'name', 'is_vital'];
    protected $casts = ['is_vital' => 'boolean'];

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}