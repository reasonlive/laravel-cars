<?php

namespace App\Http\Controllers\site;

use App\Enums\Tickets\TicketStatus;
use App\Enums\Tickets\TicketType;
use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\UserAuto;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index()
    {

    }

    public function store(Request $request)
    {
        //return response()->json($request->all());
        if (!$user = Auth::user()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        try {
            $car = null;
            if ($request->carId) {
                $car = UserAuto::query()->find((int)$request->carId)->firstOrFail();
            }

            $shop = Shop::find($request->shopId);
            $ticketType = TicketType::from((int)$request->type);

            $savedMedia = [];
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    if ($file->getSize() > 1024 * 1024 * 2) {
                        return response()->json(['success' => false, 'error' => 'Картинка должна быть не более 2мб']);
                    }

                    $path = 'uploads/media/' . uniqid() . '.' . $file->getClientOriginalExtension();
                    Storage::disk('public')->put($path, file_get_contents($file));
                    $savedMedia[] = $path;
                }
            }


            $ticket = Ticket::create([
                'name' => TicketType::getName($ticketType) . ' (' . ($request->name ?? $user->getFullName()) . ')',
                'phone' => $request->phone ?? $user->phone,
                'user_auto_id' => $car?->id,
                'shop_id' => $shop?->id,
                'type' => $ticketType->value,
                'status' => TicketStatus::NEW->value,
                'media' => $savedMedia,
                'description' => $request->description,
                'user_id' => $user->id
            ]);

            return response()->json(['success' => true, 'ticket' => $ticket]);
        }
        catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            $ticket = Ticket::query()->find((int)$request->ticketId)->firstOrFail();
            $user = Auth::user();

            if ($request->message) {
                TicketComment::query()->create([
                    'ticket_id' => $ticket->id,
                    'title' => $user->getFullName(),
                    'message' => $request->message,
                    'type' => 'USER'
                ]);
            }

            return response()->json(['success' => true]);
        }
        catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
