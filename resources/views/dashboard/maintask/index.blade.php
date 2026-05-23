@extends('dashboard.layouts.app')
@section('title','Main Task List')
@section('content')



 <!-- Designation listing -->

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
                                <a href="#"
                                    class="open-sidebar inline-flex items-center justify-center rounded-md text-sm font-semibold ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-0 disabled:opacity-50 disabled:pointer-events-none bg-blue-500 hover:bg-blue/800 h-10 px-4 py-[10px] whitespace-nowrap"
                                    id="openModal">
                                    Add New Main Task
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
                <div class="md:p-3 bg-white text-black border border-gray-300/40 overflow-x-auto">
                    <table class="w-full text-left border-separate border border-gray-400 border-collaps" id="example">
                        <thead
                            class="h-14 text-xs text-gray-700 uppercase bg-gray-50 ">
                            <tr class="font-medium text-xs text-gray-700">
                                <th class="!border !border-gray-400">Sr.No</th>
                                <th class="!border !border-gray-400">Main Task</th>
                                <th class="!border !border-gray-400">Department Name</th>
                                <th class="!border !border-gray-400 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody
                            class="text-gray-700 text-sm bg-white border-b  border-gray-200 hover:bg-gray-50 ">
                           
                           <?php $count=1; ?>

                            @foreach ($maintasks as $maintask)
                            
                            <tr class="border-b border-gray-300/40 hover:bg-gray-50 h-10">
                                <td class="p-3 !border !border-gray-400 text-md font-semibold text-gray-800/80">{{ $count++ }}</td>

                                <td class="p-3 !border !border-gray-400 text-md font-semibold text-gray-800/80">{{ $maintask->task_name }}</td>

                                <td class="p-3 !border !border-gray-400 text-md font-semibold text-gray-800/80">
                                
                                      {{-- Loop over associated departments --}}
                                      @if ($maintask->department)
                                      {{ $maintask->department->name }}
                                        @else
                                            No department assigned
                                        @endif
                                
                                </td>

                                <td class="p-3 !border !border-gray-400 gap-10 h-10 flex justify-center items-center">
                                    <button class="text-blue-500 hover:text-blue-700 edit-btn" data-id="{{ $maintask->id }}" data-name="{{ $maintask->task_name }}" data-department="{{ $maintask->department->name }}">
                                        <i class="fas fa-edit text-xl"></i>
                                    </button>
                                    <button" class="text-red-500 hover:text-red-700">
                                        <form method="POST" action="{{ route('mainTask.destroy',$maintask->id) }}">
                                            @csrf
                                            @method('delete')
                                            <button type="submit"><i class="fas fa-trash-alt text-xl"></i></button>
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
    <div id="modal" class="fixed inset-0 flex items-center justify-center bg-black/50 bg-opacity-50 hidden">
        <div
            class="w-full md:max-w-md xl:p-0 rounded-[3px] p-8 border border-gray-200/50 rounded-[5px] bg-white relative">
            <!-- Close Button -->
            <button id="closeModal"
                class="absolute top-2 right-2 text-gray-700 hover:text-red-500 text-xl font-bold">&times;</button>

            <div class="p-6 space-y-2 sm:p-8">

                <h2 class="text-xl font-semibold text-center">Add New Main Task</h2>

                <form action="{{ route('maintask.store') }}" method="post">
                    @csrf
                    <div class="grid grid-cols-1  gap-4">

                        <div>
                            <label class="block  cursor-pointer text-sm font-semibold ">Department Name</label>
                            <select type="text" name="department_id" class="w-full border border-gray-400/40 rounded-lg px-4 py-2 mt-1" required="">
                            <option value="" selected disabled>Select the department</option>
                            
                            @foreach ($departments_data as $department)
                              <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block  cursor-pointer text-sm font-semibold ">Main Task</label>
                            <input type="text" name="main_task" class="w-full border border-gray-400/40 rounded-lg px-4 py-2 mt-1"
                                value="{{ old('main_task') }}" placeholder="Main Task" required="">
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


<section>


   
    <!-- Edit sModal Container -->
 <div id="editModal" class="fixed inset-0 flex items-center justify-center bg-black/50 bg-opacity-50 hidden">
     <div class="w-full md:max-w-md xl:p-0 rounded-[3px] p-8 border border-gray-200/50 rounded-[5px] bg-white relative">
         <!-- Close Button for Edit Modal -->
         <button id="closeEditModal"
                 class="absolute top-2 right-2 text-gray-700 hover:text-red-500 text-xl font-bold">&times;</button>
 
         <div class="p-6 space-y-2 sm:p-8">
 
             <h2 class="text-xl font-semibold text-center">Edit Main Task Details</h2>
 
             <form id="editMainTaskForm" method="POST">
                 @csrf
                 @method('put')
 
                 <input type="hidden" name="id" id="mainTaskId">
                  
                 <div class="grid grid-cols-1 gap-4">

                    <div>
                        <label class="block  cursor-pointer text-sm font-semibold ">Department Name</label>
                        <select id="departmentName" name="department_id" class="w-full border border-gray-400/40 rounded-lg px-4 py-2 mt-1" required="">
                        <option value="" selected disabled>Select the department</option>
                        
                        @foreach ($departments_data as $department)
                          <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach

                        </select>

                     

                    </div>

                     <div>
                         <label class="block cursor-pointer text-sm font-semibold">Main Task</label>
                         <input type="text" name="mainTaskName" id="mainTaskName" class="w-full border border-gray-400/40 rounded-lg px-4 py-2 mt-1"
                                placeholder="Designation Name" required="">
                     </div>
 
                     <div class="mt-2 flex space-x-4 justify-between text-center">
 
                         <button class="bg-blue-600 text-white px-6 py-2 rounded-lg w-full text-center">Submit</button>
                         
                     </div>
                 </div>
             </form>
 
         </div>
     </div>
 </div>
 
 
 </section>


 

 <script>
    // When the Edit button is clicked
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
            const mainTaskId = this.getAttribute('data-id');
            const mainTaskName = this.getAttribute('data-name');
            const departmentName = this.getAttribute('data-department');

            // Set the department id and designation name in the modal fields
            document.getElementById('mainTaskId').value = mainTaskId;
            document.getElementById('mainTaskName').value = mainTaskName;
            
            // Set the department name (need to select the corresponding department option)
            const departmentSelect = document.getElementById('departmentName');
            for (let i = 0; i < departmentSelect.options.length; i++) {
                if (departmentSelect.options[i].text === departmentName) {
                    departmentSelect.selectedIndex = i;
                    break;
                }
            }

            // Set the form action dynamically
            const formAction = `/main-tasks/${mainTaskId}`;
            document.getElementById('editMainTaskForm').action = formAction;

            // Show the modal by removing the 'hidden' class
            document.getElementById('editModal').classList.remove('hidden');
        });
    });

    // Close modal when clicking on the close button (×) for edit modal
    document.getElementById('closeEditModal').addEventListener('click', function() {
        document.getElementById('editModal').classList.add('hidden');
    });

    // Close modal when clicking outside of the modal
    window.addEventListener('click', function(event) {
        if (event.target === document.getElementById('editModal')) {
            document.getElementById('editModal').classList.add('hidden');
        }
    });
</script>




<!-- Departments listing -->

    
@endsection
