@extends('layouts.client')
@section('title', 'Register')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-[2.5rem] border-2 border-gray-100 shadow-2xl">
    <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter italic mb-8">Join TicketFlow</h1>
    
    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Full Name</label>
            <input type="text" name="name" required class="w-full border-2 border-gray-100 bg-gray-50 p-4 rounded-2xl font-bold focus:border-blue-600 focus:outline-none transition-all" placeholder="John Doe">
        </div>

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

        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="w-full border-2 border-gray-100 bg-gray-50 p-4 rounded-2xl font-bold focus:border-blue-600 focus:outline-none transition-all" placeholder="••••••••">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-5 rounded-[2rem] font-black text-xl shadow-xl hover:scale-[1.02] active:scale-95 transition-all uppercase tracking-tighter italic">Register</button>
    </form>

    <p class="mt-8 text-center text-gray-500 text-xs font-bold uppercase">
        Already have an account? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login Now</a>
    </p>
</div>
@endsection
