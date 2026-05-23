@extends('dashboard.layouts.app')
@section('title','Employee Task Report')
@section('content')

<main class="pl-2 md:pl-24 pr-3 md:pr-6 h-full pt-4 bg-gray-100 min-h-screen">

        <div class="bg-gray-50 text-gray-800 ml-5 mr-3 mb-5">

            <div class="w-full bg-white shadow shadow-gray-300/30 rounded space-y-10">
                <div class="bg-gradient-to-l from-blue-200 to-blue-600 mb-0 p-3 rounded">
                    <h2 class="text-lg font-bold text-white ">Apply Filter To See Employee Task Report
                    </h2>
                </div>
                <!-- Payment Details Section -->
                <div class="px-4 py-6">


                    <form id="filterForm" method="GET">
                          <div class="flex justify-between gap-4 w-full">
                            <!-- Employee Dropdown -->
                            <select id="employeeSelect" name="employee_id"
                                class="border-b border-gray-300 focus:outline-none focus:border-blue-500 py-2 text-gray-500 font-bold text-sm w-full">
                                <option value="" disabled selected>Employee Name*</option>
                                @foreach ($all_employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                @endforeach
                            </select>

                            <!-- Client Dropdown -->
                            <select id="client_id" name="client_id"
                                class="border-b border-gray-300 focus:outline-none focus:border-blue-500 py-2 text-gray-500 font-bold text-sm w-full">
                                <option value="" disabled selected>Client Name*</option>
                                @foreach ($all_clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                                <option value="">None</option>
                            </select>

                            <!-- Main Task Dropdown -->
                           <select id="mainTaskSelect" name="main_task_id"
                                class="border-b border-gray-300 focus:outline-none focus:border-blue-500 py-2 text-gray-500 font-bold text-sm w-full">
                                <option value="" disabled selected>Main Task*</option>
                                
                            </select>

                            <!-- Days Dropdown -->
                            <select id="days" name="days"
                                class="border-b border-gray-300 focus:outline-none focus:border-blue-500 py-2 text-gray-500 font-bold text-sm w-full">
                                <option value="">Select Days*</option>
                                <option value="today">Today's</option>
                                <option value="yesterday">Yesterday's</option>
                                <option value="7">Last 7 Days</option>
                                <option value="15">Last 15 Days</option>
                                <option value="30">Last 30 Days</option>
                                <option value="60">Last 60 Days</option>
                            </select>

                        
                            <!-- Submit Button -->
                            <div class="flex items-end mt-3">
                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-sm text-white font-semibold px-6 py-2 rounded-md whitespace-nowrap">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </form>



                </div>
            </div>
        </div>

        <div class="flex justify-end text-gray-800 ml-5 mr-3 mb-5">
            <input type="text" id="subtaskSearch" placeholder="Search subtasks..." class="p-2 border w-80 border-gray-300 rounded">
        </div>
        
        <div id="subtaskContainer" class="relative overflow-x-auto ml-5 mr-3 mb-5 rounded"></div>

    </main>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $('#employeeSelect').on('change', function () {
        let employeeId = $(this).val();

        if (employeeId) {
            $.ajax({
                url: '/get-tasks-by-employee/' + employeeId,
                type: 'GET',
                success: function (data) {
                    $('#mainTaskSelect').empty().append('<option disabled selected>Main Task*</option>');
                    $.each(data, function (key, value) {
                        $('#mainTaskSelect').append('<option value="' + value.id + '">' + value.task_name + '</option> ');
                    });
                    $('#mainTaskSelect').append('<option value="">None</option>');  

                },
                error: function () {
                    alert('Failed to fetch tasks');
                }
            });
        }
    });

    </script>


    <script>
    let currentPage = 1;
    let currentSearch = '';

    function loadSubtasks(page = 1, search = '') {
        const employeeId = $('#employeeSelect').val();
        const clientId = $('[name="client_id"]').val();
        const mainTaskId = $('[name="main_task_id"]').val();
        const days = $('#days').val();

        if (!employeeId || !days) {
            alert("Please select employee and number of days.");
            return;
        }

        $.ajax({
            url: '/get-subtasks',
            method: 'POST',
            data: {
                employee_id: employeeId,
                client_id: clientId,
                main_task_id: mainTaskId,
                days: days,
                search: search,
                page: page, // Include page number in POST
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                $('#subtaskContainer').html(res.html);
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    }

        // Submit filter form
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            currentPage = 1;
            loadSubtasks(currentPage, currentSearch);
        });

        // Search input listener
        $('#subtaskSearch').on('input', function () {
            currentSearch = $(this).val();
            currentPage = 1;
            loadSubtasks(currentPage, currentSearch);
        });

        // AJAX pagination
    $(document).on('click', '#paginationLinks button[data-page]', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        currentPage = page;
        loadSubtasks(currentPage, currentSearch);
    });

    </script>



    
@endsection
