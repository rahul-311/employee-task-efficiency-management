@extends('dashboard.layouts.app')
@section('title','Ip Address List')
@section('content')



 <!-- Ip listing -->

 <section class="flex ">
    <div class="w-[80px]">

    </div>
    <div class=" pt-14 pb-10 md:w-full border-r border-gray-400/40 md:px-3 bg-white">
        <div class="bg-white text-white">
            <div class=" bg-[#f5f6fa] h-screen p-5">
                <!-- Navigation Bar -->
                <nav class="bg-white text-black mt-0 rounded-sm px-2 md:mt-0 h-14 flex">
                    <div class="overflow-x-auto whitespace-nowrap flex justify-center">
                        <ul class="flex space-x-4 md:space-x-6 text-gray-700 text-sm font-medium items-center">
                            <!-- Trigger Button -->
                            <li
                                class="border-b-1 border-blue-600 pb-1 text-white cursor-pointer font-semibold text-[16px] tracking-normal">
                                <a href="javascript:void(0)"
                                    class="open-sidebar inline-flex items-center justify-center rounded-md text-sm font-semibold ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-0 disabled:opacity-50 disabled:pointer-events-none bg-blue-500 hover:bg-blue/800 h-10 px-4 py-[10px] whitespace-nowrap"
                                    id="openDesignationModal">
                                    Add New Ip Address
                                </a>
                            </li>

                        </ul>
                    </div>
                </nav>

                @if(session('success'))
                <div class="p-4 mt-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 " role="alert">
                    <span class="font-medium">{{ session('success') }}</span> 
                </div>
                @endif

                @if(session('error'))
                <div class="p-4 mt-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                    <span class="font-medium">{{ session('error') }}</span> 
                </div>
                @endif

                <!-- Search & Invite Section -->
                <div class="mt-1 md:mt-3 pb-3 flex justify-between items-center gap-4">

                    <div class="flex  space-x-2 items-center w-full">

                    </div>
                </div>

                <!-- Employee Table -->
                <div class="md:p-3 bg-white text-black  overflow-x-auto">
                    <table class="w-full text-left !border-separate !border !border-gray-400  " id="example">
                        <thead
                            class="h-14 text-xs text-gray-700 uppercase bg-gray-50 ">
                            <tr class=" font-medium text-xs text-gray-700">
                                <th class="!border !border-gray-400">Sr.No</th>
                                <th class="!border !border-gray-400">Ip Address</th>
                                <th class="!border !border-gray-400 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody
                            class="text-gray-700    text-sm   !border-gray-300/40   hover:bg-gray-50 ">
                           
                           <?php $count=1; ?>

                            @foreach ($whitelistIps as $Ip)
                            
                            <tr class="!border !border-gray-300 hover:bg-gray-50 h-10">
                                <td class="p-3 !border !border-gray-400 text-md font-semibold text-gray-800/80">{{ $count++; }}</td>

                                <td class="p-3  !border !border-gray-400 text-md font-semibold text-gray-800/80">{{ $Ip->ip_address }}</td>

                                

                                <td class="p-3 !border !border-gray-400 gap-10 h-10 flex justify-center items-center">
                                   
                                   
                                   
                                    <button" class="text-red-500 hover:text-red-700">
                                        <form method="POST" action="{{ route('ip.destroy', $Ip->id) }}" class="delete-form">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="text-red-500 hover:text-red-700 delete-button">
                                                <i class="fas fa-trash-alt text-xl"></i>
                                            </button>
                                        </form>

                                    </button>
                                </td>
                           
                           
                            </tr>

                            @endforeach
                          
                        </tbody>
                    </table>
                </div>


            </div>

        </div>
    </div>
</section>

 


<section>
    <!-- Modal Container -->
    <div id="ipModal" class="fixed inset-0 flex items-center justify-center bg-black/50 bg-opacity-50 hidden">
        <div
            class="w-full md:max-w-md xl:p-0 rounded-[3px] p-8 border border-gray-200/50 rounded-[5px] bg-white relative">
            <!-- Close Button -->
            <button id="closeIpModal"
                class="absolute top-2 right-2 text-gray-700 hover:text-red-500 text-xl font-bold">&times;</button>

            <div class="p-6 space-y-2 sm:p-8">

                <h2 class="text-xl font-semibold text-center">Add New IP Address</h2>

                <form action="{{ route('ip.store') }}" method="post">
                    @csrf
                    <div class="grid grid-cols-1  gap-4">

                       
                        <div>
                            <label class="block  cursor-pointer text-sm font-semibold ">IP Address</label>
                            <input type="text" name="ip" class="w-full border border-gray-400/40 rounded-lg px-4 py-2 mt-1"
                                value="{{ old('ip') }}" placeholder="Enter Ip Address" required="">
                        </div>

                        <div class="mt-2 flex space-x-4 justify-between">
                            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg w-full">Submit</button>
                          
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>

</section>




<!-- Ip listing -->


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const openBtn = document.getElementById("openDesignationModal");
        const modal = document.getElementById("ipModal");
        const closeBtn = document.getElementById("closeIpModal");

        // Show the modal
        openBtn.addEventListener("click", function () {
            modal.classList.remove("hidden");
        });

        // Hide the modal
        closeBtn.addEventListener("click", function () {
            modal.classList.add("hidden");
        });

        // Optional: Close the modal when clicking outside the modal content
        window.addEventListener("click", function (e) {
            if (e.target === modal) {
                modal.classList.add("hidden");
            }
        });
    });
</script>

    
@endsection
