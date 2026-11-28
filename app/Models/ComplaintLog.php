<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintLog extends Model
{
    protected $fillable = ['complaint_id', 'actor_id', 'status', 'notes'];

    public function complaint() { return $this->belongsTo(Complaint::class); }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
}