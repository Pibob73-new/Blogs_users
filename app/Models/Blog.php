<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    protected $table = "blogs";
    protected $fillable = [
        'title',
        'text',
    ];

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
