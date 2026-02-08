<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index(Request $req)
    {
        $user = auth()->user();
        $query = Pet::query();

        // User hanya bisa melihat pet miliknya, admin bisa melihat semua
        if ($user && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($req->search) {
            $query->where('name', 'like', "%$req->search%")
                  ->orWhere('owner_name', 'like', "%$req->search%");
        }

        $sortBy = $req->sortBy ?? 'id';
        $orderBy = $req->orderBy ?? 'desc';
        $query->orderBy($sortBy, $orderBy);

        $limit = $req->limit ?? 5;
        return $query->paginate($limit);
    }

    public function show($uuid)
    {
        $user = auth()->user();
        $pet = Pet::where('uuid', $uuid)->first();

        if (!$pet) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        // User hanya bisa lihat pet miliknya, admin bisa lihat semua
        if ($user && !$user->isAdmin() && $pet->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $pet;
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'       => 'required|string',
            'species'    => 'required|in:cat,dog,bird,other',
            'owner_name' => 'nullable|string',
            'status'     => 'nullable|in:pending,in_progress,done,canceled',
            'image'      => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('pets', 'public');
        }

        // Auto-assign user_id dari user yang login
        $data['user_id'] = $user->id;

        // Karena skema awal tabel masih punya kolom price & service (wajib),
        // kita isi dengan nilai default agar tidak mengganggu flow baru
        $pet = new Pet($data);
        if (!isset($pet->service)) {
            $pet->service = 'grooming';
        }
        if (!isset($pet->price)) {
            $pet->price = 0;
        }

        $pet->save();

        return response()->json($pet->refresh(), 201);
    }

    public function update(Request $request, $uuid)
    {
        $user = auth()->user();
        $pet = Pet::where('uuid', $uuid)->firstOrFail();

        // User hanya bisa update pet miliknya, admin bisa update semua
        if (!$user->isAdmin() && $pet->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'name'       => 'sometimes|string',
            'species'    => 'sometimes|in:cat,dog,bird,other',
            'owner_name' => 'sometimes|string|nullable',
            'status'     => 'sometimes|in:pending,in_progress,done,canceled',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }
            $data['image'] = $request->file('image')->store('pets', 'public');
        }

        $fields = ['name','species','owner_name','status','image'];
        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                $pet->{$field} = $data[$field];
            }
        }

        $pet->save();

        return response()->json($pet->refresh());
    }

    public function destroy($uuid)
    {
        $user = auth()->user();
        $pet = Pet::where('uuid', $uuid)->first();

        if (!$pet) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        // User hanya bisa delete pet miliknya, admin bisa delete semua
        if (!$user->isAdmin() && $pet->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $pet->delete();

        return response()->json(['message' => 'Deleted Successfully']);
    }
}
