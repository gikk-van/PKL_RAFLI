<!-- Modal Tambah Unsur -->
<div id="addUnsurModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden" role="dialog" aria-modal="true">
    <div class="bg-white rounded-xl shadow-xl w-11/12 max-w-md p-6 transform transition-all border border-slate-200">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-800">Tambah Unsur SKM Baru</h3>
            <button type="button" onclick="closeAddUnsurModal()" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <form id="addUnsurForm" onsubmit="submitAddUnsurForm(event)">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Unsur</label>
                    <input type="text" name="kode" id="add_unsur_kode" required class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900" placeholder="Contoh: U1, U2">
                    <div id="add_error_kode" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Unsur</label>
                    <input type="text" name="nama" id="add_unsur_nama" required class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900" placeholder="Nama unsur pelayanan">
                    <div id="add_error_nama" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Bobot Unsur</label>
                    <input type="number" name="bobot" id="add_unsur_bobot" step="0.01" value="1.00" required class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900">
                    <div id="add_error_bobot" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" id="add_unsur_keterangan" rows="2" class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900" placeholder="Penjelasan singkat..."></textarea>
                    <div id="add_error_keterangan" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
            </div>
            
            <div class="flex justify-end gap-2 mt-6 pt-3 border-t border-slate-200">
                <button type="button" onclick="closeAddUnsurModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm transition text-sm">Simpan Unsur</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Unsur -->
<div id="editUnsurModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden" role="dialog" aria-modal="true">
    <div class="bg-white rounded-xl shadow-xl w-11/12 max-w-md p-6 transform transition-all border border-slate-200">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-800">Edit Unsur SKM</h3>
            <button type="button" onclick="closeEditUnsurModal()" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <form id="editUnsurForm" onsubmit="submitEditUnsurForm(event)">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="edit_unsur_id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Unsur</label>
                    <input type="text" name="kode" id="edit_unsur_kode" required class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900">
                    <div id="edit_error_kode" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Unsur</label>
                    <input type="text" name="nama" id="edit_unsur_nama" required class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900">
                    <div id="edit_error_nama" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Bobot Unsur</label>
                    <input type="number" name="bobot" id="edit_unsur_bobot" step="0.01" required class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900">
                    <div id="edit_error_bobot" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" id="edit_unsur_keterangan" rows="2" class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900"></textarea>
                    <div id="edit_error_keterangan" class="text-red-600 text-xs mt-1 hidden"></div>
                </div>
            </div>
            
            <div class="flex justify-end gap-2 mt-6 pt-3 border-t border-slate-200">
                <button type="button" onclick="closeEditUnsurModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm transition text-sm">Perbarui Unsur</button>
            </div>
        </form>
    </div>
</div>

