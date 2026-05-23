@extends('dashboard.layouts.app')
@section('title', 'Social Media Tracker')
@section('content')

<style>
</style>

<div class="bg-gray-100 h-full">
    <main class="pl-2 md:pl-30 pr-5 md:pr-7 mt-14 pt-1 mx-auto min-h-screen">

        @if(session('success'))
        <div id="toast-success" class="flex items-center w-full fixed z-[99999] right-2 max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/></svg>
            </div>
            <div class="ml-3 text-sm font-normal">{{ session('success') }}</div>
        </div>
        <script>setTimeout(()=>{const t=document.getElementById('toast-success');if(t){t.style.opacity='0';setTimeout(()=>t.remove(),500)}},3000);</script>
        @endif

        {{-- Page Header --}}
        <div class="mt-6">
            <div class="shadow-lg flex flex-col justify-between w-full items-center h-full border border-dashed border-white rounded-lg bg-[#2b7fff]">
                <div class="w-full">
                    <div class="flex items-center justify-between h-14 px-5 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-white">
                                <path d="M12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2ZM12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4ZM12 6C14.4853 6 16.6843 7.40213 17.7553 9.58699L15.9453 10.487C15.2078 8.97828 13.6725 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16C13.6725 16 15.2078 15.0217 15.9453 13.513L17.7553 14.413C16.6843 16.5979 14.4853 18 12 18C8.68629 18 6 15.3137 6 12C6 8.68629 8.68629 6 12 6Z"></path>
                            </svg>
                            <h1 class="font-bold text-lg text-white">Social Media Tracker</h1>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-1">
                                <button onclick="changeMonth(-1)" class="w-7 h-7 flex items-center justify-center rounded-md bg-white/20 text-white hover:bg-white/30 transition-all" title="Previous month">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M10.8284 12.0007L15.7782 16.9504L14.364 18.3646L8 12.0007L14.364 5.63672L15.7782 7.05093L10.8284 12.0007Z"></path></svg>
                                </button>
                                <div class="relative">
                                    <input type="month" id="month-filter" value="{{ $selectedMonth }}"
                                        class="opacity-0 absolute inset-0 w-full h-full cursor-pointer z-10"
                                        onchange="window.location.href='{{ route('social-media-tracker') }}?month=' + this.value" />
                                    <span id="month-label" class="text-sm text-white/90 bg-white/20 px-3 py-1 rounded-md font-medium cursor-pointer select-none whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($selectedMonth . '-01')->format('F Y') }}
                                    </span>
                                </div>
                                <button id="next-month-btn" onclick="changeMonth(1)" class="w-7 h-7 flex items-center justify-center rounded-md bg-white/20 text-white hover:bg-white/30 transition-all" title="Next month">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path></svg>
                                </button>
                            </div>
                            <button onclick="document.getElementById('addEntryModal').classList.remove('hidden')" class="flex items-center gap-1.5 bg-white/20 hover:bg-white/30 text-white text-sm font-semibold px-4 py-1.5 rounded-md transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path></svg>
                                Add Entry
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Content Tracker --}}
        <div class="mt-5 bg-white rounded-lg shadow-md border border-gray-200/60 overflow-hidden mb-8">
            <div class="flex items-center justify-between px-5 py-3 bg-gradient-to-r from-gray-900 to-gray-700">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-yellow-400 flex items-center justify-center shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4.5 h-4.5 text-gray-900">
                            <path d="M19 22H5C3.34315 22 2 20.6569 2 19V3C2 2.44772 2.44772 2 3 2H17C17.5523 2 18 2.44772 18 3V15H22V19C22 20.6569 20.6569 22 19 22ZM18 17V19C18 19.5523 18.4477 20 19 20C19.5523 20 20 19.5523 20 19V17H18ZM6 7V9H14V7H6ZM6 11V13H14V11H6ZM6 15V17H11V15H6Z"></path>
                        </svg>
                    </div>
                    <h2 class="text-white font-bold text-sm uppercase tracking-wider">Content Tracker</h2>
                </div>
                <span class="text-xs bg-white/10 text-white/80 px-2.5 py-1 rounded-full font-medium">
                    {{ $entries->count() }} {{ Str::plural('entry', $entries->count()) }}
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-yellow-400 to-yellow-300">
                            <th class="px-4 py-2.5 text-left text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500 w-10">#</th>
                            <th class="px-4 py-2.5 text-left text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500">Client</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500">Total</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500">Content</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500">Design</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500">Approval from Client</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500">Scheduled</th>
                            <th class="px-4 py-2.5 text-center text-xs font-bold text-gray-900 uppercase tracking-wider border-b-2 border-yellow-500 w-16">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($entries as $i => $entry)
                        <tr class="hover:bg-blue-50/50 transition-colors duration-150" data-id="{{ $entry->id }}">
                            <td class="px-4 py-2.5 text-xs text-gray-400 font-bold">{{ $i + 1 }}</td>
                            <td class="px-4 py-2.5 text-sm text-gray-800 font-semibold">{{ $entry->client->name ?? '-' }}</td>
                            <td class="px-4 py-2.5 text-center">
                                <input type="number" min="0" value="{{ $entry->no_of_post }}"
                                    onchange="updateField({{ $entry->id }}, 'no_of_post', this.value)"
                                    class="w-16 text-center text-xs font-bold border border-gray-300 rounded-md py-1 bg-white text-gray-800 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 hover:border-blue-300 transition-colors">
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <input type="number" min="0" value="{{ $entry->content_count }}"
                                    onchange="updateField({{ $entry->id }}, 'content_count', this.value)"
                                    class="w-16 text-center text-xs font-bold border border-gray-300 rounded-md py-1 bg-white text-gray-800 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 hover:border-blue-300 transition-colors">
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <input type="number" min="0" value="{{ $entry->design_count }}"
                                    onchange="updateField({{ $entry->id }}, 'design_count', this.value)"
                                    class="w-16 text-center text-xs font-bold border border-gray-300 rounded-md py-1 bg-white text-gray-800 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 hover:border-blue-300 transition-colors">
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <input type="number" min="0" value="{{ $entry->approval_count }}"
                                    onchange="updateField({{ $entry->id }}, 'approval_count', this.value)"
                                    class="w-16 text-center text-xs font-bold border border-gray-300 rounded-md py-1 bg-white text-gray-800 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 hover:border-blue-300 transition-colors">
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <input type="number" min="0" value="{{ $entry->scheduled_count }}"
                                    onchange="updateField({{ $entry->id }}, 'scheduled_count', this.value)"
                                    class="w-16 text-center text-xs font-bold border border-gray-300 rounded-md py-1 bg-white text-gray-800 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 hover:border-blue-300 transition-colors">
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <form action="{{ route('tracker.delete', $entry->id) }}" method="POST" onsubmit="return confirm('Delete this entry?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition-colors p-1 rounded hover:bg-red-50" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 4V6H15V4H9Z"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-10 h-10 mx-auto mb-2 text-gray-200"><path d="M19 22H5C3.34315 22 2 20.6569 2 19V3C2 2.44772 2.44772 2 3 2H17C17.5523 2 18 2.44772 18 3V15H22V19C22 20.6569 20.6569 22 19 22ZM18 17V19C18 19.5523 18.4477 20 19 20C19.5523 20 20 19.5523 20 19V17H18ZM6 7V9H14V7H6ZM6 11V13H14V11H6ZM6 15V17H11V15H6Z"></path></svg>
                                <p class="text-sm text-gray-400">No entries yet. Click <span class="font-semibold text-blue-500">"Add Entry"</span> to get started.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

