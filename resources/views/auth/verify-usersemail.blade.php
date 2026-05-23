@extends('auth.layout.app')

@section('title','E-mail Verification')
@section('content')

<section class="bg-gray-50 ">
    <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">

        <div
            class="w-full bg-white rounded-lg shadow  md:mt-0 sm:max-w-md xl:p-0 ">
            <div class="p-6 space-y-2 sm:p-8">
                <div class=" flex justify-center">
                    <img src="{{ asset('dashboard/assets/img/LogoHorizontal.png') }}" alt="" class="w-36 h-14">
                </div>
                <h1
                    class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl  text-center mb-3">
                    Verify Your Email 
                </h1>
                <p class="text-center"> 
                    Enter verification code to complete E-mail Verification.
                </p>

                @if(session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 " role="alert">
                    <span class="font-medium">{{ session('success') }}</span> 
                </div>
                @endif

                
                @if(session('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">
                    <span class="font-medium">{{ session('error') }}</span> 
                </div>
                @endif


                <form class="space-y-4" action="{{ route('verify.useremail.otp') }}" method="post">
                    @csrf

                    <input type="hidden" name="user_id" value="{{ $user_id }}">
                    <div>
                      
                        <input type="text" name="verification_code" id="otp" placeholder="Enter Verification Code"
                            class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2 "
                            required="">
                        @error('verification_code')
                        <div class="p-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                            <span class="font-medium">{{ $message }}</span> 
                        </div>
                        @enderror
                            
                    </div>               
                    <button type="submit"
                        class="w-full text-white bg-blue-600 hover:bg-primary-700 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center  m-0">Verifiy</button>
                    
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection