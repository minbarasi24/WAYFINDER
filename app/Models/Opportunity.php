<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Opportunity extends Model
{
    protected $fillable = [
        'title','slug','organization','category','employment_type','location',
        'description','eligibility_summary','application_url','published_at',
        'application_deadline','status','created_by'
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'application_deadline' => 'date'];
    }

    public function applications(): HasMany { return $this->hasMany(Application::class); }
    public function savedBy(): BelongsToMany { return $this->belongsToMany(User::class, 'saved_opportunities')->withTimestamps(); }
}
