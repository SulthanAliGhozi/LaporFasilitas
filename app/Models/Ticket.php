<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_code',
        'user_id',
        'location_id',
        'category_id',
        'title',
        'description',
        'photo_path',
        'priority',
        'status',
        'technician_name',
        'technician_id',
        'due_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Ticket $ticket): void {
            if (! $ticket->technician_id) {
                if ($ticket->isDirty('technician_id')) {
                    $ticket->technician_name = null;
                }
            } elseif ($ticket->isDirty('technician_id') || blank($ticket->technician_name)) {
                $tech = Technician::where('user_id', $ticket->technician_id)->first();
                if ($tech) {
                    $ticket->technician_name = "{$tech->name} ({$tech->specialty})";
                } elseif ($user = User::find($ticket->technician_id)) {
                    $ticket->technician_name = $user->name;
                }
            }

            if ($ticket->category_id && (blank($ticket->due_at) || ($ticket->isDirty('category_id') && ! $ticket->isDirty('due_at')))) {
                $category = Category::find($ticket->category_id);
                if ($category) {
                    $baseTime = $ticket->created_at ?? now();
                    $ticket->due_at = $baseTime->copy()->addHours($category->sla_hours);
                }
            }

            if ($ticket->status === 'resolved' && blank($ticket->resolved_at)) {
                $ticket->resolved_at = now();
            } elseif ($ticket->status !== 'resolved' && $ticket->isDirty('status')) {
                $ticket->resolved_at = null;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function logs()
    {
        return $this->hasMany(TicketLog::class)->orderBy('created_at');
    }
}
