@extends('layouts.survey')

@section('title','Isi Survei SKM')

@section('header','Survei Kepuasan Masyarakat')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-3xl">
    <form method="POST" action="{{ route('survey.submit') }}">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <!-- Row 1 -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama (Opsional)</label>
                <input name="nama" value="{{ old('nama') }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('nama') border-red-500 @enderror">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Umur <span class="text-red-500">*</span></label>
                <input name="umur" type="number" required value="{{ old('umur') }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('umur') border-red-500 @enderror" min="1" max="120">
                @error('umur') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Row 2 -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email (Opsional)</label>
                <input name="email" type="email" value="{{ old('email') }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror" placeholder="nama@email.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP / WhatsApp (Opsional)</label>
                <input name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('no_hp') border-red-500 @enderror">
                @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Row 3 -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                <select name="jenis_kelamin" required class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('jenis_kelamin') border-red-500 @enderror">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pendidikan <span class="text-red-500">*</span></label>
                <select name="pendidikan" id="selectPendidikan" required class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('pendidikan') border-red-500 @enderror" onchange="togglePendidikanLainnya()">
                    <option value="">-- Pilih Pendidikan --</option>
                    @foreach(['SD','SMP','SMA','SMK','D1','D2','D3','D4','S1','S2','S3','Lainnya'] as $p)
                        <option value="{{ $p }}" {{ old('pendidikan')==$p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
                @error('pendidikan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Conditional row for Pendidikan Lainnya -->
        <div id="divPendidikanLainnya" class="mb-4 {{ old('pendidikan') == 'Lainnya' ? '' : 'hidden' }}">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Masukkan Pendidikan Lainnya <span class="text-red-500">*</span></label>
            <input name="pendidikan_lainnya" id="inputPendidikanLainnya" value="{{ old('pendidikan_lainnya') }}" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('pendidikan_lainnya') border-red-500 @enderror" placeholder="Sebutkan pendidikan lainnya...">
            @error('pendidikan_lainnya') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <script>
        function togglePendidikanLainnya() {
            const select = document.getElementById('selectPendidikan');
            const div = document.getElementById('divPendidikanLainnya');
            const input = document.getElementById('inputPendidikanLainnya');
            
            if (select.value === 'Lainnya') {
                div.classList.remove('hidden');
                input.setAttribute('required', 'required');
            } else {
                div.classList.add('hidden');
                input.removeAttribute('required');
                input.value = '';
            }
        }
        </script>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Destinasi Wisata Yang Dikunjungi <span class="text-red-500">*</span></label>
            <select name="destination_id" required class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition @error('destination_id') border-red-500 @enderror">
                <option value="">-- Pilih Destinasi Wisata --</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}" {{ old('destination_id') == $dest->id ? 'selected' : '' }}>{{ $dest->nama }}</option>
                @endforeach
            </select>
            @error('destination_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        @foreach($unsurs as $unsur)
            @if($unsur->kode === 'S5' || $unsur->kode === 'U5')
                <div class="mb-4">
                    <h3 class="font-semibold text-gray-800">S5 - Saran & Masukan</h3>
                    <div class="mt-2 p-3 border rounded card-subtle">
                        <p class="text-gray-900 font-medium mb-2">Silakan tuliskan kesan, pesan, kritik, saran, maupun keluh kesah Anda terhadap pelayanan atau destinasi wisata yang telah dikunjungi.</p>
                        <textarea name="saran_masukan" rows="6" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition" placeholder="Tuliskan saran & masukan Anda di sini..."></textarea>
                    </div>
                </div>
            @else
                <div class="mb-4">
                    <h3 class="font-semibold text-gray-800">{{ $unsur->kode }} - {{ $unsur->nama }}</h3>

                    @foreach($unsur->questions as $q)
                        <div class="mt-2 p-3 border rounded card-subtle">
                            <p class="text-gray-900 font-medium">{{ $loop->iteration }}. {{ $q->isi }}</p>
                            <div class="flex gap-3 mt-2">
                                @foreach($options as $opt)
                                    <label class="inline-flex items-center"><input type="radio" name="answer[{{ $q->id }}]" value="{{ $opt->value }}" required class="mr-2">{{ $opt->label }}</label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach

        <div class="mt-4">
            <button class="px-4 py-2 btn-gradient rounded inline-flex items-center font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/></svg>
                Kirim Survei
            </button>
        </div>
    </form>
</div>
@endsection
