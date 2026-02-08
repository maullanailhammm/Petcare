<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Hanya admin yang bisa CRUD services
    public function index(Request $req)
    {
        $query = Service::query();

        if ($req->status) {
            $query->where('status', $req->status);
        }

        $query->orderBy($req->sortBy ?? 'id', $req->orderBy ?? 'desc');
        return $query->paginate($req->limit ?? 10);
    }

    public function show($uuid)
    {
        $service = Service::where('uuid', $uuid)->firstOrFail();
        return $service;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|integer|min:0',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $service = Service::create($data);
        return response()->json($service, 201);
    }

    public function update(Request $request, $uuid)
    {
        $service = Service::where('uuid', $uuid)->firstOrFail();

        $data = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|integer|min:0',
            'status'      => 'sometimes|in:active,inactive',
        ]);

        $service->fill($data)->save();
        return response()->json($service->refresh());
    }

    public function destroy($uuid)
    {
        $service = Service::where('uuid', $uuid)->firstOrFail();
        $service->delete();
        return response()->json(['message' => 'Service deleted successfully']);
    }
}
