<?php $count = ($client_credentials->currentPage() - 1) * $client_credentials->perPage() + 1; ?>
@foreach ($client_credentials as $credential)
<tr class="hover:bg-gray-50 h-16" data-cleintCredentials-id="{{ $credential->id }}">
    <td class="p-2 text-md font-semibold text-gray-800 hover:text-blue-500 border-b-1 border-gray-200 border-dashed px-4 py-3">
        <h3 class="capitalize font-bold text-[15px]">{{ $count++ }}</h3>
    </td>
    <td class="p-2 text-md font-bold text-gray-800/80 border-b-1 border-gray-200 border-dashed px-4 py-3">
        {{ $credential->platform }}
    </td>
    <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
        {{ $credential->username }}
    </td>
    <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
        {{ $credential->password }}
    </td>
    <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
        {{ $credential->ref_url }}
    </td>

    <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
        <button data-credential-id="{{ $credential->id }}" class="delete-client-credentails-btn text-red-500  hover:text-red-700 border p-2 rounded-md border-amber-500">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4 fill-amber-500">
                <path d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z"></path>
            </svg>
        </button>
    </td>
</tr>
@endforeach
