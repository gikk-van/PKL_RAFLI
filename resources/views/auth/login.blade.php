@extends('layouts.auth')

@section('title','Login Petugas & Admin')

@section('content')
    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        @if(session('success'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg flex items-center gap-3 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <div class="relative">
                <input name="email" type="email" value="{{ old('email') }}" required class="w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-slate-900" placeholder="admin@wisatajepara.test">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.94 6.94A2 2 0 014 6h12a2 2 0 011.06.94L10 11 2.94 6.94z" />
                        <path d="M18 8.11V14a2 2 0 01-2 2H4a2 2 0 01-2-2V8.11l8 4.5 8-4.5z" />
                    </svg>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <div class="relative">
                <input name="password" type="password" required class="w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-slate-900" placeholder="••••••••">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2a4 4 0 00-4 4v4H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2V6a4 4 0 00-4-4zM9 12V8a3 3 0 116 0v4H9z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="flex items-center text-sm">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-slate-600">Ingat sesi saya</span>
            </label>
        </div>

        <div>
            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm py-2.5 rounded-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Masuk ke Sistem
            </button>
        </div>

        {{-- Akun Demo 2 Role --}}
        <div class="mt-6 pt-4 border-t border-slate-200 text-xs text-slate-600">
            <p class="font-semibold text-slate-700 mb-2">Akun Login Tersedia (2 Role):</p>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-2.5 bg-slate-100 rounded-lg border border-slate-200">
                    <div>
                        <span class="font-semibold text-slate-900">Admin:</span>
                        <code class="text-blue-700 font-medium ml-1">admin@wisatajepara.test</code>
                    </div>
                    <span class="text-[10px] bg-slate-800 text-white px-2 py-0.5 rounded font-semibold tracking-wide">Akses Penuh</span>
                </div>
                <div class="flex items-center justify-between p-2.5 bg-blue-50 rounded-lg border border-blue-100">
                    <div>
                        <span class="font-semibold text-blue-900">Petugas:</span>
                        <code class="text-blue-700 font-medium ml-1">petugas@wisatajepara.test</code>
                    </div>
                    <span class="text-[10px] bg-blue-600 text-white px-2 py-0.5 rounded font-semibold tracking-wide">Operasional</span>
                </div>
                <p class="text-[11px] text-slate-500 italic mt-1">* Password default: <strong class="text-slate-700">password</strong></p>
            </div>
        </div>
    </form>
@endsection
