@extends('layouts.survey')

@section('title','Terima Kasih')

@section('header','Terima Kasih')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md">
    <p>Terima kasih atas partisipasi Anda. Jawaban Anda telah disimpan.</p>
    <a href="{{ route('survey.form') }}" class="inline-block mt-4 text-blue-600">Kembali ke formulir</a>
</div>
@endsection
