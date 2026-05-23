    @foreach ($completed_projects as $comp_projects)
    <tr class=" hover:bg-gray-50 h-18 border-2 border-dashed border-gray-200">

        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
            <a href="{{ route('project.details',$comp_projects->id) }}">
                <div class="flex gap-2 items-center justify-start">
                    <div class="border border-gray-200 shadow shadow-gray-100 p-1 rounded-md">

                    </div>
                    <h3 class="capitalize font-bold text-[16px]">{{ $comp_projects->project_title }}
                    </h3>
                </div>
            </a>
        </td>
        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2  ">
            <a href="#">
                <div class="flex gap-2 items-center justify-start">
                <img src="{{ asset('storage/clients/'.$comp_projects->client->logo) }}" alt="" srcset=""
                        class="w-20 h-20 object-contain rounded-xl py-1">

                </div>
            </a>
        </td>

        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">

            <div
            class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-blue-500 bg-blue-500/30 hover:text-blue-500 capitalize">
                {{ $comp_projects->status }}</div>
        </td>

        <td
            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
            <div
                class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                {{ $comp_projects->start_date }}</div>
        </td>

        <td
            class=" text-md font-semibold bg-blue-100 text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
            <div
                class="text-md text-gray-800/70  font-bold whitespace-nowrap">
               {{ $comp_projects->end_date->format('Y-m-d') }}
            </div>

        </td>



    </tr>
    @endforeach



