<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TeamController extends Controller
{
    public function index(Request $req)
    {
        $query = Team::query();

        if ($req->role) {
            $query->where('role', $req->role);
        }

        if ($req->status) {
            $query->where('status', $req->status);
        }

        $query->orderBy($req->sortBy ?? 'id', $req->orderBy ?? 'desc');
        return $query->paginate($req->limit ?? 10);
    }

    public function show($uuid)
    {
        $team = Team::where('uuid', $uuid)->firstOrFail();
        return $team;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'role' => 'required|in:dokter_hewan,groomer,vaksinasi,perawat_hewan',
            'bio' => 'nullable|string',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120' // 5MB max
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        // Handle file upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/team', $filename);
            $data['photo'] = 'storage/team/' . $filename;
        }

        $team = Team::create($data);
        return response()->json($team, 201);
    }

    public function update(Request $request, $uuid)
    {
        $team = Team::where('uuid', $uuid)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'role' => 'sometimes|in:dokter_hewan,groomer,vaksinasi,perawat_hewan',
            'bio' => 'nullable|string',
            'specialization' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'status' => 'sometimes|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120' // 5MB max
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        // Handle file upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($team->photo) {
                $oldPath = str_replace('storage/', 'public/', $team->photo);
                Storage::delete($oldPath);
            }

            $file = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/team', $filename);
            $data['photo'] = 'storage/team/' . $filename;
        }

        $team->fill($data)->save();
        return response()->json($team->refresh());
    }

    public function destroy($uuid)
    {
        $team = Team::where('uuid', $uuid)->firstOrFail();

        // Delete photo if exists
        if ($team->photo) {
            $oldPath = str_replace('storage/', 'public/', $team->photo);
            Storage::delete($oldPath);
        }

        $team->delete();
        return response()->json(['message' => 'Team member deleted successfully']);
    }
}
