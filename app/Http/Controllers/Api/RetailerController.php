<?php

namespace App\Http\Controllers\Api;

use App\Models\RetailerImage;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Retailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
class RetailerController extends Controller

{
    // ✅ GET – Retailers List
    public function index()
    {
        $retailers = Retailer::where('agent_id', auth()->id())
            ->select('id','name','mobile','is_active')
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'data' => $retailers
        ]);
    }

    // ✅ GET – Retailer Details
    public function show($id)
    {
        $retailer = Retailer::with('images')->where('agent_id', auth()->id())
            ->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $retailer->id,
                'name' => $retailer->name,
                'mobile' => $retailer->mobile,
                'shop_name' => $retailer->shop_name,
                'type' => $retailer->type,
                'address' => $retailer->address,
                'city' => $retailer->city,
                'state' => $retailer->state,
                'lat' => $retailer->lat,
                'lng' => $retailer->lng,
                'images' => $retailer->images->map(fn($img) =>
                asset('public/storage/'.$img->image)
                )
            ]
        ]);
    }

    // ✅ POST – Add Retailer
    public function store(Request $request)
    {

        $request->validate([
            'name'   => 'required|string|max:100',
            'mobile' => 'required|string|max:15',
            'type'   => 'required|string|max:50',
            'images'   => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

       // return $request->all();

        DB::beginTransaction();
        $uploadedPaths = [];

        try {

            $retailer = Retailer::create([
                'agent_id'  => auth()->id(),
                'name'      => $request->name,
                'mobile'    => $request->mobile,
                'shop_name' => $request->shop_name,
                'type'      => $request->type,
                'address'   => $request->address,
                'city'      => $request->city,
                'state'     => $request->state,
                'lat'       => $request->lat,
                'lng'       => $request->lng,
                'is_active' => $request->is_active ?? 1
            ]);

            if ($request->hasFile('images')) {

                foreach ($request->file('images') as $img) {
    
                    $filename = Str::uuid() . '.' . $img->extension();
                    $path = $img->storeAs('retailers', $filename, 'public');
    
                    $uploadedPaths[] = $path; 
    
                    RetailerImage::create([
                        'retailer_id' => $retailer->id,
                        'image'       => $path
                    ]);
                }
                Cache::forget('retailer_images_' . $retailer->id);
            }

            // ✅ clear related cache
            Cache::forget('retailers_list_'.auth()->id());

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Retailer added successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            foreach ($uploadedPaths as $p) {
                if (Storage::disk('public')->exists($p)) {
                    Storage::disk('public')->delete($p);
                }
            }

            return response()->json([
                'status'  => false,
                'message' => 'Failed to add retailer',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // ✅ POST – Edit Retailer
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'nullable|string|max:100',
            'mobile'     => 'nullable|string|max:15',
            'type'       => 'nullable|string|max:50',
            'images'     => 'nullable|array|max:5',
            'images.*'   => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        DB::beginTransaction();

        $uploadedPaths = [];

        try {

            $retailer = Retailer::where('agent_id', auth()->id())
                ->findOrFail($id);

            $retailer->update([
                'name'      => $request->name ?? $retailer->name,
                'mobile'    => $request->mobile ?? $retailer->mobile,
                'shop_name' => $request->shop_name ?? $retailer->shop_name,
                'type'      => $request->type ?? $retailer->type,
                'address'   => $request->address ?? $retailer->address,
                'city'      => $request->city ?? $retailer->city,
                'state'     => $request->state ?? $retailer->state,
                'lat'       => $request->lat ?? $retailer->lat,
                'lng'       => $request->lng ?? $retailer->lng,
                'is_active' => $request->is_active ?? $retailer->is_active
            ]);

            if ($request->hasFile('images')) {

                // old images delete from storage + DB
                $oldImages = RetailerImage::where('retailer_id', $retailer->id)->get();
    
                foreach ($oldImages as $old) {
                    if ($old->image && Storage::disk('public')->exists($old->image)) {
                        Storage::disk('public')->delete($old->image);
                    }
                    $old->delete();
                }
    
                // upload new images
                foreach ($request->file('images') as $img) {
    
                    $filename = Str::uuid() . '.' . $img->extension();
                    $path = $img->storeAs('retailers', $filename, 'public');
    
                    $uploadedPaths[] = $path;
    
                    RetailerImage::create([
                        'retailer_id' => $retailer->id,
                        'image'       => $path
                    ]);
                }
    
                Cache::forget('retailer_images_' . $retailer->id);
            }

            // ✅ clear cache
            Cache::forget('retailers_list_'.auth()->id());
            Cache::forget('retailer_'.$id);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Retailer updated successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            foreach ($uploadedPaths as $p) {
                if (Storage::disk('public')->exists($p)) {
                    Storage::disk('public')->delete($p);
                }
            }

            return response()->json([
                'status'  => false,
                'message' => 'Failed to update retailer'
            ], 500);
        }
    }


    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $retailer = Retailer::where('agent_id', auth()->id())
                ->findOrFail($id);

            $retailer->delete(); // ✅ soft delete

            // clear cache
            Cache::forget('retailers_list_'.auth()->id());
            Cache::forget('retailer_'.$id);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Retailer deleted successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete retailer'
            ], 500);
        }
    }

    public function restore($id)
    {
        DB::beginTransaction();

        try {

            $retailer = Retailer::withTrashed()
                ->where('agent_id', auth()->id())
                ->findOrFail($id);

            $retailer->restore();

            Cache::forget('retailers_list_'.auth()->id());

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Retailer restored successfully'
            ],200);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Restore failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }



    public function uploadImage(Request $request, $id)
    {
        $request->validate([
            'images'   => 'required|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $retailer = Retailer::where('agent_id', auth()->id())
            ->findOrFail($id);

        DB::beginTransaction();

        try {

            foreach ($request->file('images') as $img) {

                // ✅ unique filename (production safe)
                $filename = Str::uuid().'.'.$img->extension();

                $path = $img->storeAs('retailers', $filename, 'public');

                RetailerImage::create([
                    'retailer_id' => $retailer->id,
                    'image'       => $path
                ]);
            }

            // ✅ clear related cache (if used)
            Cache::forget('retailer_images_'.$retailer->id);
            Cache::forget('retailers_list_'.auth()->id());

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Images uploaded successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            // ❌ cleanup partially uploaded files
            if (isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            return response()->json([
                'status'  => false,
                'message' => 'Image upload failed',
                'Error'   => $e->getMessage()
            ], 500);
        }
    }


    public function deleteImage($id)
    {
        DB::beginTransaction();

        try {

            // ✅ Image + ownership verify
            $image = RetailerImage::whereHas('retailer', function ($q) {
                $q->where('agent_id', auth()->id());
            })
                ->findOrFail($id);

            // ✅ delete physical file
            if (Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }

            $retailerId = $image->retailer_id;

            // ✅ delete DB record
            $image->delete();

            // ✅ clear cache
            Cache::forget('retailer_'.$retailerId);
            Cache::forget('retailers_list_'.auth()->id());

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Image deleted successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete image'
            ], 500);
        }
    }


}
