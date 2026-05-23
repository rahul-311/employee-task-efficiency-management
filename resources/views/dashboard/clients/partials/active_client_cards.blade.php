

<div class="grid grid-cols-1 md:grid-cols-2 gap-3 py-2">

 @foreach ($active_clients as $active_client)
    <!-- Your client card as in main view -->
    <div class="flex flex-col w-full  pl-1 bg-blue-100 border border-dashed  justify-center items-center border-gray-400/40 transition-transform duration-300 hover:scale-102 rounded-lg shadow-lg shadow-gray-100 ">
           <a href="{{ route("client.details",$active_client->id) }}" class="w-full">
            
            <div class="w-full">
                <div class="py-1 gap-2 text-white flex">
                    
                    <img src="{{ asset('storage/clients/'.$active_client->logo) }}" class=" transition-transform duration-500 hover:scale-110 h-24 border border-dashed border-blue-200 bg-white rounded-md object-contain w-24">
                    <div class="w-full">

                        <div class="">
                        
                            <h3 class="text-md font-bold text-blue-600 landing">
                             
                                 {{ $active_client->name }}
                               
                            </h3>
                          
                            
                        </div>
                        <div class="flex gap-y-1 flex-col mt-1">
                            <div class="flex gap-2 flex-wraps items-center">
                                <div class="flex gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-blue-500" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M21 3C21.5523 3 22 3.44772 22 4V20.0066C22 20.5552 21.5447 21 21.0082 21H2.9918C2.44405 21 2 20.5551 2 20.0066V19H20V7.3L12 14.5L2 5.5V4C2 3.44772 2.44772 3 3 3H21ZM8 15V17H0V15H8ZM5 10V12H0V10H5ZM19.5659 5H4.43414L12 11.8093L19.5659 5Z">
                                        </path>
                                    </svg>
                                
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-gray-700">
                                        {{ $active_client->contact_email }}</h4>
                                </div>
                            </div>
                            <div class="flex justify-between items-center flex-wrap gap-2">
                                <!-- Left: Contact Number -->
                                <div class="flex items-center gap-2">
                                    <!-- Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 fill-blue-500" viewBox="0 0 24 24">
                                        <path d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.599 14.5049 21 14.9389 21 15.4606V19.9234C21 20.4361 20.6122 20.8657 20.1022 20.9181C19.5723 20.9726 19.0377 21 18.5 21C9.93959 21 3 14.0604 3 5.5C3 4.96227 3.02742 4.42771 3.08189 3.89776C3.1343 3.38775 3.56394 3 4.07665 3H8.53942C9.0611 3 9.49513 3.40104 9.5363 3.92109C9.66467 5.54288 10.1317 7.09764 10.9002 8.50444C11.1427 8.9484 11.0155 9.50354 10.6039 9.79757L9.36556 10.6821ZM6.84425 10.0252L8.7442 8.66809C8.20547 7.50514 7.83628 6.27183 7.64727 5H5.00907C5.00303 5.16632 5 5.333 5 5.5C5 12.9558 11.0442 19 18.5 19C18.667 19 18.8337 18.997 19 18.9909V16.3527C17.7282 16.1637 16.4949 15.7945 15.3319 15.2558L13.9748 17.1558C13.4258 16.9425 12.8956 16.6915 12.3874 16.4061L12.3293 16.373C10.3697 15.2587 8.74134 13.6303 7.627 11.6707L7.59394 11.6126C7.30849 11.1044 7.05754 10.5742 6.84425 10.0252Z"></path>
                                    </svg>
                                    <!-- Contact Number -->
                                    <h4 class="text-xs font-bold text-gray-700">{{ $active_client->contact_number }}</h4>
                                </div>

                             
                            </div>

                            @if($active_client->services && count($active_client->services) > 0)
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach($active_client->services as $service)
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $service === 'Social Media' ? 'bg-purple-100 text-purple-700' : ($service === 'Ads' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700') }}">{{ $service }}</span>
                                @endforeach
                            </div>
                            @endif

                        </div>

                    </div>
                </div>

            </div>
            </a>

    </div>

    
 @endforeach

</div>