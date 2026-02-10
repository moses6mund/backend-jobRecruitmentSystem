<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'position',
        'resume',
        'resume_score',
        'final_score',
        'status'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function panelists()
    {
        return $this->belongsToMany(
            User::class,
            'panelist_applications'
        )->withPivot('comments')->withTimestamps();
    }
}
