<?php

namespace App\Modules\Post\Models;

use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    use HasFactory;

    protected $table = 'posts';

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'thumbnail',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): \Database\Factories\PostFactory|\Illuminate\Database\Eloquent\Factories\Factory
    {
        return \Database\Factories\PostFactory::new();
    }
}
