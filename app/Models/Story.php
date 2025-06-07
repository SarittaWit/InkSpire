<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// app/Models/Story.php

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'content', 'user_id', 'category_id', 'evaluation_count',
        'published_at', 'season', 'description', 'end_date', 'status'
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function favourites()
    {
        return $this->belongsToMany(User::class, 'favourites');
    }


    public function evaluations()
    {
        return $this->belongsToMany(User::class, 'evaluations')->withPivot('evaluated_at');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
