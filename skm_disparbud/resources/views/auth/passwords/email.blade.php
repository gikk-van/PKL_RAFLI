@extends('layouts.auth')

@section('title','Reset Password')

@section('content')
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        @if(session('success'))
            <div class="p-3 bg-green-50 border border-green-100 text-green-700 rounded">
                {{ session('success') }}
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
            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 btn-gradient text-white font-medium shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 2l-7 20-4-7-7-4 16-9z" />
                </svg>
                Kirim Link Reset
            </button>
        </div>
    </form>
@endsection
