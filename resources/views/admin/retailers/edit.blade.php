@extends('admin.layout')

@section('title','Edit Retailer')

@section('content')
    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Edit Retailer</h1>
            <a href="{{ route('admin.retailers.index') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded">
                ← Back
            </a>
        </div>

        <!-- Success / Error -->
        @if(session('success'))
            <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <!-- ================= Retailer Edit Form ================= -->
        <div class="bg-white shadow rounded-lg p-6 mb-8">

            <form method="POST"
                  action="{{ route('admin.retailers.update',$retailer->id) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="font-semibold">Retailer Name *</label>
                        <input type="text" name="name"
                               value="{{ old('name',$retailer->name) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="font-semibold">Mobile *</label>
                        <input type="text" name="mobile"
                               value="{{ old('mobile',$retailer->mobile) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="font-semibold">Shop Name</label>
                        <input type="text" name="shop_name"
                               value="{{ old('shop_name',$retailer->shop_name) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="font-semibold">Retailer Type *</label>
                        <select name="type" class="w-full border rounded px-3 py-2">
                            @foreach(['grocery','medical','electronics','other'] as $type)
                                <option value="{{ $type }}"
                                    @selected($retailer->type==$type)>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="font-semibold">Address</label>
                        <textarea name="address"
                                  class="w-full border rounded px-3 py-2"
                                  rows="2">{{ old('address',$retailer->address) }}</textarea>
                    </div>

                    <div>
                        <label class="font-semibold">City</label>
                        <input type="text" name="city"
                               value="{{ old('city',$retailer->city) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="font-semibold">State</label>
                        <input type="text" name="state"
                               value="{{ old('state',$retailer->state) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="font-semibold">Latitude</label>
                        <input type="text" name="lat"
                               value="{{ old('lat',$retailer->lat) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="font-semibold">Longitude</label>
                        <input type="text" name="lng"
                               value="{{ old('lng',$retailer->lng) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="font-semibold">Status</label>
                        <select name="is_active"
                                class="w-full border rounded px-3 py-2">
                            <option value="1" @selected($retailer->is_active)>Active</option>
                            <option value="0" @selected(!$retailer->is_active)>Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="mt-6 text-right">
                    <button class="bg-indigo-600 text-white px-6 py-2 rounded">
                        Update Retailer
                    </button>
                </div>
            </form>
        </div>

        <!-- ================= IMAGE UPLOAD SECTION ================= -->
        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-lg font-bold mb-4">Retailer Images</h2>

            <!-- Upload -->
            <form method="POST"
                  action="{{ route('admin.retailers.images.upload',$retailer->id) }}"
                  enctype="multipart/form-data">
                @csrf

                <input type="file"
                       name="images[]"
                       multiple
                       class="border p-2 rounded w-full">

                <button class="mt-3 bg-green-600 text-white px-4 py-2 rounded">
                    Upload Images
                </button>
            </form>

            <!-- Image Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                @forelse($retailer->images as $img)
                    <div class="relative border rounded p-2">
                        <img src="{{ asset('storage/'.$img->image) }}"
                             class="h-32 w-full object-cover rounded">

                        <form method="POST"
                              action="{{ route('admin.retailers.images.delete',$img->id) }}"
                              class="absolute top-1 right-1">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-2 py-1 text-xs rounded">
                                ✕
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500">No images uploaded</p>
                @endforelse
            </div>

        </div>
    </div>
@endsection
