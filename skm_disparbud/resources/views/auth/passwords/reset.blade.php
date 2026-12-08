@extends('layouts.auth')

@section('title','Reset Password')

@section('content')
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-100 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input name="email" type="email" value="{{ old('email') }}" required class="w-full pr-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="admin@domain.test">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
            <input name="password" type="password" required class="w-full pr-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="••••••">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
            <input name="password_confirmation" type="password" required class="w-full pr-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="••••••">
        </div>

        <div>
            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 btn-gradient text-white font-medium shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V3h12v18H3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12h-8" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9l3 3-3 3" />
                </svg>
                Reset Password
            </button>
        </div>
    </form>
@endsection
