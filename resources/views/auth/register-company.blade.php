@extends('auth.layout.app')

@section('title','Registration Form')
@section('content')

 
  <section class="bg-[#f9fafb]  overflow-y-hidden relative min-h-screen">
    <div class="grid grid-cols-2">
      <div class="bg-blue-500 p-8 h-screen">

      </div>
      <div class="bg-white h-screen">

      </div>
    </div>
    <div
      class="absolute w-full md:max-w-5xl h-9/10 border border-gray-300/30 bg-white top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 shadow-lg rounded-lg ">
      <div class="grid md:grid-cols-2">
        <div class="p-8 hidden md:flex justify-between flex-col items-center bg-blue-200/20">
          <div class="flex justify-start items-start mb-4 w-full">
            <img src="{{ asset('dashboard/assets/img/LogoHorizontal.png') }}" alt="" class="w-36" />
          </div>
          <div class="flex px-6 py-8 lg:py-0">
            <img src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/authentication/illustration.svg" alt=""
              class="max-w-sm" />
          </div>
        </div>
        <div class="py-5 px-8">
          <div class="flex flex-col items-center justify-center py-8 lg:py-0">
            <div class="flex md:hidden justify-center items-center mb-4 w-full">
              <img src="{{ asset('dashboard/assets/img/LogoHorizontal.png') }}" alt="" class="w-36" />
            </div>
            <div
              class="w-full rounded-[3px] sm:max-w-xl md:mt-0 p-8 border border-gray-200/50 rounded-[5px] bg-blue-200/7">

              <h1
                class="text-xl leading-tight font-bold tracking-tight text-gray-900 md:text-2xl  text-center mb-3">
                Create Your Company Account</h1>
              <div>
               
              </div>
              <div class="hidden md:block">

              </div>
              <form class="space-y-4 " action="{{ route('store.company') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 gap-2 mb-2">
                  <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-900 ">Company
                      Name</label>
                    <input type="text" name="company_name" id="name" value="{{ old('company_name') }}" 
                      class="focus:ring-blue-600 focus:border-blue-600 block w-full rounded-[3px] border border-gray-300/50 bg-gray-50/20 p-2 text-gray-900  placeholder:text-sm"
                      placeholder="Company name" />
                      @error('company_name')
                      <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                        <span class="font-medium">  {{ $message }}</span> 
                      </div>
                      @enderror

                  {{-- </div> --}}

                </div>
                

                  <div class="grid grid-cols-1 gap-2">
                    <div>
                      <label for="name" class="mb-2 block text-sm font-medium text-gray-900 ">Your
                        Name</label>
                      <input type="text" name="owner_name" id="name" value="{{ old('owner_name') }}"
                        class="focus:ring-blue-600 focus:border-blue-600 block w-full rounded-[3px] border border-gray-300/50 bg-gray-50/20 p-2 text-gray-900  placeholder:text-sm"
                        placeholder="Your name" />
                        @error('owner_name')
                        <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                          <span class="font-medium">  {{ $message }}</span> 
                        </div>
                        @enderror
                    </div>

                  </div>

                  <div>
                    <label for="username" class="mb-2 block text-sm font-medium text-gray-900 ">
                      E-mail</label>
                    <input type="email" name="company_email" id="username" value="{{ old('company_email') }}"
                      class="focus:ring-blue-600 focus:border-blue-600 block w-full rounded-[3px] border border-gray-300/50 bg-gray-50/20 p-2 text-gray-900  placeholder:text-sm"
                      placeholder="E-mail" />
                      @error('company_email')
                        <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                          <span class="font-medium">  {{ $message }}</span> 
                        </div>
                        @enderror
                   
                  </div>
                </div>


                <div class="grid grid-cols-1 gap-2">
                  <div>
                    <label for="password"
                      class="mb-2 block text-sm font-medium text-gray-900 ">Password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" value="{{ old('password') }}"
                      class="focus:ring-blue-600 focus:border-blue-600 block w-full rounded-[3px] border border-gray-300/50 bg-gray-50/20 p-2 text-gray-900  placeholder:text-sm" />
                      @error('password')
                        <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                          <span class="font-medium">  {{ $message }}</span> 
                        </div>
                        @enderror
                
                  </div>
                  <div>
                    <label for="password"
                      class="mb-2 block text-sm font-medium text-gray-900 ">Confirm-Password</label>
                    <input type="password" name="password_confirmation" id="password" placeholder="••••••••" value="{{ old('confirm_password') }}"
                      class="focus:ring-blue-600 focus:border-blue-600 block w-full rounded-[3px] border border-gray-300/50 bg-gray-50/20 p-2 text-gray-900  placeholder:text-sm"
                      required="" />
                      @error('password_confirmation')
                        <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                          <span class="font-medium">  {{ $message }}</span> 
                        </div>
                        @enderror
                  </div>
                </div>
                <div class="flex items-center justify-between">
                  <div class="flex items-start">
                    <div class="flex h-5 items-center">
                      <input id="remember" aria-describedby="remember" type="checkbox"
                        class="focus:ring-blue-300 placeholder:text-sm"
                        required="" />
                    </div>
                    <div class="ml-3 text-sm">
                      <label for="remember" class="text-gray-500 ">Remember me</label>
                    </div>
                  </div>
                 
                </div>
                <div class="flex flex-col gap-3 justify-center items-center w-full">
                  <button type="submit"
                    class=" hover:bg-blue-700 focus:ring-blue-300  rounded-[3px] bg-blue-600 px-10 py-2.5 text-center text-sm font-medium text-white focus:ring-4 focus:outline-none ">Sign
                    in to your account</button>
                  <p class="text-sm font-light text-gray-500 ">Already have an account yet? <a
                      href="{{ route('login') }}" class="text-blue-600  font-medium hover:underline">Sign In</a></p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  

@endsection