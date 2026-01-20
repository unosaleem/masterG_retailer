<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Retailer;
use App\Models\RetailerImage;

class AdminRetailerController extends Controller
{
    public function index(Request $request)
    {
        $retailers = Retailer::query()

            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('mobile', 'like', "%{$request->search}%");
            })

            ->when($request->status !== null, function ($q) use ($request) {
                $q->where('is_active', $request->status);
            })

            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.retailers.index', compact('retailers'));
    }


    public function create()
    {
        return view('admin.retailers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'mobile'=>'required',
            'type'=>'required'
        ]);

        Retailer::create($request->all()+['agent_id'=>auth()->id()]);
        return redirect()->route('admin.retailers.index');
    }

    public function edit($id)
    {
        return view('admin.retailers.edit',[
            'retailer'=>Retailer::findOrFail($id)
        ]);
    }

    public function update(Request $request,$id)
    {
        Retailer::findOrFail($id)->update($request->all());
        return redirect()->route('admin.retailers.index');
    }

    public function destroy($id)
    {
        Retailer::findOrFail($id)->delete(); // soft delete
        return back();
    }


    public function uploadImages(Request $request, $id)
    {
        $request->validate([
            'images'   => 'required|array',
            'images.*' => 'image'
        ]);

        DB::beginTransaction();
        try {

            $retailer = Retailer::findOrFail($id);

            foreach ($request->file('images') as $img) {
                $path = $img->store('retailers', 'public');

                $retailer->images()->create([
                    'image' => $path
                ]);
            }

            DB::commit();
            return back()->with('success','Images uploaded successfully');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error','Image upload failed');
        }
    }

    public function toggleStatus($id)
    {
        $retailer = Retailer::findOrFail($id);
        $retailer->is_active = !$retailer->is_active;
        $retailer->save();
        // Dynamic message
        $statusText = $retailer->is_active ? 'activated' : 'deactivated';

        return back()->with(
            'success',
            "Retailer {$retailer->name} has been {$statusText} successfully."
        );
    }


    public function bulk(Request $request)
    {
        if (!$request->has('ids') || !is_array($request->ids)) {
            return back()->with('error', 'Please select at least one retailer.');
        }

        $ids = $request->ids;

        switch ($request->action) {
            case 'activate':
                Retailer::whereIn('id', $ids)->update(['is_active' => true]);
                return back()->with('success', 'Selected retailers activated.');

            case 'deactivate':
                Retailer::whereIn('id', $ids)->update(['is_active' => false]);
                return back()->with('success', 'Selected retailers deactivated.');

            case 'delete':
                Retailer::whereIn('id', $ids)->delete();
                return back()->with('success', 'Selected retailers deleted.');

            default:
                return back()->with('error', 'Invalid bulk action.');
        }
    }





    public function deleteImage($id)
    {
        $image = RetailerImage::findOrFail($id);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success','Image deleted');
    }


}
