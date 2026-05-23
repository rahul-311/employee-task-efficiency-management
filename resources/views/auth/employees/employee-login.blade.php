@extends('auth.layout.app')
@section('title','Employee Login Form')
@section('content')


<section class="bg-blue-200/10">

    <div class="grid md:grid-cols-2">
        <div class="hidden bg-blue-500 p-8 h-screen md:block">

        </div>
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
            <div
                class="w-full md:mt-0 md:max-w-md xl:p-0 rounded-[3px] md:mt-0 p-8 border border-gray-200/50 rounded-[5px] bg-blue-200/7">
                <div class="p-6 space-y-2 sm:p-8">
                    <div class=" flex justify-center">
                        <img src="{{ asset('dashboard/assets/img/LogoHorizontal.png') }}" alt="" class="w-36 h-14">
                    </div>
                    <h1
                        class=" text-center text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        Sign in to your account
                    </h1>
                    <p class="text-center">
                        Sign in to access your tasks, collaborate with your team, and stay productive.
                    </p>
                    <form class="space-y-3 mt-3" action="{{ route('employee-check-validation') }}" method="post">
                        @csrf
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-900 ">Your
                                Username (E-mail)</label>
                            <input type="email" name="email" id="email"
                                class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2 **:placeholder:text-sm"
                                placeholder="name@company.com" required="">
                        </div>
                        <div>
                            <label for="password"
                                class="block mb-2 text-sm font-medium text-gray-900 ">Your Password</label>
                            <input type="password" name="password" id="password" placeholder="••••••••"
                                class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                required="">
                        </div>
                       
                        <div class="flex items-center justify-between">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="remember" aria-describedby="remember" type="checkbox"
                                        class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-blue-300 placeholder:text-sm"
                                        required="">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="remember" class="text-gray-500 ">Remember me</label>
                                </div>
                            </div>
                            <a href="#"
                                class="text-sm font-medium text-blue-600 hover:underline ">Forgot
                                password?</a>
                        </div>
                        <button type="submit"
                            class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Sign
                            in</button>
                       
                    </form>
                </div>
            </div>
        </div>
    </div>
   
</section>
  

@endsection