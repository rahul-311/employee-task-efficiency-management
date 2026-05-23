   @foreach ($recursive_projects as $recursive_project)
                                   <tr id="project-row-{{ $recursive_project->id }}" class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200 ">

                                        <td
                                            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                                            <a href="{{ route('project.details',$recursive_project->id) }}">
                                                <div class="flex gap-2 items-center justify-start">
                                                    <div class="border border-gray-200 shadow shadow-gray-100 p-1 rounded-md">

                                                    </div>
                                                    <h3 class="capitalize font-bold text-[16px]">{{ $recursive_project->project_title }}
                                                    </h3>
                                                </div>
                                            </a>
                                        </td>
                                        <td
                                            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                                            <a href="#">
                                                <div class="flex gap-2 items-center justify-start">
                                              <img src="{{ asset('storage/clients/'.$recursive_project->client->logo) }}" alt="" srcset=""
                                                        class="w-20 h-20 object-contain rounded-xl py-1">

                                                </div>
                                            </a>
                                        </td>

                                        <td
                                            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">

                                            <div
                                            class="rounded-full p-0.5 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-blue-500 bg-blue-500/30 hover:text-blue-500 capitalize">
                                                {{ $recursive_project->status }}</div>
                                        </td>

                                        <td
                                            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                                            <div
                                                class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                                                {{ $recursive_project->start_date }}</div>
                                        </td>


                                        <td
                                            class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                                            <div
                                                class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                                                @if ($recursive_project->end_date->isPast())
                                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                                                            {{ $recursive_project->end_date->diffForHumans() }} (Overdue)
                                                        </span>
                                                    @else
                                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                                            {{ $recursive_project->end_date->diffForHumans() }} remaining
                                                        </span>
                                                    @endif

                                            </div>
                                        </td>


                                        <td
                                            class=" text-md bg-blue-100 font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                                            <div class="flex gap-2  ">

                                                <button data-project-id="{{ $recursive_project->id }}"
                                                    class="stop-recursion-project-btn text-red-500 hover:text-red-700 border p-2 rounded-md border-amber-500">
                                                   Stop Recursion
                                                </button>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
