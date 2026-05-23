@extends('auth.layout.app')

@section('title','Login')
@section('content')



    <section class="bg-blue-200/10">
        <div class="grid md:grid-cols-2">
            <div class="flex justify-center bg-blue-500 p-8 h-screen">

        

                <img src="{{ asset('dashboard/assets/img/login-page.png') }}" alt=""
                />

            </div>
            <div class="bg-white h-screen flex justify-center items-center ">
                <div class="w-full md:mt-0 md:max-w-md xl:p-0 rounded-[3px] md:mt-0 p-8 border border-gray-200/50 rounded-[5px] bg-blue-200/7">
                    <div class="p-6 space-y-2 sm:p-8">
                        <div class=" flex justify-center">
                            <img src="{{ asset('dashboard/assets/img/LogoHorizontal.png') }}" alt="" class="w-36 h-14">
                        </div>
                        <h1
                            class="text-xl text-center font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                            Sign In to Your Own Account
                        </h1>
                        <p class="text-center">
                            Sign in to manage your company and streamline operations.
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

                        <form class="space-y-3" action="{{ route('login') }}" method="post">
                            @csrf
                            <div>
                                <label for="email"
                                    class="block mb-2 text-sm font-medium text-gray-900 ">Your
                                    email</label>
                                <input type="email" name="email" value="{{ old('email') }}" id="email"
                                    class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                    placeholder="name@company.com" required="">
                                @error('email')
                                <div class="p-2 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                    <span class="font-medium">{{ $message }}</span>
                                </div>
                                @enderror   
                            </div>




                            <div class="relative">
                                <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
                                
                                <input type="password" name="password" value="{{ old('password') }}" id="password" placeholder="••••••••"
                                    class="bg-gray-50/70 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2 pr-10 placeholder:text-sm"
                                    required>

                                <!-- Eye Icon Button -->
                                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 top-[28px] right-0 px-3 flex items-center text-gray-600">
                                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>

                                @error('password')
                                <div class="p-4 mt-2 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
                                    <span class="font-medium">{{ $message }}</span>
                                </div>
                                @enderror
                            </div>




                            <div class="flex items-center justify-between">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="remember" aria-describedby="remember" type="checkbox"
                                            class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-blue-300 "
                                            >
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="remember" class="text-gray-500 ">Remember
                                            me</label>
                                    </div>
                                </div>
                                <a href="{{ route('forget.password') }}"
                                    class="text-sm font-medium text-blue-600 hover:underline ">Forgot
                                    password?</a>
                            </div>
                            <button type="submit"
                                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Sign
                                in</button>
                            <p class="text-sm font-light text-gray-500 ">
                                Don’t have an account yet? <a href="{{ route('register.company') }}"
                                    class="font-medium text-blue-600 hover:underline ">Sign up</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
        </div> -->
    </section>



<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.056 10.056 0 012.272-3.592M9.88 9.88a3 3 0 104.243 4.243M3 3l18 18" />`; // eye-off icon
        } else {
            password.type = 'password';
            icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`; // eye icon
        }
    }
</script>


@endsection