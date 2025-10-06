<?php

namespace App\Http\Controllers\Api;

use App\Dto\Tickets\TicketDto;
use App\Enums\Tickets\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\RequiredIf;
use Symfony\Component\HttpFoundation\Response;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->timestamp_from;
        $to = $request->timestamp_to;
        //return response()->json(Carbon::createFromTimestamp($to)->toDateTimeString());
        //now()->setTimestamp($to)->toDate

        if ($from || $to) {
            if ($from && $to) {
                $tickets = Ticket::query()
                    ->where('created_at', '>=', Carbon::createFromTimestamp($from)->toDateTimeString())
                    ->where('created_at', '<=', Carbon::createFromTimestamp($to)->toDateTimeString());
            }
            else if ($from) {
                $tickets = Ticket::query()
                    ->where(
                        'created_at',
                        '>=',
                        Carbon::createFromTimestamp($from)->toDateTimeString()
                    );
            }
            else {
                $tickets = Ticket::query()
                    ->whereDate(
                        'created_at',
                        '<=',
                        Carbon::createFromTimestamp($to)->toDateTimeString()
                    );
            }

            $tickets = $tickets->get();
        }
        else {
            $tickets = Ticket::all();
        }

        return response()->json(['success' => true, 'data' => TicketDto::map($tickets)], 200);
    }

    public function show(string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json(['message' => 'User Auto not found'], 404);
        }

        return response()->json(['data' => $ticket], 200);
    }

    public function update(Request $request)
    {
        if ($request->acceptsJson()) {
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer|exists:tickets,id',
                'number' => 'nullable|integer',
                'title' => new RequiredIf(!empty($request->message)),
                'status' => 'nullable|in:' . implode(',', TicketStatus::values()),
                'message' => new RequiredIf(!empty($request->title)),
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            $props = $validator->getData();
            //return response()->json($props, 200);

            if (!$ticket = Ticket::find($props['id'])) {
                return response()->json(['success' => false, 'error' => 'Ticket not found'], 404);
            }

            if (isset($props['status'])) {
                $ticket->status = strtoupper($props['status']);
            }

            if (isset($props['number'])) {
                $ticket->number = $props['number'];
            }

            if (isset($props['title']) && isset($props['message'])) {
                TicketComment::query()->create([
                    'ticket_id' => $ticket->id,
                    'title' => $props['title'],
                    'message' => $props['message'],
                    'type' => 'ADMIN'
                ]);
            }

            if ($ticket->save()) {
                return response()->json(['success' => true], 200);
            }
            else {
                return response()->json(['success' => false, 'error' => 'Ticket could not be updated'], 500);
            }
        }
        else {
            return response()->json([
                'success' => false,
                'error' => 'Content-Type must be application/json'
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}
