@extends('layouts.client')
@section('title', 'Login')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-[2.5rem] border-2 border-gray-100 shadow-2xl">
    <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter italic mb-8">Welcome Back</h1>
    
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
            <input type="email" name="email" required class="w-full border-2 border-gray-100 bg-gray-50 p-4 rounded-2xl font-bold focus:border-blue-600 focus:outline-none transition-all" placeholder="name@example.com">
            @error('email')
                <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Password</label>
            <input type="password" name="password" required class="w-full border-2 border-gray-100 bg-gray-50 p-4 rounded-2xl font-bold focus:border-blue-600 focus:outline-none transition-all" placeholder="••••••••">
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="remember" class="ml-2 text-xs font-bold text-gray-500 uppercase">Remember Me</label>
            </div>
            <a href="#" class="text-xs font-bold text-blue-600 uppercase hover:underline">Forgot?</a>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-5 rounded-[2rem] font-black text-xl shadow-xl hover:scale-[1.02] active:scale-95 transition-all uppercase tracking-tighter italic">Login</button>
    </form>

    <div class="mt-8 pt-8 border-t-2 border-dashed border-gray-100">
        <p class="text-center text-gray-400 text-xs font-bold uppercase mb-4">Or Continue With</p>
        <div class="grid grid-cols-1 gap-4">
            <a href="{{ route('social.login', 'line') }}" class="flex items-center justify-center space-x-3 bg-[#06c755] text-white py-4 rounded-2xl font-black shadow-lg hover:opacity-90 transition-all active:scale-95 uppercase tracking-tighter">
                <span>Login with LINE</span>
            </a>
        </div>
    </div>

    <p class="mt-8 text-center text-gray-500 text-xs font-bold uppercase">
        Don't have an account? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register Now</a>
    </p>
</div>
@endsection
