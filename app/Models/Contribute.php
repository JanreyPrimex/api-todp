<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contribute extends Model
{
    use HasFactory;

    protected $table = 'contributes';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'organization',
        'request_type',
        'message',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
