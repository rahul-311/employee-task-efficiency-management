@extends('dashboard.layouts.app')
@section('title','Edit Client Profile')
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

                    <form  class="space-y-3  bg-white p-6 rounded-sm shadow-[5px]" action="{{ route("update.client.details") }}" method="post" enctype="multipart/form-data">

                                @csrf

                                <input type="hidden" name="client_id" value="{{ $client->id }}">

                                <div class="grid md:grid-cols-3 gap-3">
                                    <div>
                                        <label for="client_name" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Client Name</label>
                                        <input type="text" name="client_name" id="client_name" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Client Name" required="" value="{{ $client->name }}">

                                        @error('client_name')
                                           <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                            {{$message}}
                                          </div>
                                        @enderror


                                    </div>
                                    <div>
                                        <label for="contact_person" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Contact Person</label>
                                        <input type="text" name="contact_person" id="contact_person" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Contact Person" required="" value="{{ $client->contact_person }}">

                                        @error('contact_person')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>
                                    <div>
                                        <label for="Email Id" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Your Email</label>
                                        <input type="text" name="email" id="email" class="bg-gray-50/10  border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Email-id" required="" value="{{ $client->contact_email  }}">

                                        @error('email')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror


                                    </div>
                                </div>

                                  <div class="grid md:grid-cols-1 gap-3">

                                    <div>
                                        <label for="Mobile Number" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Description</label>
                                        <textarea type="text" name="description" id="description" value="{{ $client->contact_number  }}" class="bg-gray-50/10 p-2 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Write description..." required=""  >{{ $client->description  }}</textarea>

                                        @error('description')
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
                                        <input type="text" name="mobile" id="mobile" value="{{ $client->contact_number  }}" class="bg-gray-50/10 p-2 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Mobile Number" required=""  >

                                        @error('mobile')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>


                                      <div>
                                        <label for="instagram_link" class="block mb-2 text-sm font-medium text-gray-900 ">
                                           Social link (Instagram)</label>
                                        <input type="url" name="instagram_link" id="instagram_link" value="{{ $client->instagram  }}" class="bg-gray-50/10 p-2 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Instagram Profile Url"  >

                                        @error('instagram_link')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>



                                     <div>
                                        <label for="facebook_link" class="block mb-2 text-sm font-medium text-gray-900 ">
                                           Social link (Facebook)</label>
                                        <input type="url" name="facebook_link" id="facebook_link" value="{{ $client->facebook  }}" class="bg-gray-50/10 p-2 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Facebook Profile Url"  >

                                        @error('facebook_link')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>



                                </div>

                                <div class="grid md:grid-cols-3 gap-3">

                                  <div>
                                        <label for="linkedIn_link" class="block mb-2 text-sm font-medium text-gray-900 ">
                                           Social link (Linked-In)</label>
                                        <input type="url" name="linkedIn_link" id="linkedIn_link" value="{{ $client->linkedin  }}" class="bg-gray-50/10 p-2 border border-gray-300/40 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" placeholder="Linked Profile Url"  >

                                        @error('linkedIn_link')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                    </div>

                                       <div>
                                        <label for="client_status" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Client Status
                                        </label>

                                        <select id="client_status" name="client_status"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required>

                                            <option value="active"
                                                {{ $client->status == 'active' ? 'selected' : '' }}>
                                                Active
                                            </option>


                                            <option value="deactive"
                                                {{ $client->status == 'deactive' ? 'selected' : '' }}>
                                                Deactive
                                            </option>


                                        </select>
                                    </div>


                                    <div>
                                        <label for="services" class="block mb-2 text-sm font-medium text-gray-900">
                                            Services
                                        </label>
                                        <select id="services" name="services[]" multiple
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 text-sm">
                                            @php $selectedServices = $client->services ?? []; @endphp
                                            <option value="Social Media" {{ in_array('Social Media', $selectedServices) ? 'selected' : '' }}>Social Media</option>
                                            <option value="Ads" {{ in_array('Ads', $selectedServices) ? 'selected' : '' }}>Ads</option>
                                            <option value="Web Development" {{ in_array('Web Development', $selectedServices) ? 'selected' : '' }}>Web Development</option>
                                        </select>
                                        <p class="text-xs text-gray-400 mt-1">Hold Ctrl to select multiple</p>
                                    </div>

                                </div>

                                <div class="grid md:grid-cols-3 gap-3">

                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-gray-900 " for="old_client_logo">Client Logo</label>
                                        <input class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  text-sm" type="hidden" name="old_client_logo" value="{{ $client->logo }}">

                                        <input class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  text-sm" type="file" name="new_client_logo">

                                        @error('new_client_logo')
                                        <div class="p-4 mb-2 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                                         {{$message}}
                                         </div>
                                        @enderror

                                        <div class="my-2">
                                            <img src="{{ asset('storage/clients/'.$client->logo) }}" alt="" class="w-32 h-32">
                                        </div>

                                    </div>
                                </div>



                            <button type="submit" class=" w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-sm text-sm px-5 py-2.5 text-center ">Edit Details</button>

                            </form>


                        </div>
                    </div>


        </div>
        </div>
</div>




@endsection
