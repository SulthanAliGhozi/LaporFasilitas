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
            if ($ticket->technician_id && ($ticket->isDirty('technician_id') || blank($ticket->technician_name))) {
                $tech = Technician::where('user_id', $ticket->technician_id)->first();
                if ($tech) {
                    $ticket->technician_name = "{$tech->name} ({$tech->specialty})";
                } elseif ($user = User::find($ticket->technician_id)) {
                    $ticket->technician_name = $user->name;
                }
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
