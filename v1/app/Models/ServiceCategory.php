<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServiceCategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'platform_id',
        'name',
        'code',
        'description',
        'featured_image',
    ];

    /**
     * The booster services associated with the category.
     */
    public function boosterServices(): BelongsToMany
    {
        return $this->belongsToMany(BoosterService::class, 'booster_service_category')->withTimestamps();
    }

    /**
     * Platform that owns the category.
     */
    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
