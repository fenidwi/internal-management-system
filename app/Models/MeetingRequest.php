<?php

// app/Models/MeetingRequest.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_name',
        'email',
        'whatsapp_number',
        'project_brief',
        'meeting_schedule',
        'status',
        'converted_user_id'
    ];

    public function convertedUser()
    {
        return $this->belongsTo(User::class, 'converted_user_id');
    }
}