@extends('admin.layout')

@section('content')
    <div class="bg-white rounded-2xl shadow-lg p-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Retailers</h1>
                <p class="text-sm text-gray-500">Manage all registered retailers</p>
            </div>

            <a href="{{ route('admin.retailers.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow">
                + Add Retailer
            </a>
        </div>

        {{-- TOP BAR --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5">

            {{-- SEARCH (LEFT) --}}
            <form method="GET" class="flex gap-2 w-full lg:w-auto">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name or mobile"
                       class="w-full lg:w-72 border border-gray-300 rounded-lg px-4 py-2
                          focus:ring-2 focus:ring-indigo-500">

                <button
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2
                       rounded-lg font-semibold">
                    Search
                </button>
            </form>

            {{-- BULK ACTIONS (RIGHT) --}}
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="submitBulk('activate')"
                        class="bg-green-600 hover:bg-green-700 text-white
                           px-4 py-2 rounded-lg text-sm font-semibold">
                    Activate
                </button>

                <button type="button" onclick="submitBulk('deactivate')"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white
                           px-4 py-2 rounded-lg text-sm font-semibold">
                    Deactivate
                </button>

                <button type="button" onclick="submitBulk('delete')"
                        class="bg-red-600 hover:bg-red-700 text-white
                           px-4 py-2 rounded-lg text-sm font-semibold">
                    Delete
                </button>
            </div>
        </div>

        {{-- FLASH --}}
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-100 text-green-700 px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-100 text-red-700 px-4 py-3">
                {{ session('error') }}
            </div>
        @endif

        {{-- BULK FORM (ONLY ONE FORM) --}}
        <form method="POST" action="{{ route('admin.retailers.bulk') }}" id="bulkForm">
            @csrf
            <input type="hidden" name="action" id="bulkAction">

            <div class="overflow-x-auto rounded-xl border border-gray-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 text-center">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Mobile</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y">
                    @foreach($retailers as $r)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 text-center">
                                <input type="checkbox"
                                       name="ids[]"
                                       value="{{ $r->id }}"
                                       class="rowCheck">
                            </td>

                            <td class="p-3 font-semibold text-gray-800">
                                {{ $r->name }}
                            </td>

                            <td class="p-3">
                                {{ $r->mobile }}
                            </td>

                            <td class="p-3 text-center">
                                @if($r->is_active)
                                    <span class="px-3 py-1 rounded-full
                                             bg-green-100 text-green-700 text-xs font-semibold">
                                    Active
                                </span>
                                @else
                                    <span class="px-3 py-1 rounded-full
                                             bg-red-100 text-red-700 text-xs font-semibold">
                                    Inactive
                                </span>
                                @endif
                            </td>

                            <td class="p-3 text-center space-x-1 whitespace-nowrap">

                                {{-- SINGLE TOGGLE --}}
                                <button type="button"
                                        onclick="toggleStatus({{ $r->id }})"
                                        class="px-3 py-1 text-xs font-semibold rounded-lg
               bg-yellow-100 text-yellow-700 hover:bg-yellow-200">
                                    {{ $r->is_active ? 'Deactivate' : 'Activate' }}
                                </button>


                                <form id="toggle-form-{{ $r->id }}"
                                      method="POST"
                                      action="{{ route('admin.retailers.toggle', $r->id) }}"
                                      class="hidden">
                                    @csrf
                                </form>


                                {{-- EDIT --}}
                                <a href="{{ route('admin.retailers.edit',$r->id) }}"
                                   class="px-3 py-1 text-xs font-semibold rounded-lg
                                      bg-blue-100 text-blue-700 hover:bg-blue-200">
                                    Edit
                                </a>

                                {{-- DELETE --}}
                                <button type="button"
                                        onclick="confirmDelete({{ $r->id }})"
                                        class="px-3 py-1 text-xs font-semibold rounded-lg
                                           bg-red-100 text-red-700 hover:bg-red-200">
                                    Delete
                                </button>

                                <form id="delete-form-{{ $r->id }}"
                                      method="POST"
                                      action="{{ route('admin.retailers.destroy',$r->id) }}"
                                      class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $retailers->links() }}
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('selectAll').addEventListener('change', function () {
            document.querySelectorAll('.rowCheck').forEach(cb => cb.checked = this.checked);
        });

        function submitBulk(action) {
            const checked = document.querySelectorAll('.rowCheck:checked');
            if (checked.length === 0) {
                Swal.fire('Warning', 'Please select at least one retailer.', 'warning');
                return;
            }

            if (action === 'delete') {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Selected retailers will be deleted',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete'
                }).then((res) => {
                    if (res.isConfirmed) {
                        document.getElementById('bulkAction').value = action;
                        document.getElementById('bulkForm').submit();
                    }
                });
            } else {
                document.getElementById('bulkAction').value = action;
                document.getElementById('bulkForm').submit();
            }
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This will permanently delete the retailer',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete'
            }).then((res) => {
                if (res.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>

    <script>
        function toggleStatus(id) {
            fetch(`/admin/retailers/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(res => {
                    if (!res.ok) throw new Error('Request failed');
                    location.reload(); // simple & safe
                })
                .catch(err => {
                    alert('Toggle failed. Check console.');
                    console.error(err);
                });
        }
    </script>


@endsection
