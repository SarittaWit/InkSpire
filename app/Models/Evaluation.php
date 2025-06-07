<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = ['user_id', 'story_id', 'rating', 'evaluated_at'];

    public $timestamps = false; // لأن ما عندكش created_at أو updated_at

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function story() {
        return $this->belongsTo(Story::class);
    }
    
}
