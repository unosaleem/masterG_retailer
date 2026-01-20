@extends('admin.layout')

@section('title', 'Add Retailer')

@section('content')
    <div class="max-w-5xl mx-auto">

        <!-- Page Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Add New Retailer</h1>
            <a href="{{ route('admin.retailers.index') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                ← Back
            </a>
        </div>

        <!-- Card -->
        <div class="bg-white shadow rounded-lg p-6">

            @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.retailers.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Retailer Name -->
                    <div>
                        <label class="block font-semibold mb-1">Retailer Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full border rounded px-3 py-2"
                               placeholder="Retailer Name">
                    </div>

                    <!-- Mobile -->
                    <div>
                        <label class="block font-semibold mb-1">Mobile *</label>
                        <input type="text" name="mobile" value="{{ old('mobile') }}"
                               class="w-full border rounded px-3 py-2"
                               placeholder="Mobile Number">
                    </div>

                    <!-- Shop Name -->
                    <div>
                        <label class="block font-semibold mb-1">Shop Name</label>
                        <input type="text" name="shop_name" value="{{ old('shop_name') }}"
                               class="w-full border rounded px-3 py-2"
                               placeholder="Shop Name">
                    </div>

                    <!-- Retailer Type -->
                    <div>
                        <label class="block font-semibold mb-1">Retailer Type *</label>
                        <select name="type" class="w-full border rounded px-3 py-2">
                            <option value="">Select Type</option>
                            <option value="grocery">Grocery</option>
                            <option value="medical">Medical</option>
                            <option value="electronics">Electronics</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label class="block font-semibold mb-1">Address</label>
                        <textarea name="address" rows="2"
                                  class="w-full border rounded px-3 py-2"
                                  placeholder="Full Address">{{ old('address') }}</textarea>
                    </div>

                    <!-- City -->
                    <div>
                        <label class="block font-semibold mb-1">City</label>
                        <input type="text" name="city" value="{{ old('city') }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <!-- State -->
                    <div>
                        <label class="block font-semibold mb-1">State</label>
                        <input type="text" name="state" value="{{ old('state') }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <!-- Latitude -->
                    <div>
                        <label class="block font-semibold mb-1">Latitude</label>
                        <input type="text" name="lat" value="{{ old('lat') }}"
                               class="w-full border rounded px-3 py-2"
                               placeholder="26.8467">
                    </div>

                    <!-- Longitude -->
                    <div>
                        <label class="block font-semibold mb-1">Longitude</label>
                        <input type="text" name="lng" value="{{ old('lng') }}"
                               class="w-full border rounded px-3 py-2"
                               placeholder="80.9462">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block font-semibold mb-1">Status</label>
                        <select name="is_active"
                                class="w-full border rounded px-3 py-2">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

                <!-- Submit -->
                <div class="mt-6 flex justify-end">
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                        Save Retailer
                    </button>
                </div>

            </form>

        </div>
    </div>
@endsection
