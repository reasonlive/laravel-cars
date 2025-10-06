<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\UserAuto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Basket;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        return view('site.profile.index');
    }

    public function notifications()
    {
        return view('site.profile.notifications');
    }

    public function points()
    {
        return view('site.profile.points');
    }

    public function garage()
    {

        return view('site.profile.garage', [
            'myAutos' => UserAuto::where('user_id', Auth::id())->get()
        ]);
    }

    public function garageAdd()
    {
        return view('site.profile.garage.add');
    }

    public function requests()
    {
        $tickets = Ticket::query()->with(['car' => fn($q) => $q->where('user_autos.user_id', Auth::id())])->get();
        return view('site.profile.requests', compact('tickets'));
    }

    public function repair()
    {
        return view('site.profile.repair');
    }

    public function support()
    {
        return view('site.profile.support');

    }

    public function myCar(UserAuto $userAuto)
    {
        return view('site.profile.garage.my_car', compact('userAuto'));
    }

    public function ticket(Ticket $ticket)
    {
        return view('site.profile.pages.requests.ticket', compact('ticket'));
    }

    public function changeProfile(Request $request): JsonResponse
    {
        $type = $request->input('type', 'no');

        $validData = [
            'middle_name' => 'nullable|string|max:255',
            'type' => 'required|in:yes,no,email,phone',
        ];

        if ($type === 'yes') {
            $validData['name'] = 'required|string|max:255';
            $validData['first_name'] = 'required|string|max:255';
        }

        if ($type === 'email') {
            $validData['email'] = 'required|string|max:255|email|unique:users,email,' . Auth::id();
        }

        if ($type === 'phone') {
            $validData['phone'] = 'required|string|max:255';
        }

        try {
            $validated = $request->validate($validData);
            $user = Auth::user();

            $updateData = [
                'middle_name' => $validated['middle_name'] ?? null,
            ];

            if ($type === 'yes') {
                $updateData['name'] = $validated['name'];
                $updateData['first_name'] = $validated['first_name'];
            }

            if ($type === 'email') {
                $updateData['email'] = $validated['email'];
            }

            if ($type === 'phone') {
                $updateData['phone'] = $validated['phone'];
            }

            $user->update($updateData);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function uploadImage(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
            ]);

            $file = $request->file('image');

            $fileName = uniqid() . '_' . $file->getClientOriginalName();

            $filePath = $file->storeAs('profile_images', $fileName, 'public');


            $oldProfilePicture = Auth::user();
            if ($oldProfilePicture && $oldProfilePicture->image) {
                Storage::disk('public')->delete($oldProfilePicture->image);
                $oldProfilePicture->delete();
            }

            $oldProfilePicture->image = $filePath;
            $oldProfilePicture->save();

            return response()->json([
                'success' => true,
                'url' => asset('storage/' . $filePath),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function saveCar(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'car_mile' => 'nullable|integer',
            'privod' => 'nullable|string|max:3',
            'engine_type' => 'nullable|string|max:255',
            'engine_vol' => 'nullable|numeric',
            'engine_power' => 'nullable|numeric',
            'engine_name' => 'nullable|string|max:255',
            'kpp' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'type_kuzov' => 'nullable|integer|min:0',
            'color' => 'nullable|string|max:255',
            'reg_number' => 'nullable|string|max:255',
            'vin' => 'required|string|max:255',
            'media' => 'nullable|array',
            'media.*' => 'nullable|mimes:jpeg,png,jpg,gif,mp4,webp|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $savedMedia = [];
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    $path = 'uploads/media/' . uniqid() . '.' . $file->getClientOriginalExtension();
                    Storage::disk('public')->put($path, file_get_contents($file));
                    $savedMedia[] = $path;
                }
            }

            UserAuto::create([
                'user_id' => auth()->guard('web')->id(),
                'brand' => $request->brand,
                'model' => $request->model,
                'year' => $request->year,
                'car_mile' => $request->car_mile,
                'privod' => $request->privod,
                'engine_type' => $request->engine_type,
                'engine_vol' => $request->engine_vol,
                'engine_power' => $request->engine_power,
                'engine_name' => $request->engine_name,
                'type_kuzov' => $request->type_kuzov,
                'reg_number' => $request->reg_number,
                'vin' => $request->vin,
                'kpp' => $request->kpp,
                'color' => $request->color,
                'description' => $request->description,
                'media' => $savedMedia,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Автомобиль успешно добавлен в гараж!'
            ]);
        } catch (\Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при сохранении данных: ' . $e->getMessage()
            ]);
        }
    }
}
