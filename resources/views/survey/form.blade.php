@extends('layouts.survey')

@section('title', 'Isi Survei SKM Destinasi Wisata Jepara')

@section('header', 'Formulir Survei Kepuasan Masyarakat')

@section('content')
<div class="bg-white p-6 sm:p-8 rounded-xl shadow-sm max-w-3xl mx-auto border border-slate-200">
    <div class="mb-6 border-b border-slate-100 pb-4">
        <h2 class="text-xl font-bold text-slate-900">Kuesioner Kepuasan Pengunjung</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Bantu kami mengevaluasi dan meningkatkan mutu pelayanan destinasi wisata di Kabupaten Jepara dengan mengisi formulir di bawah ini.
        </p>
    </div>

    {{-- Error Summary Alert --}}
    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg text-red-700">
            <div class="flex items-center gap-2 font-bold mb-1 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span>Mohon lengkapi bagian berikut:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 ml-2 mt-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('survey.submit') }}" class="space-y-6">
        @csrf

        {{-- Profil Pengunjung --}}
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2 flex items-center gap-2">
                <span class="w-6 h-6 rounded-md bg-blue-700 text-white text-xs flex items-center justify-center font-bold">1</span>
                Data Diri Responden
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Nama Lengkap (Boleh Anonim)</label>
                    <input name="nama" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso (Opsional)"
                        class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('nama') border-red-500 @enderror">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Umur -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Umur <span class="text-red-500">*</span></label>
                    <input name="umur" type="number" required value="{{ old('umur') }}" min="1" max="120" placeholder="Contoh: 25"
                        class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('umur') border-red-500 @enderror">
                    @error('umur') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('jenis_kelamin') border-red-500 @enderror">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Pendidikan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                    <select name="pendidikan" id="selectPendidikan" required class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('pendidikan') border-red-500 @enderror" onchange="togglePendidikanLainnya()">
                        <option value="">-- Pilih Pendidikan Terakhir --</option>
                        @foreach(['SD / Sederajat','SMP / Sederajat','SMA / SMK / Sederajat','D1 / D2 / D3','D4 / S1','S2','S3','Lainnya'] as $p)
                            <option value="{{ $p }}" {{ old('pendidikan')==$p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                    @error('pendidikan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Conditional: Pendidikan Lainnya -->
            <div id="divPendidikanLainnya" class="mb-4 {{ old('pendidikan') == 'Lainnya' ? '' : 'hidden' }}">
                <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Sebutkan Pendidikan Lainnya <span class="text-red-500">*</span></label>
                <input name="pendidikan_lainnya" id="inputPendidikanLainnya" value="{{ old('pendidikan_lainnya') }}" class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('pendidikan_lainnya') border-red-500 @enderror" placeholder="Tuliskan pendidikan terakhir Anda...">
                @error('pendidikan_lainnya') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Pekerjaan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Pekerjaan (Opsional)</label>
                    <input name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Contoh: Pegawai Swasta, Wiraswasta, Mahasiswa"
                        class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('pekerjaan') border-red-500 @enderror">
                    @error('pekerjaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- No HP / WhatsApp -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Nomor HP / WhatsApp (Opsional)</label>
                    <input name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890"
                        class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('no_hp') border-red-500 @enderror">
                    @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Email (Opsional)</label>
                <input name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com"
                    class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Destinasi Wisata -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Destinasi Wisata Yang Dikunjungi <span class="text-red-500">*</span></label>
                <select name="destination_id" required class="w-full border p-2.5 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('destination_id') border-red-500 @enderror">
                    <option value="">-- Pilih Destinasi Wisata --</option>
                    @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}" {{ old('destination_id') == $dest->id ? 'selected' : '' }}>{{ $dest->nama }}</option>
                    @endforeach
                </select>
                @error('destination_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Penilaian Kuesioner SKM --}}
        <div class="space-y-5 pt-4 border-t border-slate-200">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2 flex items-center gap-2">
                <span class="w-6 h-6 rounded-md bg-blue-700 text-white text-xs flex items-center justify-center font-bold">2</span>
                Penilaian Pelayanan Wisata
            </h3>

            @php $questionCounter = 1; @endphp

            @forelse($unsurs as $unsur)
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <h4 class="font-bold text-slate-900 text-sm mb-3 flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-xs font-bold">{{ $unsur->kode }}</span>
                        {{ $unsur->nama }}
                    </h4>

                    <div class="space-y-3">
                        @forelse($unsur->questions as $q)
                            @php
                                $hasError = $errors->has('answer.' . $q->id);
                            @endphp
                            <div class="bg-white p-4 rounded-lg border {{ $hasError ? 'border-red-400 bg-red-50/20' : 'border-slate-200' }} shadow-sm">
                                <p class="text-slate-900 font-semibold text-sm mb-3">
                                    {{ $questionCounter++ }}. {{ $q->isi }}
                                    <span class="text-red-500">*</span>
                                </p>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    @foreach($options as $opt)
                                        <label class="flex items-center gap-2 p-2.5 rounded-lg border cursor-pointer hover:bg-slate-50 transition text-xs font-medium {{ old('answer.'.$q->id) == $opt->value ? 'bg-blue-50 border-blue-600 text-blue-900 font-bold' : 'bg-white border-slate-200 text-slate-700' }}">
                                            <input type="radio" name="answer[{{ $q->id }}]" value="{{ $opt->value }}" required
                                                {{ old('answer.'.$q->id) == $opt->value ? 'checked' : '' }}
                                                class="text-blue-600 focus:ring-blue-500">
                                            <span>{{ $opt->label }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                @if($hasError)
                                    <p class="text-red-600 text-xs mt-2 font-semibold">⚠️ Mohon pilih salah satu jawaban untuk pertanyaan ini.</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">Belum ada pertanyaan pada unsur ini.</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="p-6 bg-slate-50 border border-slate-200 rounded-lg text-center text-sm text-slate-500">
                    Belum ada unsur atau pertanyaan survei yang aktif saat ini.
                </div>
            @endforelse
        </div>

        {{-- Kritik & Saran --}}
        <div class="space-y-3 pt-4 border-t border-slate-200">
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2 flex items-center gap-2">
                <span class="w-6 h-6 rounded-md bg-blue-700 text-white text-xs flex items-center justify-center font-bold">3</span>
                Kritik, Saran &amp; Masukan (Opsional)
            </h3>
            <p class="text-xs text-slate-500">
                Tuliskan saran perbaikan, kesan, pesan, atau masukan untuk pengelola destinasi wisata Jepara agar pelayanan kami ke depan semakin baik.
            </p>
            <textarea name="saran_masukan" rows="4" maxlength="3000"
                class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-sm @error('saran_masukan') border-red-500 @enderror"
                placeholder="Tuliskan kritik dan saran Anda di sini...">{{ old('saran_masukan') }}</textarea>
            @error('saran_masukan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Submit Button --}}
        <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-500">
                Pastikan seluruh pertanyaan bertanda <span class="text-red-500 font-bold">*</span> telah terjawab sebelum mengirim.
            </p>
            <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg inline-flex items-center justify-center gap-2 font-semibold shadow-sm transition text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 12h12"/>
                </svg>
                Kirim Survei Sekarang
            </button>
        </div>
    </form>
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
@endsection
