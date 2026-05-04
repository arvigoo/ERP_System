<?php

namespace App\Modules\Approval\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\User\Models\User;

class Approval extends Model
{
    protected $fillable = [
        'module', 'reference_id', 'status', 
        'requested_by', 'approved_by', 'approved_at', 'notes'
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}