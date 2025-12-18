<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectItem extends Model
{
   use HasFactory, HasUuids;

    protected $fillable = [
        'project_id', 'service_id', 'item_name',
        'price_at_deal', 'quantity', 'subtotal', 'notes'
    ];

    protected static function boot() {
        parent::boot();
        static::saved(function ($item) { $item->project->recalculateTotal(); });
        static::deleted(function ($item) { $item->project->recalculateTotal(); });
    }

    public function project() {
        return $this->belongsTo(Project::class);
    }

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
