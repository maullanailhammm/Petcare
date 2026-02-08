<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pet;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $req)
    {
        $user = auth()->user();
        $query = Appointment::with(['pet','user']);

        // User hanya bisa melihat appointment miliknya, admin bisa melihat semua
        if ($user && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($req->status) {
            $query->where('status', $req->status);
        }
        if ($req->service) {
            $query->where('service', $req->service);
        }
        if ($req->pet_uuid) {
            $pet = Pet::where('uuid', $req->pet_uuid)->first();
            if ($pet) {
                $query->where('pet_id', $pet->id);
            }
        }

        $query->orderBy($req->sortBy ?? 'id', $req->orderBy ?? 'desc');
        return $query->paginate($req->limit ?? 10);
    }

    public function show($uuid)
    {
        $user = auth()->user();
        $appointment = Appointment::with(['pet','user'])->where('uuid', $uuid)->first();

        if (!$appointment) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        // User hanya bisa lihat appointment miliknya, admin bisa lihat semua
        if ($user && !$user->isAdmin() && $appointment->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $appointment;
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'pet_uuid'     => 'nullable|string',
            'pet_name'     => 'nullable|string',
            'owner_name'   => 'nullable|string',
            'service'      => 'required|in:grooming,vaccination,checkup,treatment',
            'scheduled_at' => 'required|date',
            'notes'        => 'nullable|string'
        ]);

        // Tentukan pet: gunakan UUID jika ada, jika tidak buat dari nama/owner (untuk user yang login)
        if (!empty($data['pet_uuid'])) {
            // Izinkan user membuat appointment untuk pet mana saja selama UUID valid.
            // Jika ingin tetap mengikat ke pemilik tertentu, atur logika di sini.
            $pet = Pet::where('uuid', $data['pet_uuid'])->firstOrFail();
        } else {
            if (empty($data['pet_name']) || empty($data['owner_name'])) {
                return response()->json(['message' => 'Pet name and owner name are required when pet_uuid is not provided'], 422);
            }
            $pet = new Pet([
                'name'       => $data['pet_name'],
                'species'    => 'other',
                'owner_name' => $data['owner_name'],
                'status'     => 'pending',
                'user_id'    => $user->id,
            ]);
            // Karena skema awal pets masih memiliki kolom wajib 'price' tanpa default,
            // pastikan terisi agar insert tidak gagal.
            $pet->service = 'grooming';
            $pet->price = 0;
            $pet->save();
        }

        // Derive price from service if not supplied
        $priceMap = [
            'grooming'    => 45000,
            'vaccination' => 40000,
            'checkup'     => 35000,
            'treatment'   => 60000,
        ];
        $price = $priceMap[$data['service']] ?? 0;

        $appointment = Appointment::create([
            'pet_id'       => $pet->id,
            'user_id'      => $user->id,
            'service'      => $data['service'],
            'scheduled_at' => $data['scheduled_at'],
            'price'        => $price,
            'status'       => 'pending',
            'notes'        => $data['notes'] ?? null,
        ]);

        return response()->json($appointment->load(['pet','user']), 201);
    }

    public function update(Request $request, $uuid)
    {
        $user = auth()->user();
        $appointment = Appointment::where('uuid', $uuid)->firstOrFail();

        // User hanya bisa update appointment miliknya, admin bisa update semua
        if (!$user->isAdmin() && $appointment->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'service'      => 'sometimes|in:grooming,vaccination,checkup,treatment',
            'scheduled_at' => 'sometimes|date',
            'price'        => 'sometimes|integer',
            'status'       => 'sometimes|in:pending,in_progress,done,canceled',
            'notes'        => 'nullable|string'
        ]);

        $appointment->fill($data)->save();
        return response()->json($appointment->refresh()->load(['pet','user']));
    }

    public function destroy($uuid)
    {
        $user = auth()->user();
        $appointment = Appointment::where('uuid', $uuid)->first();

        if (!$appointment) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        // User hanya bisa delete appointment miliknya, admin bisa delete semua
        if (!$user->isAdmin() && $appointment->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $appointment->delete();
        return response()->json(['message' => 'Deleted Successfully']);
    }
}
