   @foreach ($all_projects as $all_project)
    <tr class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">

        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
            <a href="{{ route('project.details',$all_project->id) }}">
                <div class="flex gap-2 items-center justify-start">

                    <h3 class="capitalize font-bold text-[16px]">{{ $all_project->project_title }}
                    </h3>
                </div>
            </a>
        </td>
        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
            <a href="#">
                <div class="flex gap-2 items-center justify-start">
                <img src="{{ asset('storage/clients/'.$all_project->client->logo) }}" alt="" srcset=""
                        class="w-20  object-contain rounded-xl py-1">

                </div>
            </a>
        </td>

        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">

            <div
            class="rounded-full p-0.5 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-blue-500 bg-blue-500/30 hover:text-blue-500 capitalize">
                {{ $all_project->status }}</div>
        </td>


        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
            <div
                class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                {{ $all_project->start_date }}</div>
        </td>


        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
            <div
                class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                @if ($all_project->end_date->isPast())
                        <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                            {{ $all_project->end_date->diffForHumans() }} (Overdue)
                        </span>
                    @else
                        <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                            {{ $all_project->end_date->diffForHumans() }} remaining
                        </span>
                    @endif

            </div>
        </td>

        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)

            <td
                class=" text-md font-semibold bg-blue-100 text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                <div class="flex gap-2  ">
                <button onclick="openEditModal(this)"
                            data-project_id="{{ $all_project->id }}"
                            data-project_name="{{ $all_project->project_title }}"
                            data-client="{{ $all_project->client_id }}"
                            data-start_date="{{ $all_project->start_date }}"
                            data-end_date="{{ $all_project->end_date }}"
                            data-projectRecursion="{{ $all_project->is_recurring }}"
                            data-recurrence_type="{{ $all_project->recurring_type }}"
                            data-project_des="{{ $all_project->desc }}"
                            class="text-blue-500 hover:text-blue-700 p-2 border border-blue-500 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="h-4 w-4 fill-blue-500"
                            fill="rgba(0,0,0,0.7294117647058823)">
                            <path
                                d="M6.41421 15.89L16.5563 5.74785L15.1421 4.33363L5 14.4758V15.89H6.41421ZM7.24264 17.89H3V13.6473L14.435 2.21231C14.8256 1.82179 15.4587 1.82179 15.8492 2.21231L18.6777 5.04074C19.0682 5.43126 19.0682 6.06443 18.6777 6.45495L7.24264 17.89ZM3 19.89H21V21.89H3V19.89Z">
                            </path>
                        </svg>
                    </button>

                    <button data-project-id="{{ $all_project->id }}"
                        class="delete-project-btn text-red-500 hover:text-red-700 border p-2 rounded-md border-amber-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="h-4 w-4 fill-amber-500">
                            <path
                                d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
                            </path>
                        </svg>
                    </button>

                </div>
            </td>

        @endif

    </tr>
    @endforeach
