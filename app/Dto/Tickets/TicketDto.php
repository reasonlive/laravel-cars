<?php

namespace App\Dto\Tickets;

use App\Enums\Tickets\TicketStatus;
use App\Enums\Tickets\TicketType;
use App\Models\Ticket;
use Illuminate\Support\Collection;
use Traversable;

class TicketDto
{
    public int $id;
    public string|null $number;
    public string|null $name;
    public string|null $phone;
    public string|null $email;
    public string $status;
    public string|null $description;
    public string $type;
    public string $date;
    public array $media = [];
    public array|Collection $comments;
    public array|Collection|null $auto;
    public array|Collection|null $service;

    public function __construct(Ticket $ticket)
    {
        $this->id = $ticket->id;
        $this->number = $ticket->number;
        $this->name = $ticket->name;
        $this->phone = $ticket->phone;
        $this->email = $ticket->email;
        $this->status = TicketStatus::getName($ticket->status);
        $this->description = $ticket->description;
        $this->type = TicketType::getName($ticket->type);
        $this->date = $ticket->created_at;

        $comments = $ticket->comments('user')->get();
        foreach ($comments as $comment) {
            $this->comments[] = [
                'title' => $comment->title,
                'message' => $comment->message,
                'date' => $comment->created_at,
                'belong_to' => $comment->type,
            ];
        }

        if ($ticket->car?->id) {
            $this->auto = [
                'brand' => $ticket->car->brand,
                'model' => $ticket->car->model,
                'description' => $ticket->car->description,
                'body_type' => $ticket->car->getBodyType(),
                'color' => $ticket->car->color,
                'reg_number' => $ticket->car->reg_number,
                'vin' => $ticket->car->vin,
                'year' => $ticket->car->year,
                'mileage' => $ticket->car_mile,
                'privod' => $ticket->car->privod,
                'kpp' => $ticket->car->getKpp('eng'),

                'engine_name' => $ticket->car->engine_name,
                'engine_power' => $ticket->car->engine_power,
                'engine_type' => $ticket->car->getEngineType('eng'),
                'engine_volume' => $ticket->car->engine_vol,

                'view_date' => $ticket->car->date_view,
                'update_oil_date' => $ticket->car->date_update_oil,
            ];
        }

        if ($ticket->service?->id) {
            $this->service = [
                'name' => $ticket->service->name,
                'city' => $ticket->service->city,
                'address' => $ticket->service->address,
                'phone' => $ticket->service->phone
            ];
        }

        if (count($ticket->media)) {
            foreach ($ticket->media as $path) {
                $this->media[] = asset($path);
            }
        }
    }

    public static function map(mixed $tickets): array
    {
        $list = [];
        if (!$tickets instanceof Traversable) {
             return $list;
        }

        foreach ($tickets as $ticket) {
            $list[] = new TicketDto($ticket);
        }

        return $list;
    }
}
