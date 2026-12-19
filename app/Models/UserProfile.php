<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $fillable = ['user_id','phone','city','state','education_level','qualification','skills','career_interests','career_goal','resume_path'];
    protected function casts(): array { return ['skills' => 'array', 'career_interests' => 'array']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
