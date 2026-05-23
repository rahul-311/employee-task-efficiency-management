@extends('dashboard.layouts.app')
@section('title','All Members')
@section('content')

<main class="pl-2 md:pl-30 pr-5 md:pr-8  pt-1 bg-gray-100 mx-auto pb-10 ">
    <div class="h-16 shadow bg-blue-500 shadow-gray-50 mt-16 flex justify-between items-center p-4 rounded">
        <h2 class="font-bold text-md md:text-xl text-white ">Team Members</h2>
        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit ">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24" fill="currentColor"><path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z"></path></svg>
            <input
            type="text"
            id="searchInput"
            placeholder="Search member here....."
            class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm"
          />
          
          </div>
          
    </div>

    <div id="employeeList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-4 mt-5">
       
     @foreach ($employeeDetail as $employee)
     
     @if ($employee->department->name==='Manager')
     <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
     <div class="bg-gray-100">
        <div class="bg-gradient-to-tl from-[#eaeef1] to-[#2577fc] shadow shadow-gray-50 space-y-4 
                    transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
            
            <div class="flex items-center justify-between p-0.5">
                <div class="flex items-center justify-between gap-3 w-full">
                    <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                        class="w-20 h-20 
                               transition-transform duration-500 hover:scale-110 " />
                    <div class="w-full">
                        <h2 class="text-xl font-bold text-white"> <a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }} </a></h2>
                        <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                    </div>
                    <div class="flex justify-end pr-3 ">
                        <a href="{{ route('employee.details', $employee->id) }}">
                             <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-blue-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                             </div>
                        </a>
                    </div>
                    
                </div>
            </div>
    
            
    
        </div>
    </div>

     </div>
    
     @elseif ($employee->department->name==='HR-Admin')
     <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
            <div class="bg-gray-100">
                <div class="bg-gradient-to-tl from-[#eaeef1] to-[#f6339a] shadow shadow-gray-50 space-y-4 
                            transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
                    
                    <div class="flex items-center justify-between p-0.5 ">
                        <div class="flex items-center justify-between gap-3 w-full">
                            <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                                class="w-20 h-20 
                                    transition-transform duration-500 hover:scale-110 " />
                            <div class="w-full">
                                <h2 class="text-xl font-bold text-white"><a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }}</a></h2>
                                <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                            </div>
                            <div class="flex justify-end pr-3 ">
                                <a href="{{ route('employee.details', $employee->id) }}">
                                <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-pink-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                                </div>
                                </a>
                            </div>
                            
                        </div>
                    </div>
            
                    
            
                </div>
            </div> 
     </div> 

    @elseif ($employee->department->name==='Accountant')
    <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
        <div class="bg-gray-100">
            <div class="bg-gradient-to-tl from-[#eaeef1] to-[#7ccf00] shadow shadow-gray-50 space-y-4 
                        transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
                
                <div class="flex items-center justify-between p-0.5 ">
                    <div class="flex items-center justify-between gap-3 w-full">
                        <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                            class="w-20 h-20 
                                transition-transform duration-500 hover:scale-110 " />
                        <div class="w-full">
                            <h2 class="text-xl font-bold text-white"> <a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }}</a></h2>
                            <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                        </div>
                        <div class="flex justify-end pr-3 ">
                            <a href="{{ route('employee.details', $employee->id) }}">
                            <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-lime-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                            </div>
                            </a>
                        </div>
                        
                    </div>
                </div>
        
                
        
            </div>
        </div>
    </div>

    @elseif ($employee->department->name==='Digital Marketing')
    <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
        <div class="bg-gray-100">
            <div class="bg-gradient-to-tl from-[#eaeef1] to-[#00a6f4] shadow shadow-gray-50 space-y-4 
                        transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
                
                <div class="flex items-center justify-between p-0.5 ">
                    <div class="flex items-center justify-between gap-3 w-full">
                        <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                            class="w-20 h-20 
                                transition-transform duration-500 hover:scale-110 " />
                        <div class="w-full">
                            <h2 class="text-xl font-bold text-white"> <a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }}</a></h2>
                            <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                        </div>
                        <div class="flex justify-end pr-3 ">
                            <a href="{{ route('employee.details', $employee->id) }}">
                            <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-sky-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                            </div>
                            </a>
                        </div>
                        
                    </div>
                </div>
        
                
        
            </div>
        </div> 
    </div> 
    @elseif ($employee->department->name==='Web Developement')

    <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
        <div class="bg-violet-100">
            <div class="bg-gradient-to-tl from-[#eaeef1] to-[#ff6900] shadow shadow-gray-50 space-y-4 
                        transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
                
                <div class="flex items-center justify-between p-0.5 ">
                    <div class="flex items-center justify-between gap-3 w-full">
                        <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                            class="w-20 h-20 
                                transition-transform duration-500 hover:scale-110 " />
                        <div class="w-full">
                            <h2 class="text-xl font-bold text-white"> <a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }}</a></h2>
                            <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                        </div>
                        <div class="flex justify-end pr-3 ">
                            <a href="{{ route('employee.details', $employee->id) }}">
                            <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-orange-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                            </div>
                            </a>
                        </div>
                        
                    </div>
                </div>
        
                
        
            </div>
        </div>
    </div>
    
    @elseif ($employee->department->name==='Graphic Designing')

    <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
        <div class="bg-gray-100">
            <div class="bg-gradient-to-tl from-[#eaeef1] to-[#009689] shadow shadow-gray-50 space-y-4 
                        transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
                
                <div class="flex items-center justify-between p-0.5  ">
                    <div class="flex items-center justify-between gap-3 w-full">
                        <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                            class="w-20 h-20 
                                transition-transform duration-500 hover:scale-110 " />
                        <div class="w-full">
                            <h2 class="text-xl font-bold text-white"> <a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }}</a></h2>
                            <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                        </div>
                        <div class="flex justify-end pr-3 ">
                            <a href="{{ route('employee.details', $employee->id) }}">
                            <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-teal-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                            </div>
                            </a>
                        </div>
                        
                    </div>
                </div>
        
                
        
            </div>
        </div> 
    </div> 

    @elseif ($employee->department->name==='Sales')
    <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
        <div class="bg-gray-100">
            <div class="bg-gradient-to-tl from-[#eaeef1] to-[#e7000b] shadow shadow-gray-50 space-y-4 
                        transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
                
                <div class="flex items-center justify-between p-0.5  ">
                    <div class="flex items-center justify-between gap-3 w-full">
                        <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                            class="w-20 h-20 
                                transition-transform duration-500 hover:scale-110 " />
                        <div class="w-full">
                            <h2 class="text-xl font-bold text-white"> <a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }}</a></h2>
                            <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                        </div>
                        <div class="flex justify-end pr-3 ">
                            <a href="{{ route('employee.details', $employee->id) }}">
                            <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-red-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                            </div>
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div> 
    </div> 

    @elseif ($employee->department->name==='Seo & Ads')
    <div class="employee-card" data-name="{{ strtolower($employee->name) }}">
        <div class="bg-gray-100">
            <div class="bg-gradient-to-tl from-[#eaeef1] to-[#4f39f6] shadow shadow-gray-50 space-y-4 
                        transition-all duration-500 ease-in-out transform hover:scale-[1.01] hover:shadow-md animate-fade-in rounded">
                
                <div class="flex items-center justify-between p-0.5  ">
                    <div class="flex items-center justify-between gap-3 w-full">
                        <img src="{{ asset('storage/employees/'.$employee->profile_picture) }}" alt="Avatar"
                            class="w-20 h-20 
                                transition-transform duration-500 hover:scale-110 " />
                        <div class="w-full">
                            <h2 class="text-xl font-bold text-white"> <a href="{{ route('employee.details', $employee->id) }}">{{ $employee->name }}</a></h2>
                            <p class="text-md font-semibold text-white">{{ $employee->designation->name }}</p>
                        </div>
                        <div class="flex justify-end pr-3 ">
                            <a href="{{ route('employee.details', $employee->id) }}">
                            <div class="h-10 w-10 rounded-full bg-white flex justify-center items-center ">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-indigo-600" viewBox="0 0 24 24" fill="currentColor"><path d="M5.63589 19.7784L4.22169 18.3644L15.657 6.92908L10.0712 6.92908V4.92908L19.0712 4.92908L19.0712 13.9291H17.0712L17.0712 8.34326L5.63589 19.7784Z"></path></svg>
                            </div>
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div> 
    </div> 
    @endif


     @endforeach
       
       




      
       
     
      
      
    </div>



</main>



<script>

    document.getElementById('searchInput').addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        const cards = document.querySelectorAll('#employeeList .employee-card');
    
        cards.forEach(card => {
            const name = card.dataset.name;
            card.style.display = name.includes(searchTerm) ? 'block' : 'none';
        });
    });

</script>
    

    
@endsection
