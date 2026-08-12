<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    /**
     * Store a newly created service.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0',
            'price_type' => 'required|in:fixed,hourly,starting',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $profile = ServiceProvider::where('user_id', Auth::id())->firstOrFail();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_service_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/services'), $filename);
            $imagePath = 'uploads/services/' . $filename;
        }

        Service::create([
            'provider_id' => $profile->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'price_type' => $request->price_type,
            'image' => $imagePath,
        ]);

        return response()->json(['success' => true, 'message' => 'Service added successfully! It is now visible to customers.']);
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0',
            'price_type' => 'required|in:fixed,hourly,starting',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $profile = ServiceProvider::where('user_id', Auth::id())->firstOrFail();
        $service = Service::where('id', $id)->where('provider_id', $profile->id)->firstOrFail();

        $imagePath = $service->image;
        if ($request->hasFile('image')) {
            // Delete old image
            if ($service->image && file_exists(public_path($service->image))) {
                @unlink(public_path($service->image));
            }

            $file = $request->file('image');
            $filename = time() . '_service_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/services'), $filename);
            $imagePath = 'uploads/services/' . $filename;
        }

        $service->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'price_type' => $request->price_type,
            'image' => $imagePath,
        ]);

        return response()->json(['success' => true, 'message' => 'Service updated successfully!']);
    }

    /**
     * Remove the specified service.
     */
    public function destroy($id)
    {
        $profile = ServiceProvider::where('user_id', Auth::id())->firstOrFail();
        $service = Service::where('id', $id)->where('provider_id', $profile->id)->firstOrFail();
        
        // Delete image
        if ($service->image && file_exists(public_path($service->image))) {
            @unlink(public_path($service->image));
        }
        
        $service->delete();

        return response()->json(['success' => true, 'message' => 'Service deleted successfully.']);
    }
}
