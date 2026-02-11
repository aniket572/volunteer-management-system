<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VolunteerResource;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VolunteerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Volunteer::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $volunteers = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => VolunteerResource::collection($volunteers->items()),
            'pagination' => [
                'current_page' => $volunteers->currentPage(),
                'last_page' => $volunteers->lastPage(),
                'per_page' => $volunteers->perPage(),
                'total' => $volunteers->total(),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|regex:/^[A-Za-z\s]+$/',
            'email' => 'required|email|max:255|unique:volunteers,email',
            'country_code' => 'required|string|max:10|regex:/^\+[1-9]\d{0,3}$/',
            'mobile' => 'required|string|size:10|regex:/^[6-9]\d{9}$/',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:active,inactive',
        ], [
            'name.regex' => 'Name should contain only alphabets and spaces',
            'mobile.size' => 'Mobile number must be exactly 10 digits',
            'mobile.regex' => 'Mobile number must start with 6, 7, 8, or 9',
            'country_code.regex' => 'Country code must start with + followed by digits',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'email', 'country_code', 'mobile', 'status']);
        $data['status'] = $data['status'] ?? 'active';

        // Handle image upload
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('volunteers', $imageName, 'public');
            $data['profile_image'] = $imagePath;
        }

        $volunteer = Volunteer::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Volunteer created successfully',
            'data' => new VolunteerResource($volunteer)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $volunteer = Volunteer::find($id);

        if (!$volunteer) {
            return response()->json([
                'success' => false,
                'message' => 'Volunteer not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new VolunteerResource($volunteer)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $volunteer = Volunteer::find($id);

        if (!$volunteer) {
            return response()->json([
                'success' => false,
                'message' => 'Volunteer not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:100|regex:/^[A-Za-z\s]+$/',
            'email' => 'sometimes|required|email|max:255|unique:volunteers,email,' . $id,
            'country_code' => 'sometimes|required|string|max:10|regex:/^\+[1-9]\d{0,3}$/',
            'mobile' => 'sometimes|required|string|size:10|regex:/^[6-9]\d{9}$/',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:active,inactive',
        ], [
            'name.regex' => 'Name should contain only alphabets and spaces',
            'mobile.size' => 'Mobile number must be exactly 10 digits',
            'mobile.regex' => 'Mobile number must start with 6, 7, 8, or 9',
            'country_code.regex' => 'Country code must start with + followed by digits',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'email', 'country_code', 'mobile', 'status']);

        // Handle image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($volunteer->profile_image) {
                Storage::disk('public')->delete($volunteer->profile_image);
            }

            $image = $request->file('profile_image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('volunteers', $imageName, 'public');
            $data['profile_image'] = $imagePath;
        }

        $volunteer->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Volunteer updated successfully',
            'data' => new VolunteerResource($volunteer->fresh())
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $volunteer = Volunteer::find($id);

        if (!$volunteer) {
            return response()->json([
                'success' => false,
                'message' => 'Volunteer not found'
            ], 404);
        }

        // Delete image if exists
        if ($volunteer->profile_image) {
            Storage::disk('public')->delete($volunteer->profile_image);
        }

        $volunteer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Volunteer deleted successfully'
        ]);
    }

    /**
     * Toggle volunteer status
     */
    public function toggleStatus($id)
    {
        $volunteer = Volunteer::find($id);

        if (!$volunteer) {
            return response()->json([
                'success' => false,
                'message' => 'Volunteer not found'
            ], 404);
        }

        $volunteer->status = $volunteer->status === 'active' ? 'inactive' : 'active';
        $volunteer->save();

        return response()->json([
            'success' => true,
            'message' => 'Volunteer status updated successfully',
            'data' => new VolunteerResource($volunteer)
        ]);
    }

    /**
     * Get dashboard statistics
     */
    public function statistics()
    {
        $total = Volunteer::count();
        $active = Volunteer::where('status', 'active')->count();
        $inactive = Volunteer::where('status', 'inactive')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $total,
                'active' => $active,
                'inactive' => $inactive,
            ]
        ]);
    }
}
