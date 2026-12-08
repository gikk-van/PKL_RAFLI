<!-- Modal Backdrop -->
<div id="unsurModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <!-- Modal Card -->
    <div class="bg-white rounded-xl shadow-2xl w-11/12 max-w-md overflow-hidden transform scale-95 transition-transform duration-300">
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-purple-600 to-pink-500 text-white flex justify-between items-center">
            <h3 id="unsurModalTitle" class="font-bold text-lg">Tambah Unsur Baru</h3>
            <button type="button" onclick="closeUnsurModal()" class="text-white/80 hover:text-white transition focus:outline-none" aria-label="Tutup Modal">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form Body -->
        <form id="unsurModalForm" onsubmit="submitUnsurModal(event)" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="unsur_id_field" name="id">

            <!-- Kode Unsur -->
            <div>
                <label for="modal_kode" class="block text-sm font-semibold text-gray-700 mb-1">Kode Unsur <span class="text-red-500">*</span></label>
                <input type="text" id="modal_kode" name="kode" required placeholder="Contoh: U1" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition">
                <div id="error_modal_kode" class="text-red-600 text-xs mt-1 hidden"></div>
            </div>

            <!-- Nama Unsur -->
            <div>
                <label for="modal_nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Unsur <span class="text-red-500">*</span></label>
                <input type="text" id="modal_nama" name="nama" required placeholder="Contoh: Persyaratan Pelayanan" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition">
                <div id="error_modal_nama" class="text-red-600 text-xs mt-1 hidden"></div>
            </div>

            <!-- Bobot -->
            <div>
                <label for="modal_bobot" class="block text-sm font-semibold text-gray-700 mb-1">Bobot <span class="text-red-500">*</span></label>
                <input type="number" id="modal_bobot" name="bobot" step="0.01" required value="1.00" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition">
                <div id="error_modal_bobot" class="text-red-600 text-xs mt-1 hidden"></div>
            </div>

            <!-- Keterangan -->
            <div>
                <label for="modal_keterangan" class="block text-sm font-semibold text-gray-700 mb-1">Keterangan</label>
                <textarea id="modal_keterangan" name="keterangan" rows="3" placeholder="Deskripsi atau catatan untuk unsur ini" class="w-full border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"></textarea>
                <div id="error_modal_keterangan" class="text-red-600 text-xs mt-1 hidden"></div>
            </div>

            <!-- Actions -->
            <div class="pt-4 border-t flex justify-end gap-2">
                <button type="button" onclick="closeUnsurModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-semibold transition">Batal</button>
                <button type="submit" id="btnSaveUnsur" class="px-6 py-2 btn-gradient rounded-lg font-semibold inline-flex items-center justify-center">
                    <span id="btnSaveText">Simpan</span>
                    <svg id="btnSaveSpinner" class="animate-spin h-5 w-5 text-white ml-2 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let currentModalMode = 'create'; // 'create' or 'edit'

function openUnsurModal(mode) {
    currentModalMode = mode;
    const modal = document.getElementById('unsurModal');
    const title = document.getElementById('unsurModalTitle');
    const form = document.getElementById('unsurModalForm');
    
    // Clear errors
    clearModalErrors();

    if (mode === 'create') {
        title.textContent = 'Tambah Unsur Baru';
        form.reset();
        document.getElementById('unsur_id_field').value = '';
        document.getElementById('modal_bobot').value = '1.00';
    } else {
        title.textContent = 'Edit Unsur SKM';
        const select = document.getElementById('unsur_id');
        if (!select.value) {
            alert('Pilih unsur yang ingin diedit terlebih dahulu.');
            return;
        }
        
        const option = select.options[select.selectedIndex];
        document.getElementById('unsur_id_field').value = select.value;
        document.getElementById('modal_kode').value = option.dataset.kode || '';
        document.getElementById('modal_nama').value = option.dataset.nama || '';
        document.getElementById('modal_bobot').value = option.dataset.bobot || '1.00';
        document.getElementById('modal_keterangan').value = option.dataset.keterangan || '';
    }

    // Show modal with transition
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.querySelector('.transform').classList.remove('scale-95');
    }, 10);
}

function closeUnsurModal() {
    const modal = document.getElementById('unsurModal');
    modal.classList.add('opacity-0');
    modal.querySelector('.transform').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function clearModalErrors() {
    const errorIds = ['error_modal_kode', 'error_modal_nama', 'error_modal_bobot', 'error_modal_keterangan'];
    errorIds.forEach(id => {
        const el = document.getElementById(id);
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function submitUnsurModal(e) {
    e.preventDefault();
    
    // Clear old errors
    clearModalErrors();

    const form = document.getElementById('unsurModalForm');
    const formData = new FormData(form);
    
    // Spinner & disable button
    const btnSaveText = document.getElementById('btnSaveText');
    const btnSaveSpinner = document.getElementById('btnSaveSpinner');
    const btnSave = document.getElementById('btnSaveUnsur');
    
    btnSaveText.textContent = 'Menyimpan...';
    btnSaveSpinner.classList.remove('hidden');
    btnSave.disabled = true;

    // Determine URL and Method
    let url = "{{ route('admin.unsur.store') }}";
    let method = 'POST';

    if (currentModalMode === 'edit') {
        const unsurId = document.getElementById('unsur_id_field').value;
        url = `/admin/unsur/${unsurId}`;
        formData.append('_method', 'PUT'); // Laravel method spoofing
    }

    fetch(url, {
        method: 'POST', // Spoofed to PUT if edit
        body: formData,
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok && response.status !== 422) {
            throw new Error('Sistem mengalami kendala saat memproses permintaan.');
        }
        return response.json();
    })
    .then(result => {
        if (result.errors) {
            // Validation errors
            Object.keys(result.errors).forEach(field => {
                const errorEl = document.getElementById(`error_modal_${field}`);
                if (errorEl) {
                    errorEl.textContent = result.errors[field][0];
                    errorEl.classList.remove('hidden');
                }
            });
        } else if (result.success) {
            // Unsur successfully created / updated
            const newUnsur = result.data;
            const select = document.getElementById('unsur_id');

            if (currentModalMode === 'create') {
                // Add new option and select it
                const option = document.createElement('option');
                option.value = newUnsur.id;
                option.text = `${newUnsur.kode} - ${newUnsur.nama}`;
                option.dataset.kode = newUnsur.kode;
                option.dataset.nama = newUnsur.nama;
                option.dataset.bobot = newUnsur.bobot;
                option.dataset.keterangan = newUnsur.keterangan || '';
                
                select.appendChild(option);
                select.value = newUnsur.id;
            } else {
                // Update selected option
                const option = select.options[select.selectedIndex];
                option.text = `${newUnsur.kode} - ${newUnsur.nama}`;
                option.dataset.kode = newUnsur.kode;
                option.dataset.nama = newUnsur.nama;
                option.dataset.bobot = newUnsur.bobot;
                option.dataset.keterangan = newUnsur.keterangan || '';
            }

            // Trigger change handler to update edit button state
            handleUnsurSelectChange();

            // Show Toast Success
            if (typeof showToast === 'function') {
                showToast(result.message || 'Unsur berhasil disimpan.');
            } else {
                alert(result.message || 'Unsur berhasil disimpan.');
            }

            // Close Modal
            closeUnsurModal();
        }
    })
    .catch(error => {
        alert(error.message || 'Terjadi kesalahan sistem.');
    })
    .finally(() => {
        btnSaveText.textContent = 'Simpan';
        btnSaveSpinner.classList.add('hidden');
        btnSave.disabled = false;
    });
}
</script>
