<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'body',
        'featured_image',
        'status',
        'approved_by',
        'approved_at'
    ];
    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function categories():BelongsToMany{
        return $this->belongsToMany(Category::class);
    }
}