{{-- Add Entry Modal --}}
<div id="addEntryModal" class="fixed inset-0 bg-black/50 z-[9999] hidden flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-500 rounded-t-xl">
            <h2 class="text-lg font-bold text-white">Add New Entry</h2>
            <button onclick="document.getElementById('addEntryModal').classList.add('hidden')" class="text-white/80 hover:text-white text-xl">&times;</button>
        </div>
        <form action="{{ route('tracker.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="month" value="{{ $selectedMonth }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Client <span class="text-red-500">*</span></label>
                <select name="client_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Total</label>
                    <input type="number" name="no_of_post" min="0" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Content</label>
                    <input type="number" name="content_count" min="0" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Design</label>
                    <input type="number" name="design_count" min="0" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Approval</label>
                    <input type="number" name="approval_count" min="0" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Scheduled</label>
                    <input type="number" name="scheduled_count" min="0" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('addEntryModal').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                <button type="submit" class="px-6 py-2 text-sm font-bold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">Add Entry</button>
            </div>
        </form>
    </div>
</div>

<script>
function changeMonth(direction) {
    const input = document.getElementById('month-filter');
    const current = new Date(input.value + '-01');
    current.setMonth(current.getMonth() + direction);
    const y = current.getFullYear();
    const m = String(current.getMonth() + 1).padStart(2, '0');
    const newMonth = y + '-' + m;
    window.location.href = '{{ route("social-media-tracker") }}?month=' + newMonth;
}

function updateField(id, field, value) {
    const input = event.target;
    input.classList.add('ring-2', 'ring-yellow-400');

    fetch(`/social-media-tracker/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ [field]: value })
    })
    .then(res => res.json())
    .then(data => {
        input.classList.remove('ring-yellow-400');
        input.classList.add('ring-green-400');
        setTimeout(() => input.classList.remove('ring-2', 'ring-green-400'), 1000);
    })
    .catch(err => {
        input.classList.remove('ring-yellow-400');
        input.classList.add('ring-red-400');
        setTimeout(() => input.classList.remove('ring-2', 'ring-red-400'), 2000);
        console.error('Update failed:', err);
    });
}
</script>

@endsection
