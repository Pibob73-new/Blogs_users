<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

class Blog extends Model
{
    use AsSource, Filterable, Attachable;
    
    protected $table = "blogs";
    protected $fillable = [
        'title',
        'text',
    ];

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
