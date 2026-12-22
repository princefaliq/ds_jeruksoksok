
<!-- ===== MODAL BERITA ===== -->
<div id="modalBerita" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-[#000f1e]/80 backdrop-blur-sm transition-opacity duration-300 opacity-0">
    <div class="bg-[#f7f9fc] w-full max-w-[860px] max-h-[90vh] rounded-2xl overflow-hidden flex flex-col shadow-2xl transition-transform duration-300 scale-95">
        <div class="bg-[#0b2b4b] text-white p-4 px-5 flex items-center justify-between shrink-0">
            <h2 class="text-lg font-bold flex items-center gap-2"><i class="fas fa-newspaper text-[#f7c35c]"></i> Berita Terbaru — Pemkab Bondowoso</h2>
            <button onclick="closeModal('modalBerita')" class="cursor-pointer w-9 h-9 bg-white/10 rounded-full flex items-center justify-center hover:bg-[#f7c35c] hover:text-[#0b2b4b] transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="modalBodyBerita" class="p-5 overflow-y-auto flex-1">
            <div class="text-center py-10 text-[#4a5b70]">
                <i class="fas fa-circle-notch fa-spin text-3xl text-[#f7c35c] mb-3"></i> Memuat berita terbaru…
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL PERMINTAAN INFORMASI ===== -->
<div id="modalPermintaan" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-[#000f1e]/80 backdrop-blur-sm transition-opacity duration-300 opacity-0">
    <div class="bg-[#f7f9fc] w-full max-w-[720px] max-h-[90vh] rounded-2xl overflow-hidden flex flex-col shadow-2xl transition-transform duration-300 scale-95">
        <div class="bg-[#0b2b4b] text-white p-4 px-5 flex items-center justify-between shrink-0">
            <h2 class="text-lg font-bold flex items-center gap-2"><i class="fas fa-file-signature text-[#f7c35c]"></i> Formulir Permintaan Informasi</h2>
            <button onclick="closeModal('modalPermintaan')" class="w-9 h-9 bg-white/10 rounded-full flex items-center justify-center hover:bg-[#f7c35c] hover:text-[#0b2b4b] transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-5 overflow-y-auto flex-1" id="modalBodyPermintaan">
            <div class="bg-[#0b2b4b]/5 border-l-4 border-[#f7c35c] p-4 rounded-r-md text-sm text-[#3a4c63] mb-5">
                Sesuai <strong>UU KIP No. 14 Tahun 2008</strong>, setiap warga negara berhak mengajukan permintaan informasi publik. Isi data dengan benar — permohonan akan diproses maksimal <strong>10 hari kerja</strong>.
            </div>
            
            <form id="formPermintaan" enctype="multipart/form-data" novalidate>
                <!-- Baris 1: NIK & Nama -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">NIK <span class="text-[#d94f2b]">*</span></label>
                        <input type="text" name="nik" placeholder="16 digit" required maxlength="16" class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Nama Lengkap <span class="text-[#d94f2b]">*</span></label>
                        <input type="text" name="name" placeholder="Sesuai KTP" required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition">
                    </div>
                </div>

                <!-- Baris 2: Email & WA -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Email <span class="text-[#d94f2b]">*</span></label>
                        <input type="email" name="email" placeholder="nama@email.com" required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">No. WhatsApp <span class="text-[#d94f2b]">*</span></label>
                        <input type="tel" name="phone" placeholder="08xxxxxxxxxx" required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition">
                    </div>
                </div>

                <!-- Baris 3: Alamat & Pekerjaan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Alamat <span class="text-[#d94f2b]">*</span></label>
                        <input type="text" name="address" placeholder="Jalan, RT/RW, Desa, Kecamatan" required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Pekerjaan</label>
                        <input type="text" name="job" placeholder="Contoh: Mahasiswa, Swasta" class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition">
                    </div>
                </div>

                <!-- Baris 4: PPID yang Dituju & Cara Mendapatkan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="flex flex-col gap-1.5 relative" id="opd-search-container">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">PPID Pelaksana yang Dituju <span class="text-[#d94f2b]">*</span></label>
                        
                        <!-- Input Pencarian -->
                        <input type="text" id="opd_search_input" placeholder="Ketik nama instansi..." autocomplete="off" required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition">
                        
                        <!-- Hidden input untuk menyimpan kode OPD yang dipilih -->
                        <input type="hidden" name="target_opd_code" id="target_opd_code" required>

                        <!-- Dropdown List (Muncul saat mengetik) -->
                        <div id="opd_dropdown" class="hidden absolute z-50 w-full mt-1 bg-white shadow-xl border border-gray-200 rounded-lg max-h-60 overflow-y-auto top-full">
                            <!-- Hasil pencarian akan dimasukkan ke sini via JS -->
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Cara Mendapatkan Informasi <span class="text-[#d94f2b]">*</span></label>
                        <select name="receive_method" required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition bg-white">
                            <option value="">— Pilih Cara —</option>
                            <option value="email">Dikirimkan melalui Email</option>
                            <option value="whatsapp">Melalui Nomor WhatsApp Pengguna</option>
                            <option value="pickup">Mengambil Salinan pada OPD Terkait</option>
                        </select>
                    </div>
                </div>

                <!-- Baris 5: Informasi yang Dibutuhkan -->
                <div class="flex flex-col gap-1.5 mb-4">
                    <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Informasi yang Dibutuhkan <span class="text-[#d94f2b]">*</span></label>
                    <textarea name="information_needed" placeholder="Jelaskan secara spesifik: nama dokumen, tahun, instansi, dll." required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition min-h-[80px]"></textarea>
                </div>

                <!-- Baris 6: Alasan & Tujuan -->
                <div class="flex flex-col gap-1.5 mb-4">
                    <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Alasan & Tujuan Penggunaan Informasi <span class="text-[#d94f2b]">*</span></label>
                    <textarea name="purpose" placeholder="Contoh: penelitian akademik, tugas sekolah, advokasi kebijakan, dsb." required class="w-full text-sm p-3 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition min-h-[80px]"></textarea>
                </div>

                <!-- Baris 7: Upload KTP -->
                <div class="flex flex-col gap-1.5 mb-5">
                    <label class="text-xs font-bold text-[#1e2b3c] uppercase tracking-wider">Unggah Foto KTP <span class="text-[#d94f2b]">*</span></label>
                    <input type="file" name="ktp_file" accept="image/jpeg,image/png,image/jpg" required class="w-full text-sm p-2 border-2 border-[#d4dde8] rounded-lg focus:outline-none focus:border-[#f7c35c] transition bg-white file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#0b2b4b]/10 file:text-[#0b2b4b] hover:file:bg-[#0b2b4b]/20">
                    <p class="text-[10px] text-gray-500 mt-1">Format: JPG, PNG. Maksimal 2MB.</p>
                </div>

                <label class="flex items-start gap-3 text-sm text-[#3a4c63] cursor-pointer mb-5">
                    <input type="checkbox" required class="mt-1 w-4 h-4 accent-[#0b2b4b] cursor-pointer">
                    <span>Saya menyatakan data yang diisi benar dan informasi digunakan sesuai peraturan perundang-undangan.</span>
                </label>
                
                <div class="flex flex-col-reverse md:flex-row justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('modalPermintaan')" class="cursor-pointer px-6 py-3 bg-[#e4eaf2] text-[#1e2b3c] font-bold rounded-lg hover:bg-[#d4dde8] transition w-full md:w-auto">Batal</button>
                    <button type="submit" id="btnSubmitPermintaan" class="cursor-pointer px-6 py-3 bg-[#0b2b4b] text-white font-bold rounded-lg hover:bg-[#f7c35c] hover:text-[#0b2b4b] transition flex items-center justify-center gap-2 w-full md:w-auto shadow-md">
                        <i class="fas fa-paper-plane"></i> Kirim Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        
        // ==========================================
        // LOGIKA AUTOCOMPLETE OPD
        // ==========================================
        const opdSearchInput = document.getElementById('opd_search_input');
        const opdDropdown = document.getElementById('opd_dropdown');
        const targetOpdCode = document.getElementById('target_opd_code');
        const opdContainer = document.getElementById('opd-search-container');
        let searchOpdTimeout = null;

        if (opdSearchInput) {
            opdSearchInput.addEventListener('input', (e) => {
                const query = e.target.value.trim();
                targetOpdCode.value = '';
                clearTimeout(searchOpdTimeout);
                
                if (query.length < 2) {
                    opdDropdown.classList.add('hidden');
                    return;
                }

                searchOpdTimeout = setTimeout(async () => {
                    try {
                        opdDropdown.innerHTML = '<div class="p-3 text-sm text-center text-gray-500">Mencari...</div>';
                        opdDropdown.classList.remove('hidden');

                        const res = await fetch(`/api/opds?q=${encodeURIComponent(query)}`);
                        const data = await res.json();

                        if (data.length === 0) {
                            opdDropdown.innerHTML = '<div class="p-3 text-sm text-center text-gray-500">Instansi tidak ditemukan.</div>';
                            return;
                        }

                        opdDropdown.innerHTML = '';
                        data.forEach(opd => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-[#f7c35c]/20 hover:text-[#0b2b4b] transition border-b border-gray-100 last:border-0';
                            btn.innerHTML = `
                                <div class="font-bold">${opd.skpd}</div>
                                <div class="text-xs text-gray-500">${opd.code}</div>
                            `;
                            btn.addEventListener('click', () => {
                                opdSearchInput.value = opd.skpd;
                                targetOpdCode.value = opd.code;
                                opdDropdown.classList.add('hidden');
                            });
                            opdDropdown.appendChild(btn);
                        });
                    } catch (error) {
                        opdDropdown.innerHTML = '<div class="p-3 text-sm text-center text-red-500">Gagal memuat data.</div>';
                    }
                }, 300);
            });

            document.addEventListener('click', (e) => {
                if (opdContainer && !opdContainer.contains(e.target)) {
                    opdDropdown.classList.add('hidden');
                }
            });

            opdSearchInput.addEventListener('focus', () => {
                if (opdSearchInput.value.length >= 2) {
                    opdDropdown.classList.remove('hidden');
                }
            });
        }

        // ==========================================
        // LOGIKA SUBMIT FORM PERMINTAAN
        // ==========================================
        const formPermintaan = document.getElementById('formPermintaan');
        
        if (formPermintaan) {
            formPermintaan.addEventListener('submit', async (e) => {
                e.preventDefault();
                // KONFIRMASI DULU
                const confirmation = await Swal.fire({
                    title: 'Kirim Permintaan?',
                    text: 'Pastikan data yang Anda isi sudah benar.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Kirim',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#0b2b4b',
                    cancelButtonColor: '#6b7280'
                });

                // Jika batal
                if (!confirmation.isConfirmed) {
                    return;
                }
                const btn = document.getElementById('btnSubmitPermintaan');

                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Mengirim...';

                Swal.fire({
                    title: 'Mengirim Permintaan',
                    html: 'Mohon tunggu, sistem sedang memproses data Anda...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const formData = new FormData(formPermintaan);

                try {

                    const csrfToken = document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute('content');

                    const response = await fetch('/permintaan-informasi', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const result = await response.json();

                    Swal.close();

                    if (!response.ok) {

                        if (response.status === 422) {

                            const errors = Object.values(result.errors)
                                .flat()
                                .map(error => `• ${error}`)
                                .join('<br>');

                            Swal.fire({
                                icon: 'warning',
                                title: 'Data Belum Lengkap',
                                html: errors,
                                confirmButtonColor: '#0b2b4b'
                            });

                            return;
                        }

                        throw new Error(
                            result.message ||
                            'Terjadi kesalahan saat mengirim data.'
                        );
                    }

                    await Swal.fire({
                        icon: 'success',
                        title: 'Permintaan Berhasil Dikirim',
                        html: `
                            <p class="mb-4">
                                Permintaan informasi telah berhasil dikirim dan akan diproses maksimal 10 hari kerja.
                            </p>

                            <div style="
                                background:#0b2b4b;
                                color:#f7c35c;
                                padding:12px;
                                border-radius:10px;
                                font-size:20px;
                                font-weight:bold;
                                letter-spacing:3px;
                                margin-top:10px;
                            ">
                                ${result.ticket_number}
                            </div>

                            <p style="
                                margin-top:15px;
                                font-size:13px;
                                color:#666;
                            ">
                                Simpan nomor tiket ini untuk pelacakan status permohonan.
                            </p>
                        `,
                        confirmButtonText: 'Selesai',
                        confirmButtonColor: '#0b2b4b'
                    });

                    formPermintaan.reset();

                    if (opdSearchInput) {
                        opdSearchInput.value = '';
                    }

                    if (targetOpdCode) {
                        targetOpdCode.value = '';
                    }

                    closeModal('modalPermintaan');

                } catch (error) {

                    Swal.close();

                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        html: error.message,
                        confirmButtonColor: '#0b2b4b'
                    });

                } finally {

                    btn.disabled = false;

                    btn.innerHTML =
                        '<i class="fas fa-paper-plane"></i> Kirim Permintaan';
                }
            });
        }
    });
</script>
@endpush