<script>
    const unsurSelect = document.getElementById('unsurSelect');
    const editUnsurBtn = document.getElementById('editUnsurBtn');
    
    // Enable/disable edit button based on select value
    function toggleEditUnsurBtn() {
        if (!unsurSelect || !editUnsurBtn) return;
        if (unsurSelect.value) {
            editUnsurBtn.removeAttribute('disabled');
            editUnsurBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            editUnsurBtn.setAttribute('disabled', 'true');
            editUnsurBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }
    
    if (unsurSelect) {
        unsurSelect.addEventListener('change', toggleEditUnsurBtn);
        toggleEditUnsurBtn();
    }

    // Modal open/close actions
    function openAddUnsurModal() {
        document.getElementById('addUnsurForm').reset();
        clearValidationErrors('add');
        document.getElementById('addUnsurModal').classList.remove('hidden');
    }
    
    function closeAddUnsurModal() {
        document.getElementById('addUnsurModal').classList.add('hidden');
    }
    
    function openEditUnsurModal() {
        if (!unsurSelect) return;
        const id = unsurSelect.value;
        if (!id) {
            if (window.showToast) {
                showToast('Silakan pilih unsur yang ingin diedit terlebih dahulu.', 'error');
            } else {
                alert('Silakan pilih unsur yang ingin diedit.');
            }
            return;
        }
        
        clearValidationErrors('edit');
        
        // Fetch current values
        fetch(`{{ url('admin/unsur') }}/${id}`)
            .then(res => {
                if (!res.ok) throw new Error('Gagal mengambil data unsur');
                return res.json();
            })
            .then(data => {
                document.getElementById('edit_unsur_id').value = data.id;
                document.getElementById('edit_unsur_kode').value = data.kode;
                document.getElementById('edit_unsur_nama').value = data.nama;
                document.getElementById('edit_unsur_bobot').value = data.bobot;
                document.getElementById('edit_unsur_keterangan').value = data.keterangan || '';
                
                document.getElementById('editUnsurModal').classList.remove('hidden');
            })
            .catch(err => {
                if (window.showToast) showToast(err.message, 'error');
                else alert(err.message);
            });
    }
    
    function closeEditUnsurModal() {
        document.getElementById('editUnsurModal').classList.add('hidden');
    }
    
    // Clear dynamic validation error elements
    function clearValidationErrors(prefix) {
        ['kode', 'nama', 'bobot', 'keterangan'].forEach(field => {
            const errEl = document.getElementById(`${prefix}_error_${field}`);
            if (errEl) {
                errEl.textContent = '';
                errEl.classList.add('hidden');
            }
            const inputEl = document.getElementById(`${prefix}_unsur_${field}`);
            if (inputEl) {
                inputEl.classList.remove('border-red-500', 'focus:ring-red-400');
            }
        });
    }
    
    // Show validation errors returned from server
    function showValidationErrors(prefix, errors) {
        clearValidationErrors(prefix);
        for (const field in errors) {
            const errEl = document.getElementById(`${prefix}_error_${field}`);
            if (errEl) {
                errEl.textContent = errors[field][0];
                errEl.classList.remove('hidden');
            }
            const inputEl = document.getElementById(`${prefix}_unsur_${field}`);
            if (inputEl) {
                inputEl.classList.add('border-red-500', 'focus:ring-red-400');
            }
        }
    }

    // Submit Add form
    function submitAddUnsurForm(e) {
        e.preventDefault();
        const form = document.getElementById('addUnsurForm');
        const formData = new FormData(form);
        
        fetch('{{ route("admin.unsur.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.errors) {
                showValidationErrors('add', data.errors);
            } else if (data.success) {
                const unsur = data.unsur;
                const newOpt = document.createElement('option');
                newOpt.value = unsur.id;
                newOpt.textContent = `${unsur.kode} - ${unsur.nama}`;
                newOpt.setAttribute('selected', 'selected');
                
                unsurSelect.appendChild(newOpt);
                toggleEditUnsurBtn();
                
                closeAddUnsurModal();
                if (window.showToast) showToast(data.message || 'Unsur berhasil ditambahkan!');
            }
        })
        .catch(err => {
            if (window.showToast) showToast('Terjadi kesalahan jaringan.', 'error');
            else alert('Terjadi kesalahan.');
        });
    }

    // Submit Edit form
    function submitEditUnsurForm(e) {
        e.preventDefault();
        const form = document.getElementById('editUnsurForm');
        const formData = new FormData(form);
        const id = document.getElementById('edit_unsur_id').value;
        
        fetch(`{{ url('admin/unsur') }}/${id}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.errors) {
                showValidationErrors('edit', data.errors);
            } else if (data.success) {
                const unsur = data.unsur;
                const opt = unsurSelect.querySelector(`option[value="${unsur.id}"]`);
                if (opt) {
                    opt.textContent = `${unsur.kode} - ${unsur.nama}`;
                }
                
                closeEditUnsurModal();
                if (window.showToast) showToast(data.message || 'Unsur berhasil diperbarui!');
            }
        })
        .catch(err => {
            if (window.showToast) showToast('Terjadi kesalahan jaringan.', 'error');
            else alert('Terjadi kesalahan.');
        });
    }
</script>
