<?php

namespace App\Models;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class project extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'project_code', 'client_id', 'title', 'description',
        'grand_total', 'total_paid', 'payment_status', 'project_status',
        'start_date', 'deadline'
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($project) {
            if (empty($project->project_code)) {
                $prefix = 'PRJ-' . date('Ym') . '-';
                $last = self::where('project_code', 'like', $prefix . '%')->orderBy('project_code', 'desc')->first();
                $num = $last ? intval(substr($last->project_code, -3)) + 1 : 1;
                $project->project_code = $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function items() {
        return $this->hasMany(ProjectItem::class);
    }

    public function recalculateTotal() {
        $this->grand_total = $this->items()->sum('subtotal');
        $this->save();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
