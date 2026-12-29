<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use Auditable, HasFactory;

    protected $fillable = [
        'name',
    ];

    public function championships(): HasMany
    {
        return $this->hasMany(Championship::class);
    }
}
