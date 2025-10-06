<?php

namespace App\Models;

use App\Enums\Tickets\TicketType;
use App\Models\Traits\DateTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;
    use DateTrait;

    protected $table = 'tickets';

    protected $guarded = [];

    /* structure of comments
     * admin => array([date, name, text, type])
     * user => array([date, name, text, type])
     * */
    protected $casts = [
        'media' => 'array',
        'comments' => 'array',
    ];


    public function getNumber(): string
    {
        $number = '№';
        if ($this->number) {
            $number .= $this->number;
        }
        else {
            $number .= $this->id;
        }

        return $number;
    }

    public function getName(): string
    {
        return $this->name ?? $this->getType();
    }

    public function getStatus(): string
    {
        return \App\Enums\Tickets\TicketStatus::getName($this->status);
    }

    public function getType(): string
    {
        return TicketType::getName($this->type);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(UserAuto::class, 'user_auto_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Shop::class, 'shop_id');
    }

    public function comments(string $role = 'user'): HasMany
    {
        return $this
            ->hasMany(TicketComment::class, 'ticket_id')
            ->where('type', strtoupper($role));
    }
}
