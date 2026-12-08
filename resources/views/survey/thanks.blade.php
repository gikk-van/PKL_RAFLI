@extends('layouts.survey')

@section('title', 'Terima Kasih Atas Partisipasi Anda')

@section('header', 'Survei Berhasil Dikirim')

@section('content')
<div class="bg-white p-8 rounded-xl shadow-md max-w-lg mx-auto text-center border border-gray-100">
    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-2">Terima Kasih! 🙏</h2>
    <p class="text-gray-600 text-sm leading-relaxed mb-6">
        Penilaian serta kritik dan saran yang Anda berikan sangat berarti bagi peningkatan kualitas pelayanan dan kenyamanan destinasi wisata di Kabupaten Jepara.
    </p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="{{ route('survey.form') }}" class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition text-sm">
            Isi Survei Baru
        </a>
        <a href="/" class="w-full sm:w-auto px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition text-sm">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
