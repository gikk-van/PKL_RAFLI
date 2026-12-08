@extends('layouts.auth')

@section('title','Login Admin')

@section('content')
    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        @if(session('success'))
            <div class="p-3 bg-green-50 border border-green-100 text-green-700 rounded flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V3h12v18H3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12h-8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9l3 3-3 3" />
                </svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-100 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <div class="relative">
                <input name="email" type="email" value="{{ old('email') }}" required class="w-full pl-10 pr-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="admin@domain.test">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.94 6.94A2 2 0 014 6h12a2 2 0 011.06.94L10 11 2.94 6.94z" />
                        <path d="M18 8.11V14a2 2 0 01-2 2H4a2 2 0 01-2-2V8.11l8 4.5 8-4.5z" />
                    </svg>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
                <input name="password" type="password" required class="w-full pl-10 pr-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="••••••">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2a4 4 0 00-4 4v4H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2V6a4 4 0 00-4-4zM9 12V8a3 3 0 116 0v4H9z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <span>Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-gradient-link hover:underline">Lupa password?</a>
        </div>

        <div>
            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 btn-gradient text-white font-medium shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21V3H9v18h12z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 15l-3-3 3-3" />
                </svg>
                Masuk
            </button>
        </div>
    </form>
@endsection
