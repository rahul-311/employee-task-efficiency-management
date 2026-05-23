@extends('dashboard.layouts.app')
@section('title','Feeds')
@section('content')

<main class="pl-2 md:pl-30 pr-5 md:pr-8  md:pt-1  mt-20 mx-auto ">
    <div class="">
        <div class=" ">

            <div
                class="h-16 md:h-16  bg-blue-500 mb-5 flex justify-between items-center p-2 md:p-4 rounded-md shadow shadow-gray-200 border border-gray-100">
                <h2 class="font-bold text-md md:text-xl text-white">Feeds</h2>
                <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24"
                        fill="currentColor">
                        <path
                            d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                        </path>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Search feeds here....."
                        class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                </div>
            </div>
            <div class="flex flex-col md:flex-row gap-4">

                <!-- Scrollable Feed Container -->
                <div id="feedlist" class="feed-container max-h-[70vh] flex-1 overflow-y-auto space-y-4 order-1 md:order-2 bg-white pb-4">

                    @include('dashboard.feed.feed_cards', ['feeds' => $feeds])

                </div>



                <div class="w-full md:w-96 order-3 bg-white shadow-lg shadow-gray-200 overflow-y-auto">
                    <div
                        class="h-16 shadow bg-blue-500 shadow-gray-50 flex justify-between items-center p-4 rounded-t">
                        <h2 class="font-bold text-sm md:text-xl text-white ">Team Members</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-3 mt-5 px-2 h-96  overflow-y-scroll">
                       

                        @foreach ($employees as $emp)
                        {{-- <div class="bg-white"> --}}

                        <div class="bg-white employee-card cursor-pointer" data-id="{{ $emp->id }}">

                            <div
                                class="h-18 pt-1  px-3 border border-blue-100 shadow shadow-blue-100 space-y-4 
                                        transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded hover:shadow-blue-100 hover:border-blue-400 ">

                                <div class="flex items-center justify-between p-0.5">
                                    <div class="flex items-center justify-between gap-3 w-full">
                                        <img src="{{ asset('storage/employees/'.$emp->profile_picture) }}"
                                            alt="Avatar" class="w-14 h-14 
                                                   transition-transform duration-500 hover:scale-110 " />
                                        <div class="w-full">
                                            <h2 class="text-lg font-bold text-black">{{ $emp->name }}</h2>
                                            <div class="w-48">
                                                <p class="text-xs font-semibold text-blue-400 bg-blue-200 rounded-full px-3 py-0.5 inline-block">
                                                    {{ $emp->designation->name }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex justify-end pr-2 ">
                                            <div
                                                class="h-10 w-10 rounded-full shadow shadow-blue-800 bg-blue-200 flex justify-center items-center ">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 fill-blue-600" viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path
                                                        d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                      
                        @endforeach
                        
                      




                    </div>

                </div>
            </div>

        </div>

    </div>



</main>






<script>
$(document).ready(function () {
    $('.employee-card').on('click', function () {
        let employeeId = $(this).data('id');

        $.ajax({
            url: '/employee-feeds/' + employeeId,
            method: 'GET',
            beforeSend: function () {
                // Optional: show loading spinner
            },
            success: function (response) {
                $('.feed-container').html(response.html);
            },
            error: function () {
                alert('Could not load feeds.');
            }
        });
    });
});
</script>

    
@endsection
