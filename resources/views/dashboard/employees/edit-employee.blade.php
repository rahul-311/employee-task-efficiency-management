@extends('dashboard.layouts.app')
@section('title','Edit Employee Profile')
@section('content')


    

<div class="pl-30 mt-14 bg-gray-100 h-full pr-4 pb-16">
    <div class="pt-5">
        <div class="rounded overflow-hidden shadow-sm shadow-gray-100 bg-white w-full  mx-auto">
                <div class=" ">

                    <div
                    class="border-b-1 bg-gradient-to-l from-blue-200 to-blue-600 rounded-t-md border-gray-300 border-dashed py-3 px-3 flex ">
                    <h2 class="text-lg text-white font-bold ">Edit Profile </h2>
                </div>
                <div>
               

                 <!-- Tab Content -->
                 <div class=" ">
                    <div id="overview" class="tab-content  rounded-sm mt-4">
                        <div class="">
                 
                            <form id="profileForm" class="space-y-3  bg-white p-6 rounded-sm shadow-[5px]" action="{{ route('update.employee.details') }}" method="post" enctype="multipart/form-data">

                                @csrf

                                <input type="hidden" name="emp_id" value="{{ $employeeDetail->id }}">
    
                                <div class="grid md:grid-cols-3 gap-3">
                                    <div>
                                        <label for="username" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Your Name</label>
                                        <input type="text" name="username" id="username" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Your Name" required="" value="{{ $employeeDetail->name }}">

                                        @error('username')
                                           <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                            {{$message}}
                                          </div>
                                        @enderror


                                    </div>
                                    <div>
                                        <label for="Employee Id" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Employee Id</label>
                                        <input type="text" name="employeeId" id="employeeId" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Employee Id" required="" value="{{ $employeeDetail->employee_id }}">

                                        @error('employeeId')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>
                                    <div>
                                        <label for="Email Id" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Your Email</label>
                                        <input type="text" name="email" id="email" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Email-id" required="" value="{{ $employeeDetail->email  }}">

                                        @error('email')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror


                                    </div>
                                </div>
                                <div class="grid md:grid-cols-3 gap-3">
                                   
                                    <div>
                                        <label for="Mobile Number" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Mobile Number</label>
                                        <input type="text" name="mobile" id="mobile" value="{{ $employeeDetail->mobile_num }}" class="bg-gray-50/10 p-2 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Mobile Number" required=""  >
                                     
                                        @error('mobile')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>

                                    <div>
                                        <label for="departments" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Select Department
                                        </label>
                                    
                                        <select id="department" name="department" 
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required>
                                    
                                            <option value="" disabled {{ !$employeeDetail->department_id ? 'selected' : '' }}>Select Department</option>
                                    
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}" 
                                                    {{ $employeeDetail->department_id == $department->id ? 'selected' : '' }}>
                                                    {{ $department->name }}
                                                </option>
                                            @endforeach
                                    
                                        </select>
                                    </div>

                                    <div>
                                        <label for="designation" class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                            Designation</label>
                                        
                                        <select id="designation" name="designation"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                                            {{-- <option value="" selected disabled>Select Designation</option> --}}

                                            <option value="" disabled {{ !$employeeDetail->designation_id ? 'selected' : '' }}>Select Designation</option>
   
                                        </select>
                                        
                                    </div>
                                </div>
                                <div class="grid md:grid-cols-3 gap-3">
                                    <div>
                                        <label for="roles" class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                            Role</label>
                                            <select id="emp_roles" name="emp_roles"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required>
                                        
                                            <option value="" disabled {{ !$employeeDetail->role_id ? 'selected' : '' }}>Select Role</option>
                                        
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}" {{ $employeeDetail->role_id == $role->id ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        
                                        </select>
                                        
                                    </div>
                                    <div>
                                        <label for="Joining Date" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Joining Date</label>
                                        <input type="date" name="joining_date" id="joining_date" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  text-sm" placeholder="Joining Date" required="" value="{{ $employeeDetail->joining_date }}" >

                                        @error('joining_date')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="birth_date" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Birthday Date</label>
                                        <input type="date" name="birth_date" id="birth_date" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  text-sm" placeholder="Birthday Date" required="" value="{{ $employeeDetail->birth_date }}" >

                                        @error('birth_date')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>
                                </div>
                                <div class="grid md:grid-cols-3 gap-3">
                                   
                                    <div>
                                        <label for="blood_group" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Blood Group</label>
                                        <input type="text" name="blood_group" id="blood_group" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm " placeholder="Blood Group" required="" value="{{ $employeeDetail->blood_group }}" >
                                        
                                        @error('blood_group')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="gender" class="block mb-2 text-sm font-medium text-gray-900 ">Gender</label>
                                        <select id="gender" name="gender"
                                            class="bg-gray-50/10 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 text-sm" required>
                                            
                                            <option class="text-sm" disabled {{ !$employeeDetail->gender ? 'selected' : '' }}>Select Gender</option>
                                            <option value="Male" class="text-sm" {{ $employeeDetail->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" class="text-sm" {{ $employeeDetail->gender == 'Female' ? 'selected' : '' }}>Female</option>

                                        </select>

                                    </div>

                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-gray-900 " for="profile_picture">Upload file</label>
                                        <input class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  text-sm" type="hidden" name="old_profile_picture" value="{{ $employeeDetail->profile_picture }}">

                                        <input class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  text-sm" type="file" name="new_profile_picture" value="{{ $employeeDetail->profile_picture }}">

                                        @error('new_profile_picture')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                        <div class="my-2">
                                            <img src="{{ asset('storage/employees/'.$employeeDetail->profile_picture) }}" alt="" class="w-32 h-32">
                                        </div>
    
                                    </div>
                                </div>
                               
    
                              
                                    <button type="submit" class=" w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-sm text-sm px-5 py-2.5 text-center ">Edit Details</button>
    
                            </form>


                        </div>
                    </div>

                    <div id="task" class="tab-content hidden mt-5">

                        <form id="profileForm" class="space-y-3 bg-white p-6 rounded-sm shadow-[5px]" action="{{ route('update.password') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="emp_id" value="{{ $employeeDetail->id }}">
                        
                            <div class="grid md:grid-cols-2 gap-3">
                                <div>
                                    <label for="new_password" class="block mb-2 text-sm font-medium text-gray-900 ">New Password</label>
                                    <input type="password" name="new_password" id="new_password" class="bg-gray-50/10 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="New Password" required>
                                </div>
                                <div>
                                    <label for="new_password_confirmation" class="block mb-2 text-sm font-medium text-gray-900 ">Confirm New Password</label>
                                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="bg-gray-50/10 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" placeholder="Confirm New Password" required>
                                </div>
                            </div>
                            <button type="submit" id="editBtnEmp" class="w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-sm text-sm px-5 py-2.5 text-center ">Change Password</button>
                        </form>
                        

                    </div>

        </div>
        </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var selectedDepartment = "{{ $employeeDetail->department_id }}";
        var selectedDesignation = "{{ $employeeDetail->designation_id }}";

        // Load designations on page load (for edit mode)
        if (selectedDepartment) {
            $.ajax({
                url: "{{ route('get.designations') }}",
                type: "GET",
                data: { department_id: selectedDepartment },
                success: function(response) {
                    $('#designation').empty().append('<option value="" disabled>Select Designation</option>');
                    $.each(response, function(key, value) {
                        var selected = (value.id == selectedDesignation) ? 'selected' : '';
                        $('#designation').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                    });
                }
            });
        }

        // Load designations on department change
        $('#department').on('change', function() {
            var departmentId = $(this).val();
            $('#designation').empty().append('<option value="" disabled selected>Loading...</option>');

            if (departmentId) {
                $.ajax({
                    url: "{{ route('get.designations') }}",
                    type: "GET",
                    data: { department_id: departmentId },
                    success: function(response) {
                        $('#designation').empty().append('<option value="" disabled selected>Select Designation</option>');
                        $.each(response, function(key, value) {
                            $('#designation').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#designation').empty().append('<option value="" selected disabled>Select Designation</option>');
            }
        });
    });
</script>


    
@endsection
