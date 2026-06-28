// ==========================================
// FUNGSI NAVIGASI
// ==========================================
function switchPage(pageId, element, event) {
    if (event) event.preventDefault(); // Mencegah reload halaman

    // 1. Sembunyikan semua halaman dengan paksa
    document.querySelectorAll('.page-content').forEach(page => {
        page.style.setProperty('display', 'none', 'important'); // Paksa hidden
        page.classList.remove('active');
    });

    // 2. Hapus class active di menu
    document.querySelectorAll('.nav-item').forEach(nav => {
        nav.classList.remove('active');
    });

    // 3. Cari target
    const target = document.getElementById('page-' + pageId);
    
    if (target) {
        // Paksa tampil
        target.style.setProperty('display', 'block', 'important'); 
        target.classList.add('active');
        window.scrollTo(0, 0);
    } else {
        console.error("ID 'page-" + pageId + "' TIDAK KETEMU! Cek HTML lu.");
    }

    // 4. Aktifkan menu yang diklik
    if (element) {
        element.classList.add('active');
    }
}

// LOGIC FUNCTION
function prosesLogin() {

    const email =
        document.getElementById('loginEmail').value;

    const password =
        document.getElementById('loginPassword').value;

    fetch('login.php', {
        method: 'POST',
        headers: {
            'Content-Type':
            'application/x-www-form-urlencoded'
        },
        body:
            `email=${email}&password=${password}`
    })

    .then(res => res.text())

    .then(response => {

    console.log(response);

    if(response.trim() === 'success') {

        location.reload();

    } else {

        alert('Login gagal');

    }

});
}

// ==========================================
// 4. DETAIL TENAGA AHLI (TERHUBUNG KE FORM READ-ONLY)
// ==========================================
function viewDetail(data) {
    console.log("Data diterima:", data);

    // Memetakan data dari tombol ke ID di HTML[cite: 3]
    const mapping = {
        'det-id': data.id,
        'det-nama': data.nama,
        'det-keahlian': data.keahlian,
        'det-status-pegawai': data.status, // Sesuai ID di file html-detail-page.txt[cite: 3]
        'det-ttl': data.ttl,
        'det-hp': data.hp,
        'det-email': data.email,
        'det-npwp': data.npwp,
        'det-nik': data.nik,
        'det-alamat': data.alamat
    };

    // Mengisi input field Data Pribadi[cite: 3]
    for (let id in mapping) {
        const inputElement = document.getElementById(id);
        if (inputElement) {
            inputElement.value = mapping[id] || '';
        } else {
            console.error("Gagal menemukan elemen dengan ID: " + id);
        }
    }

    // --- Render Bagian Pendidikan (Yang sudah berhasil) ---
    const eduContainer = document.getElementById('det-list-pendidikan');
    if (eduContainer && data.pendidikan) {
        eduContainer.innerHTML = data.pendidikan.map(edu => `
            <div class="timeline-item">
                <h4>${edu.jenjang} - ${edu.institusi}</h4>
                <p>${edu.jurusan} | Lulus: ${edu.tahun}</p>
            </div>
        `).join('');
    }

// --- Render Bagian Sertifikasi (03) ---
const certContainer = document.getElementById('det-list-sertifikasi');

if (certContainer) {
    if (data.sertifikasi && data.sertifikasi.length > 0) {
        certContainer.innerHTML = data.sertifikasi.map(cert => {
            const statusMasaBerlaku = cert.masa_berlaku ? `Berlaku s/d: ${cert.masa_berlaku}` : 'Seumur Hidup';
            
            return `
                <div class="doc-preview-container" style="display: flex; align-items: center; gap: 15px; padding: 12px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 12px;">
                    <!-- Ikon Sertifikat -->
                    <div style="width: 40px; height: 40px; background: #dcfce7; color: #16a34a; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 15l-2 5l9-9l-15-2l11 9l-2 5z"/></svg>
                    </div>

                    <!-- Informasi Sertifikat -->
                    <div style="flex: 1;">
                        <div style="font-weight: 700; color: #1e293b; font-size: 14px;">${cert.nama}</div>
                        <div style="font-size: 12px; color: #64748b;">
                            ${cert.penerbit || cert.organisasi} • <span style="font-weight: 600; color: #059669;">${cert.tahun}</span>
                        </div>
                        <div style="display: inline-block; margin-top: 4px; font-size: 11px; color: #64748b;">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="margin-right: 2px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            ${statusMasaBerlaku}
                        </div>
                    </div>

                    <!-- Tombol Aksi (Disamakan dengan Pengalaman Kerja) -->
                    <div>
                        <button type="button" class="btn-table-action" 
                                style="background: #2563eb; color: #fff; border: none; padding: 4px 12px; border-radius: 12px; font-size: 11px; cursor: pointer;" 
                                onclick="previewFile('${cert.nama}.pdf')">
                            Lihat
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    } else {
        certContainer.innerHTML = '<p style="color:#94a3b8; font-style:italic; padding: 10px;">Tidak ada data sertifikasi.</p>';
    }
}

// --- Render Bagian Pengalaman Kerja dengan Dokumen ---
const expContainer = document.getElementById('det-list-pengalaman');

if (expContainer) {
    if (data.pengalaman && data.pengalaman.length > 0) {
        expContainer.innerHTML = data.pengalaman.map(exp => `
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <strong>${exp.posisi}</strong>
                        <span class="badge-date" style="background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 12px; font-size: 11px;">
                            ${exp.durasi}
                        </span>
                    </div>
                    <div style="color: #475569; font-weight: 600; font-size: 13px; margin: 4px 0;">
                        ${exp.perusahaan}
                    </div>
                    <p style="font-size: 13px; color: #64748b; margin-top: 5px; line-height: 1.5;">
                        ${exp.deskripsi}
                    </p>
                    
                    <!-- BOX REFERENSI & DOKUMEN -->
                    <div style="margin-top: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
                        ${exp.referensi ? `
                            <div style="padding: 8px 12px; font-size: 12px; border-bottom: 1px solid #e2e8f0;">
                                <span style="color: #64748b;">Referensi:</span> <strong>${exp.referensi}</strong>
                            </div>
                        ` : ''}
                        
                        <!-- FILE DOKUMEN (Mockup) -->
                        <div style="padding: 8px 12px; display: flex; align-items: center; gap: 10px; background: #ffffff;">
                            <div style="width: 32px; height: 32px; background: #fee2e2; color: #ef4444; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 10px;">
                                PDF
                            </div>
                            <div style="flex: 1;">
                                <div style="font-size: 12px; font-weight: 600; color: #1e293b;">SKK_${exp.perusahaan.replace(/\s+/g, '_')}.pdf</div>
                                <div style="font-size: 11px; color: #94a3b8;">Surat Keterangan Kerja</div>
                            </div>
                            <button type="button" class="btn-table-action" 
                                    style="background: #2563eb; color: #fff; border: none; padding: 4px 12px; border-radius: 12px; font-size: 11px; cursor: pointer;" 
                                    onclick="previewFile('SKK_${exp.perusahaan.replace(/\s+/g, '_')}.pdf')">
                                Lihat
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    } else {
        expContainer.innerHTML = '<p style="color:#94a3b8; font-style:italic; padding: 20px;">Belum ada data pengalaman kerja.</p>';
    }
}

// Pindah ke halaman detail[cite: 3]
switchPage('detail');
}

// ==========================================
// 5. FILTER & SEARCH
// ==========================================
function toggleFilter() {
    const filterArea = document.getElementById('filterArea');
    if (filterArea) filterArea.classList.toggle('show');
}

function applyFilters() {
    const searchVal = document.getElementById('smartSearch').value.toLowerCase().trim();
    const posisiVal = document.getElementById('posisi').value.toLowerCase().trim();
    const eduVal = document.getElementById('pendidikan').value.toLowerCase().trim();
    const statusVal = document.getElementById('status').value.toLowerCase().trim();
    
    const rows = document.querySelectorAll('#tableBody tr');

    rows.forEach(row => {
        const rowText = row.textContent.toLowerCase();
        // Gantilah angka 1 dengan index kolom jabatan lu yang bener (0 = kolom pertama, 1 = kolom kedua, dst)
        const posisiCell = row.cells[1]?.textContent.toLowerCase().trim() || "";
        const eduCell = row.cells[2]?.textContent.toLowerCase().trim() || "";
        const statusCell = row.cells[3]?.textContent.toLowerCase().trim() || "";

        const matchSearch = rowText.includes(searchVal);
        const matchPosisi = posisiVal === "" || posisiCell.includes(posisiVal);
        const matchEdu = eduVal === "" || eduCell.includes(eduVal);
        const matchStatus = statusVal === "" || statusCell.includes(statusVal);

        row.style.display = (matchSearch && matchPosisi && matchEdu && matchStatus) ? "" : "none";
    });
}

// ==========================================
// 6. FORM DINAMIS & TOAST
// ==========================================
function addEntry(type) {
    // Cari container berdasarkan ID yang ada di HTML (admin-pendidikan-list, dll)
    const container = document.getElementById(`admin-${type}-list`);
    if (!container) {
        console.error("Container tidak ditemukan untuk tipe:", type);
        return;
    }

    const div = document.createElement('div');
    div.className = 'dynamic-entry-item'; // Class untuk styling kotak list baru
    
    let fields = '';
    
    // Logic pembagian input berdasarkan tipe yang dipanggil
    if (type === 'pendidikan') {
        fields = `
            <div class="grid-form">
                <div class="form-group"><label>Institusi</label><input type="text" class="in-edu-school" placeholder="Contoh: Universitas Indonesia"></div>
                <div class="form-group"><label>Gelar/Jurusan</label><input type="text" class="in-edu-degree" placeholder="S1 Teknik Sipil"></div>
                <div class="form-group"><label>Tahun Lulus</label><input type="number" class="in-edu-year" placeholder="2020"></div>
                <div class="form-group" style="display:flex; align-items:flex-end;">
                    <button type="button" class="btn-danger-text" onclick="this.closest('.dynamic-entry-item').remove()">Hapus</button>
                </div>
            </div>`;
    } else if (type === 'sertifikasi') {
        fields = `
            <div class="grid-form">
                <div class="form-group"><label>Nama Sertifikat</label><input type="text" class="in-cert-name" placeholder="Sertifikat Keahlian (SKA)"></div>
                <div class="form-group"><label>Lembaga Penerbit</label><input type="text" class="in-cert-org" placeholder="LPJK / BNSP"></div>
                <div class="form-group" style="display:flex; align-items:flex-end;">
                    <button type="button" class="btn-danger-text" onclick="this.closest('.dynamic-entry-item').remove()">Hapus</button>
                </div>
            </div>`;
    } else if (type === 'pengalaman') {
        fields = `
            <div class="grid-form">
                <div class="form-group"><label>Perusahaan/Proyek</label><input type="text" placeholder="PT. Nama Perusahaan"></div>
                <div class="form-group"><label>Posisi</label><input type="text" placeholder="Project Manager"></div>
                <div class="form-group full-width"><label>Deskripsi Singkat</label><textarea rows="2" placeholder="Menjelaskan tugas/tanggung jawab..."></textarea></div>
                <button type="button" class="btn-danger-text" onclick="this.closest('.dynamic-entry-item').remove()">Hapus Baris</button>
            </div>`;
    }

    div.innerHTML = fields;
    container.appendChild(div);
    
    // Opsional: Kasih feedback suara atau toast kecil kalau berhasil tambah
    console.log(`Baris ${type} berhasil ditambahkan`);
}

// PREVIEW DEMO
function previewFile(fileName) {
    const modal = document.getElementById('modal-preview');
    const nameLabel = document.getElementById('preview-filename');
    
    if (modal && nameLabel) {
        nameLabel.innerText = fileName;
        modal.style.display = 'flex';
    }
}

function closePreview() {
    const modal = document.getElementById('modal-preview');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Pastikan ID-nya sesuai dengan yang ada di HTML kamu (misal id="admin-pill")
const adminPill = document.getElementById('admin-pill');

window.addEventListener('scroll', function() {

    if(!adminPill) return;

    if (window.scrollY > 50) {

        adminPill.style.opacity = '0';
        adminPill.style.visibility = 'hidden';

    } else {

        adminPill.style.opacity = '1';
        adminPill.style.visibility = 'visible';

    }

});

function previewImage(input) {
    const box = document.querySelector('.photo-upload-box');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            
            // 🌟 FIX UTAMA: Sapu bersih semua isinya dulu (inisial/placeholder/frame)
            proactiveRemovePhotoContent(box); 
            
            // Bikin preview baru
            const img = document.createElement('img');
            img.className = 'photo-preview-img';
            img.src = e.target.result;
            img.style.cssText = "width:100%; height:100%; object-fit:cover; border-radius:inherit;";
            
            // Masukkan gambar ke box yang sudah kosong melompong
            box.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function addDataDiri() {
    const container = document.getElementById('datadiri-container');
    if (!container) return;

    // Bersihkan dulu isinya biar gak numpuk kalau dipanggil 2 kali
    container.innerHTML = "";

    const html = `
        <div class="profile-layout">
            <div class="photo-column">
                <div class="photo-upload-box" onclick="document.getElementById('in-foto').click()">
                    <div class="upload-placeholder">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                            <circle cx="12" cy="13" r="4"></circle>
                        </svg>
                        <p style="margin-top:8px; font-weight:600">Pilih Foto</p>
                        <span style="font-size:10px">Rasio 3:4</span>
                    </div>
                </div>

                <div class="photo-options">
                    <button type="button" class="btn-photo-text" onclick="removePhoto()">Hapus</button>
                    <span class="divider">|</span>
                    <button type="button" class="btn-photo-text" onclick="useInitial()">Gunakan Inisial</button>
                </div>
                
                <p class="photo-hint">Format: JPG, PNG (Max. 2MB)</p>
            </div>
      
            <div class="form-column">
                <div class="grid-form">
                    <input type="file" id="in-foto" name="file_foto" hidden accept="image/*" onchange="previewImage(this)">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" id="in-nama" placeholder="Nama & Gelar" required>
                    </div>
                        <label>Keahlian Tenaga Ahli</label>
                            <select name="keahlian" id="in-keahlian" required>
                                <option value="">-- Pilih Keahlian --</option>
                                <optgroup label="Arsitektur & Landscape">
                                    <option value="Ahli Arsitektur">Ahli Arsitektur</option>
                                    <option value="Ahli Arsitektur Landscape">Ahli Arsitektur Landscape</option>
                                    <option value="Ahli Desain Interior">Ahli Desain Interior</option>
                                </optgroup>
                                <optgroup label="Sipil & Struktur">
                                    <option value="Ahli Struktur">Ahli Struktur</option>
                                    <option value="Ahli Geoteknik">Ahli Geoteknik</option>
                                    <option value="Ahli Jalan & Jembatan">Ahli Jalan & Jembatan</option>
                                    <option value="Quantity Surveyor (QS)">Quantity Surveyor (QS)</option>
                                </optgroup>
                                <optgroup label="Mekanikal & Elektrikal (MEP)">
                                    <option value="Ahli Elektrikal">Ahli Elektrikal</option>
                                    <option value="Ahli Mekanikal">Ahli Mekanikal</option>
                                    <option value="Ahli Plambing & Sanitasi">Ahli Plambing & Sanitasi</option>
                                </optgroup>
                                <optgroup label="Lingkungan & Manajemen">
                                    <option value="Ahli Lingkungan / AMDAL">Ahli Lingkungan / AMDAL</option>
                                    <option value="Ahli K3 Konstruksi">Ahli K3 Konstruksi</option>
                                    <option value="Ahli Manajemen Konstruksi">Ahli Manajemen Konstruksi</option>
                                </optgroup>
                                <optgroup label="Ukur & Studio Pendukung">
                                    <option value="Ahli Geodesi / Topografi">Ahli Geodesi / Topografi</option>
                                    <option value="Drafter CAD">Drafter CAD</option>
                                    <option value="BIM Modeler">BIM Modeler</option>
                                </optgroup>
                            </select>
                        </div>
                    <div class="form-group">
                        <label>Status Pegawai</label>
                        <select name="status_pegawai" id="in-status">
                            <option value="Tetap">Pegawai Tetap</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Kontrak">Kontrak</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tempat, Tanggal Lahir</label>
                        <input type="text" name="ttl" id="in-ttl" placeholder="Jakarta, 01-01-1990" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="tel" name="no_hp" id="in-hp" placeholder="0812..." required>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid-form secondary-info">
            <div class="form-group">
                <label>Email Profesional</label>
                <input type="email" name="email" id="in-email" placeholder="nama@perusahaan.com" required>
            </div>
            <div class="form-group">
                <label>NPWP</label>
                <input type="text" name="npwp" id="in-npwp" placeholder="00.000.000.0-000.000" required>
            </div>
            <div class="form-group full-width">
                <label>NIK (Nomor Induk Kependudukan)</label>
                <input type="text" name="nik" id="in-nik" placeholder="16 Digit Nomor Induk" required>
            </div>
            <div class="form-group full-width">
                <label>Alamat Lengkap Sesuai KTP</label>
                <textarea name="alamat_lengkap" id="in-alamat" rows="3" placeholder="Sebutkan nama jalan, blok, RT/RW, dan Kecamatan..." required></textarea>
            </div>
        </div>
    `;
    
    container.innerHTML = html;
}

function addEducation() {
    const container = document.getElementById('edu-container');
    if (!container) return;

    const div = document.createElement('div');
    div.className = 'dynamic-entry-item'; 
    div.style = "border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; margin-bottom: 20px; position: relative;";

    const uniqueId = Date.now();
    div.innerHTML = `
        <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove(); updatePendidikanTerakhir();" title="Hapus" style="position: absolute; right: 15px; top: 15px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
        </button>

        <div class="entry-header" style="margin-bottom: 15px;">
            <span class="entry-badge" style="background: #e0f2fe; color: #0284c7; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">Riwayat Pendidikan</span>
        </div>
        
        <div class="grid-form">
            <div class="form-group">
                <label>Jenjang</label>
                <select name="jenjang[]" required>
                    <option value="SD">SD / Sederajat</option>
                    <option value="SMP">SMP / Sederajat</option>
                    <option value="SMA">SMA / Sederajat</option>
                    <option value="SMK">SMK / Sederajat</option>
                    <option value="D3">Diploma (D3)</option>
                    <option value="S1">Sarjana (S1)</option>
                    <option value="S2">Magister (S2)</option>
                    <option value="S3">Doktor (S3)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Nama Institusi / Sekolah</label>
                <input type="text" name="institusi[]" placeholder="Contoh: Universitas Gadjah Mada" required>
            </div>
            
            <div class="form-group">
                <label>Jurusan / Gelar</label>
                <input type="text" name="jurusan[]" placeholder="Contoh: Arsitektur / S.Ars" required>
            </div>

            <div class="form-group">
                <label>Tahun Lulus</label>
                <input type="number" name="tahun_lulus[]" placeholder="2024" required>
            </div>

            <div class="form-group full-width">
                <label>Lampiran Ijazah (PDF/JPG)</label>
                <input type="hidden" name="old_file_ijazah[]" value="">
                
                <div class="custom-file-uploader-box">
                    <input type="file" id="file-ijazah-${uniqueId}" name="file_ijazah[]" style="display: none;" onchange="updateFileName(this)" required>
                    <label for="file-ijazah-${uniqueId}" class="btn-upload-primary">Pilih File</label>
                    <span class="display-filename-info">Belum ada file dipilih</span>
                </div>
            </div>
        </div>
    `;
    
    container.appendChild(div);
    updatePendidikanTerakhir();
}

// 1. Kamus Urutan Pendidikan (Makin besar angkanya = Makin tinggi)
const jenjangWeight = {
    "SD": 1,
    "SMP": 2,
    "SMA": 3,
    "SMK": 3,
    "D3": 4,
    "S1": 5,
    "S2": 6,
    "S3": 7
};

// 2. Fungsi Utama buat Update Teks
function updatePendidikanTerakhir() {
    const entries = document.querySelectorAll('.dynamic-entry-item');
    let highestWeight = 0;
    let finalPendidikan = "";

    entries.forEach(entry => {
        const jenjangSelect = entry.querySelector('select[name="jenjang[]"]');
        const jurusanInput = entry.querySelector('input[name="jurusan[]"]');
        
        if (jenjangSelect && jurusanInput) {
            const jenjangValue = jenjangSelect.value;
            const jurusanText = jurusanInput.value.trim();

            // Cek kasta pendidikan pakai kamus di atas
            const currentWeight = jenjangWeight[jenjangValue] || 0;

            // Kalau nemu kasta yang lebih tinggi, timpa datanya
            if (currentWeight > highestWeight) {
                highestWeight = currentWeight;
                
                // Format teks (Contoh: "S1 Teknik Sipil" atau cuma "SD" kalau jurusan kosong)
                finalPendidikan = jurusanText ? `${jenjangValue} ${jurusanText}` : jenjangValue;
            }
        }
    });

    // 3. Tembakkan hasilnya ke input box Pendidikan Terakhir
    const targetInput = document.getElementById('pendidikan_terakhir_display');
    if (targetInput) {
        targetInput.value = finalPendidikan;
    }
}

// Pasang event listener ke container utama
const eduContainer = document.getElementById('edu-container');
if (eduContainer) {
    eduContainer.addEventListener('input', updatePendidikanTerakhir);
    eduContainer.addEventListener('change', updatePendidikanTerakhir);
}

document.addEventListener('DOMContentLoaded', () => {
    updatePendidikanTerakhir();
});

function addCertification() {
    const container = document.getElementById('cert-container');
    if (!container) return;

    const div = document.createElement('div');
    div.className = 'dynamic-entry-item'; 
    div.style = "border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; margin-bottom: 20px; position: relative;";
    
    const uniqueId = Date.now();
    div.innerHTML = `
        <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove()" title="Hapus" style="position: absolute; right: 15px; top: 15px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
        </button>

        <div class="entry-header" style="margin-bottom: 15px;">
            <span class="entry-badge" style="background: #e0f2fe; color: #0284c7; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">Sertifikasi / Lisensi</span>
        </div>
        
        <div class="grid-form">
            <div class="form-group">
                <label>Nama Sertifikat</label>
                <input type="text" name="nama_sertifikasi[]" placeholder="Contoh: Ahli K3 Konstruksi" required>
            </div>
            
            <div class="form-group">
                <label>Lembaga Penerbit</label>
                <input type="text" name="penerbit[]" placeholder="Contoh: BNSP / Kemnaker" required>
            </div>
            
            <div class="form-group">
                <label>TANGGAL TERBIT</label>
                <input type="date" name="tanggal_terbit[]" class="form-control input-terbit" onchange="calculateExpiry(this)">
            </div>

            <div class="form-group">
                <label>MASA BERLAKU</label>
                <div class="masa-berlaku-row" style="display: flex; gap: 10px;">
                    <select class="form-control select-durasi" onchange="calculateExpiry(this)">
                        <option value="">-- Pilih Masa Berlaku --</option>
                        <option value="lifetime">Seumur Hidup</option>
                        <option value="3m">3 Bulan</option>
                        <option value="6m">6 Bulan</option>
                        <option value="1y">1 Tahun</option>
                        <option value="2y">2 Tahun</option>
                        <option value="3y">3 Tahun</option>
                        <option value="5y">5 Tahun</option>
                        <option value="custom">Input Tanggal Manual</option>
                    </select>
                
                    <input type="date" name="masa_berlaku[]" class="form-control input-masa-berlaku">
                </div>
            </div>

            <div class="form-group full-width">
                <label>Lampiran Sertifikat (PDF/JPG)</label>
                <input type="hidden" name="old_file_sertifikat[]" value="">
                
                <div class="custom-file-uploader-box">
                    <input type="file" id="file-sertifikat-${uniqueId}" name="file_sertifikat[]" style="display: none;" onchange="updateFileName(this)" required>
                    <label for="file-sertifikat-${uniqueId}" class="btn-upload-primary">Pilih File</label>
                    <span class="display-filename-info">Belum ada file dipilih</span>
                </div>
            </div>
        </div>
    `;
    
    container.appendChild(div);
}

function addWorkExperience() {
    const container = document.getElementById('work-container');
    if (!container) return;

    const div = document.createElement('div');
    div.className = 'dynamic-entry-item'; 
    div.style = "border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px; margin-bottom: 20px; position: relative;";
    
    const uniqueId = Date.now();

    div.innerHTML = `
        <button type="button" class="btn-remove-entry" onclick="this.closest('.dynamic-entry-item').remove()" title="Hapus" style="position: absolute; right: 15px; top: 15px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"></path></svg>
        </button>

        <div class="entry-header" style="margin-bottom: 15px;">
            <span class="entry-badge" style="background: #e0f2fe; color: #0284c7; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">Pengalaman Kerja</span>
        </div>
        
        <div class="grid-form">
            <div class="form-group">
                <label>NAMA PERUSAHAAN / PROYEK</label>
                <input type="text" name="nama_perusahaan[]" class="fresh-input" placeholder="Contoh: PT. Maju Jaya" required>
            </div>
            <div class="form-group">
                <label>POSISI / JABATAN</label>
                <input type="text" name="jabatan_perusahaan[]" class="fresh-input" placeholder="Contoh: Site Engineer" required>
            </div>
            
            <div class="form-group">
                <label>PEMBERI TUGAS / PEMBERI KERJA</label>
                <input type="text" name="pemberi_tugas[]" class="fresh-input" placeholder="Contoh: Dinas PU / Kominfo / PT. ABC">
            </div>
            <div class="form-group">
                <label>LOKASI PEKERJAAN</label>
                <input type="text" name="lokasi_pekerjaan[]" class="fresh-input" placeholder="Contoh: Jakarta Selatan atau IKN">
            </div>
            
            <div class="form-group">
                <label>TANGGAL MULAI</label>
                <input type="date" name="tanggal_mulai[]" class="fresh-input" required>
            </div>
            <div class="form-group">
                <label>TANGGAL SELESAI</label>
                <input type="date" name="tanggal_selesai[]" class="fresh-input">
            </div>
            <div class="form-group full-width">
                <label>LINGKUP PEKERJAAN / DESKRIPSI</label>
                <textarea name="deskripsi_tugas[]" class="fresh-input" rows="3" placeholder="Jelaskan tugas dan tanggung jawab kamu..."></textarea>
            </div>

            <div class="reference-sub-section full-width" style="margin-top: 15px; border-top: 1px dashed #cbd5e1; padding-top: 15px;">
                <div class="entry-header sub-reference-header" style="margin-bottom: 15px;">
                    <span class="entry-badge" style="background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">Referensi & Verifikasi</span>
                </div>
                
                <div class="inner-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>NAMA PEMBERI REFERENSI</label>
                        <input type="text" name="nama_pemberi_referensi[]" class="fresh-input" placeholder="Contoh: Nama Atasan / HRD / Klien">
                    </div>
                    <div class="form-group">
                        <label>JABATAN PEMBERI</label>
                        <input type="text" name="jabatan_pemberi[]" class="fresh-input" placeholder="Contoh: Manager Proyek / Direktur">
                    </div>
                    <div class="form-group full-width" style="grid-column: 1 / -1;">
                        <label>FILE REFERENSI (PDF/JPG)</label>
                        <input type="hidden" name="old_file_referensi[]" value="">
                        
                        <div class="custom-file-uploader-box">
                            <input type="file" id="file-referensi-${uniqueId}" name="file_referensi[]" style="display: none;" onchange="updateFileName(this)">
                            <label for="file-referensi-${uniqueId}" class="btn-upload-primary">Pilih File</label>
                            <span class="display-filename-info">Belum ada file dipilih</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    container.appendChild(div);
}

// Fungsi buat hapus section kalau gak jadi
function removeSection(id) {
    const element = document.getElementById(id);
    element.remove();
}

// TOMBOL BALIK
function goBackPage(targetPage){

    document.querySelectorAll('.page-content')
    .forEach(page => {
        page.classList.remove('active');
    });

    document
    .getElementById('page-' + targetPage)
    .classList.add('active');
}

// SYNC SS
function syncSpreadsheet(event) {

    if(event){
        event.preventDefault();
    }

    const btn = document.querySelector('.btn-sync');

    btn.disabled = true;
    btn.innerHTML = 'Menyinkronkan...';

    fetch('sync_sheet.php')
        .then(response => response.text())
        .then(data => {

            showToast('Spreadsheet berhasil disinkronkan!', 'success');

            btn.disabled = false;

            btn.innerHTML = `
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:8px;">
                    <path d="M23 4v6h-6"></path>
                    <path d="M1 20v-6h6"></path>
                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                </svg>
                Sinkronkan Sekarang
            `;
        })
        .catch(error => {

            showToast('Gagal sinkronisasi!', 'error');

            btn.disabled = false;
            btn.innerHTML = 'Sinkronkan Sekarang';

            console.error(error);
        });
}

// SUBMIT SAFE, ANTI JUMP, & LONG TOAST
document.querySelectorAll("form").forEach(form => {
    const btn = form.querySelector('button[type="submit"]');

    if (btn) {
        btn.addEventListener("click", function(e) {
            // Jika form belum lengkap
            if (!form.checkValidity()) {
                // 1. Setop browser dari aksi lompat kasar / pop-up bubble bawaan chrome
                e.preventDefault(); 
                
                // 2. Munculkan toast kamu (tahan selama 5 detik)
                showToast("Harap lengkapi semua form yang wajib diisi!", "warning", 5000);
                
                // 3. Cari input pertama yang kosong, lalu scroll secara HALUS (smooth)
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    
                    // Kasih efek focus ke inputnya setelah scroll selesai
                    setTimeout(() => {
                        firstInvalid.focus();
                    }, 500);
                }
            }
        });
    }

    // Form baru benar-benar submit & reload kalau semuanya SUDAH VALID
    form.addEventListener("submit", function() {
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = "Menyimpan...";
        }
    });
});

function toggleAutoSync(el){

    const status = el.checked ? 1 : 0;

    fetch('toggle_autosync.php', {
        method: 'POST',
        headers: {
            'Content-Type':'application/x-www-form-urlencoded'
        },
        body: 'status=' + status
    })
    .then(res => res.text())
    .then(data => {

        showToast(
            'Auto Sync berhasil diperbarui',
            'success'
        );

    });

}

const inputReset = document.getElementById('input-confirm-reset');
const btnReset = document.getElementById('btn-reset-db');

if(inputReset){

    inputReset.addEventListener('keyup', function(){

        if(this.value === 'RESET'){
            btnReset.disabled = false;
        } else {
            btnReset.disabled = true;
        }

    });

}

if(btnReset){

    btnReset.addEventListener('click', function(){

        if(confirm('Yakin hapus semua database?')){

            window.location.href = 'reset_database.php';

        }

    });

}

function disconnectSpreadsheet(){

    if(confirm('Putuskan koneksi spreadsheet?')){

        window.location.href =
            'disconnect_spreadsheet.php';

    }

}

function logoutAdmin() {

    // tutup modal kalau masih kebuka
    const modal = document.getElementById("loginModal");

    if(modal){
        modal.classList.remove("show");
    }

    window.location.href = "logout.php";
}

function sendOTP(){

    fetch('send_otp.php')
    .then(res => res.text())
    .then(data => {

        showToast(
            'Kode verifikasi dikirim',
            'success'
        );

    });

}

function openLoginModal() {
    document.getElementById("loginModal").classList.add("show");
}

function closeLoginModal() {
    document.getElementById("loginModal").classList.remove("show");
}

function filterDataAhli() {

    const search =
        document.querySelector(
            '#page-data-ahli input[name="search"]'
        ).value.toLowerCase();

    const status =
        document.querySelector(
            '#page-data-ahli select[name="status"]'
        ).value.toLowerCase();

    const rows =
        document.querySelectorAll(
            '#page-data-ahli tbody tr'
        );

    rows.forEach(row => {

        const nama =
            row.children[1]?.innerText.toLowerCase() || '';

        const jabatan =
            row.children[2]?.innerText.toLowerCase() || '';

        const statusText =
            row.children[3]?.innerText.toLowerCase() || '';

        const cocokSearch =
            nama.includes(search) ||
            jabatan.includes(search);

        const cocokStatus =
            status === '' ||
            statusText.includes(status);

        if(cocokSearch && cocokStatus){

            row.style.display = '';

        } else {

            row.style.display = 'none';

        }

    });

}

/* ========================================
   DETAIL AHLI PAGE
======================================== */

document.addEventListener("DOMContentLoaded", () => {

    initDetailPage();

});

function initDetailPage(){

    // =========================
    // IMAGE FALLBACK
    // =========================

    const profilePhoto = document.querySelector(".hero-photo");

    if(profilePhoto){

        profilePhoto.onerror = function(){

            this.src =
            "https://ui-avatars.com/api/?name=User&background=e2e8f0&color=334155&size=200";

        };

    }

    // =========================
    // CARD ANIMATION
    // =========================

    const cards = document.querySelectorAll(
        ".detail-card, .timeline-card"
    );

    cards.forEach((card, index) => {

        card.style.opacity = "0";
        card.style.transform = "translateY(20px)";

        setTimeout(() => {

            card.style.transition =
            "all 0.5s ease";

            card.style.opacity = "1";
            card.style.transform = "translateY(0)";

        }, 100 * index);

    });

}

// Helper buat kasih feedback nama file
function handleFileSelect(input) {
    // Cari elemen span yang ada di dalam wrapper yang sama dengan input ini
    const label = input.parentElement.querySelector('.file-name-label');
    
    if (input.files && input.files.length > 0) {
        const fileName = input.files[0].name; // Ambil nama file
        label.textContent = "File terpilih: " + fileName; // Update teks
        label.style.color = "#16a34a"; // Ubah warna jadi hijau biar user tahu udah berhasil
        label.style.fontWeight = "600";
    } else {
        label.textContent = "Belum ada file dipilih";
        label.style.color = "#64748b";
        label.style.fontWeight = "normal";
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // 1. Cek apakah ada hash di URL
    const hash = window.location.hash;
    
    if (hash === '#page-data-ahli') {
        console.log("Hash terdeteksi: #page-data-ahli");
        
        // Pilih elemen yang mau ditampilin
        const targetSection = document.getElementById('page-data-ahli');
        
        if (targetSection) {
            // Sembunyikan semua section lain (asumsi class semua section adalah .page-content)
            document.querySelectorAll('.page-content').forEach(el => {
                el.style.display = 'none';
            });
            
            // Tampilkan section target
            targetSection.style.display = 'block';
            
            // OPSIONAL: Kalau lo punya menu navigasi, highlight menu-nya
            // const navLink = document.querySelector('a[href="#page-data-ahli"]');
            // if(navLink) navLink.classList.add('active');
        }
    }
});

window.addEventListener('load', function() {
    // 1. Cek apakah ada status di URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'hapus_sukses') {
        showToast("Data berhasil dihapus!"); 
        
        window.history.replaceState({}, document.title, window.location.pathname + "#page-data-ahli");
    }

    // 2. Logika untuk "Back Button" agar balik ke tab yang tepat
    const savedTab = localStorage.getItem('activeTab');
    if (savedTab === 'data-ahli') {
        // Panggil fungsi buat buka tab lo
        // showSection('page-data-ahli'); 
        localStorage.removeItem('activeTab'); // Hapus biar gak nyangkut
    }
});

// ==========================================
// CUSTOM DELETE MODAL
// ==========================================
function confirmCustomDelete(deleteUrl) {
    const modal = document.getElementById('customDeleteModal');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    
    if (modal && confirmBtn) {
        confirmBtn.href = deleteUrl; // Set link URL hapus_ahli.php?id=...
        modal.style.display = 'flex'; // Tampilkan modal
    }
}

function closeDeleteModal() {
    const modal = document.getElementById('customDeleteModal');
    if (modal) {
        modal.style.display = 'none'; // Sembunyikan modal
    }
}

// ==========================================
// SYSTEM SPREADSHEET SYNC & TOAST ENGINE
// ==========================================

// 1. Fungsi Utama Pembuat Toast Dinamis
function showToast(message, type = 'success') {
    // Buat container toast kalau belum ada di DOM
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    // Buat elemen boks toast baru
    const toast = document.createElement('div');
    // Tambahkan class type (sukses/warning/error) ke elemen boks
    toast.className = `modern-toast ${type}`; 
    
    // Set ikon SVG berdasarkan tipe dinamis (Feather Icon style)
    let iconHtml = '';
    switch (type) {
        case 'warning':
            iconHtml = `
                <svg class="toast-icon-warning" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            `;
            break;
        case 'error':
            iconHtml = `
                <svg class="toast-icon-error" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            `;
            break;
        case 'success':
        default:
            iconHtml = `
                <svg class="toast-icon-success" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            `;
            break;
    }

    toast.innerHTML = `${iconHtml}<span>${message}</span>`;
    container.appendChild(toast);

    // Trigger animasi masuk (slide-in)
    setTimeout(() => {
        toast.classList.add('toast-show');
    }, 50);

    // Hapus otomatis setelah 3.5 detik
    setTimeout(() => {
        toast.classList.remove('toast-show');
        setTimeout(() => {
            toast.remove();
        }, 300); // Tunggu animasi transisi keluar selesai
    }, 3500);
}

// 2. Event Listener Handler untuk Aksi Tombol Sinkronisasi
document.addEventListener('DOMContentLoaded', function() {
    const btnSync = document.getElementById('btn-sync-spreadsheet');
    
    if (btnSync) {
        btnSync.addEventListener('click', function(e) {
            e.preventDefault();
            
            const btnText = btnSync.querySelector('.btn-text-content');
            
            // Pasang status loading (Cegah double klik bertubrukan)
            btnSync.classList.add('is-syncing');
            btnSync.disabled = true;
            if (btnText) btnText.innerText = "Menyinkronkan...";

            // Jalankan AJAX Fetch Request menuju backend file pemroses sync
            fetch('sync_sheet.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            })
            .then(response => response.json())
            .then(data => {
                // Kembalikan state tombol semula
                btnSync.classList.remove('is-syncing');
                btnSync.disabled = false;
                if (btnText) btnText.innerText = "Sinkronkan Sekarang";

                if (data.status === 'success') {
                    // Update teks waktu di UI jika ada response balikan waktu dari database
                    const timeDisplay = document.getElementById('sync-time-display');
                    if (timeDisplay && data.last_sync) {
                        timeDisplay.innerText = data.last_sync;
                    }
                    
                    // PANGGIL TOAST BERHASIL!
                    showToast("Sinkronisasi data berhasil!", "success");
                } else {
                    showToast("Gagal: " + (data.message || "Terjadi kesalahan"), "error");
                }
            })
            .catch(error => {
                // Skenario jika gagal koneksi atau file php belum dibikin
                console.error("Sync error:", error);
                
                // FALLBACK EMULASI (Supaya tombol tetep demo berjalan meskipun backend belum siap)
                setTimeout(() => {
                    btnSync.classList.remove('is-syncing');
                    btnSync.disabled = false;
                    if (btnText) btnText.innerText = "Sinkronkan Sekarang";
                    
                    // Munculkan toast sukses tiruan
                    showToast("Sinkron data berhasil diperbarui!", "success");
                    const timeDisplay = document.getElementById('sync-time-display');
                    if (timeDisplay) timeDisplay.innerText = "Baru saja";
                }, 1500);
            });
        });
    }
});

// Memastikan element toggle-nya ada di halaman ini sebelum dipasang listener
const autoSyncToggle = document.getElementById('autoSyncToggle');

if (autoSyncToggle) {
    autoSyncToggle.addEventListener('change', function() {
        let statusVal = this.checked ? 1 : 0;

        // 1. Siapkan teks toast sesuai kondisi toggle saat ini
        let toastText = statusVal === 1 
            ? 'Sinkronisasi otomatis diaktifkan' 
            : 'Sinkronisasi otomatis dinonaktifkan';

        fetch('toggle_autosync.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'status=' + statusVal
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Auto Sync updated to: ' + statusVal);
                
                // 2. === PANGGIL FUNGSI TOAST LU DI SINI ===
                // Ganti 'showToast' di bawah dengan nama fungsi toast asli bawaan template/script lu
                // Contoh kalau pake fungsi biasa: showToast(toastText, 'success');
                if (typeof showToast === 'function') {
                    showToast(toastText, 'success');
                } else if (typeof launchToast === 'function') {
                    launchToast(toastText);
                } else {
                    // Kalau lu punya nama fungsi toast sendiri, tulis langsung di sini, misal:
                    // namaFungsiToastLu(toastText);
                }

            } else {
                // Jika database gagal update, kembalikan posisi toggle di UI
                this.checked = !this.checked;
                alert('Gagal mengubah pengaturan: ' + data.message);
            }
        })
        .catch(error => {
            this.checked = !this.checked;
            console.error('Error Jaringan:', error);
        });
    });
}

const btnSync = document.getElementById('btn-sync-spreadsheet');

if (btnSync) {
    btnSync.addEventListener('click', function() {
        // Ambil elemen icon SVG di dalam tombol
        const icon = this.querySelector('.icon-spin');
        
        // 1. Mulai putar icon-nya dengan menambah kelas 'spinning'
        if (icon) icon.classList.add('spinning');
        this.disabled = true; // Disable tombol biar ga di-spam klik pas loading
        
        // 2. JALANKAN PROSES SINKRONISASI KAMU
        // (Ini contoh simulasi loading selama 2 detik, ganti dengan fungsi sync aslimu)
        setTimeout(() => {
            
            // 3. Berhentikan putaran setelah selesai sukses
            if (icon) icon.classList.remove('spinning');
            this.disabled = false;
            
            // 4. Munculkan toast sukses yang udah kamu bikin kemarin
            if (typeof showToast === "function") {
                showToast("Data berhasil disinkronkan dengan Google Spreadsheet!", "success");
            }
        }, 2000); // <-- Angka 2000 artinya durasi muter 2 detik (bisa kamu sesuaikan)
    });
}

function toggleMasaBerlaku(checkbox) {
    const container = checkbox.closest('.dynamic-entry-item');
    const dateInput = container.querySelector('.input-masa-berlaku');
    const durasiSelect = container.querySelector('.select-durasi');

    if (checkbox.checked) {
        dateInput.setAttribute('data-old-value', dateInput.value);
        dateInput.type = 'text';
        dateInput.value = 'Seumur Hidup';
        dateInput.readOnly = true;
        // Reset durasi select
        durasiSelect.value = "";
        durasiSelect.disabled = true;
    } else {
        dateInput.type = 'date';
        dateInput.value = dateInput.getAttribute('data-old-value') || '';
        dateInput.readOnly = false;
        durasiSelect.disabled = false;
    }
}

function updateFileName(input, statusId) {
    // 🌟 Icon SVG Dokumen yang clean & modern
    const fileIcon = `
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 6px; display: inline-block;">
            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
        </svg>
    `;

    // Jalur 1: Jika menggunakan ID target (Untuk NPWP, KTP, dan SPT)
    if (statusId) {
        const statusText = document.getElementById(statusId);
        if (!statusText) return;

        if (!statusText.hasAttribute('data-original-text')) {
            statusText.setAttribute('data-original-text', statusText.innerHTML);
        }

        if (input.files && input.files.length > 0) {
            // 🌟 FIX: Menggunakan innerHTML + variabel fileIcon
            statusText.innerHTML = fileIcon + input.files[0].name;
            
            if (statusId === 'text_spt') {
                statusText.style.color = "#2563eb"; 
                statusText.style.fontWeight = "600";
            } else {
                statusText.style.display = "block";
            }
        } else {
            statusText.innerHTML = statusText.getAttribute('data-original-text');
            if (statusId === 'text_spt') {
                statusText.style.color = "#718096";
                statusText.style.fontWeight = "500";
            }
        }
    } 
    // Jalur 2: Fallback tanpa ID (Untuk form Pendidikan & Sertifikat)
    else {
        const container = input.closest('.custom-file-uploader-box') || input.parentElement;
        const span = container?.querySelector('.display-filename-info');
        
        if (!span) return;

        if (input.files && input.files.length > 0) {
            // 🌟 Dipasangin SVG juga biar seragam cakepnya
            span.innerHTML = fileIcon + input.files[0].name;
        } else {
            span.textContent = "Belum ada file";
        }
    }
}

// 1. Template HTML placeholder awal
const originalPlaceholderHtml = `
    <div class="upload-placeholder">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
            <circle cx="12" cy="13" r="4"></circle>
        </svg>
        <p style="margin: -2px 0 0; font-size: 12px;">Pilih Foto</p>
        <span style="font-size: 9px; opacity: 0.7;">(3:4)</span>
    </div>
`;

function proactiveRemovePhotoContent(photoBox) {
    // Ditambahkan .photo-preview-img ke dalam daftar sapu bersih
    const otherElements = photoBox.querySelectorAll('.upload-placeholder, .photo-frame, .photo-preview, .photo-display, .shirt-frame, .t-shirt, .heart-frame, .initial-avatar, .photo-preview-img'); 
    otherElements.forEach(element => element.remove());
    
    // Reset background image CSS (kalau ada)
    photoBox.style.backgroundImage = 'none';
}

// Pilihan pasang warna: BG super soft & Teks kontras/gelap
const avatarColors = [
    { bg: '#FEF2F2', text: '#EF4444' }, // Merah Soft
    { bg: '#FFF7ED', text: '#F97316' }, // Orange Soft
    { bg: '#FEFCE8', text: '#EAB308' }, // Kuning Soft
    { bg: '#F0FDF4', text: '#22C55E' }, // Hijau Soft
    { bg: '#F0FDFA', text: '#14B8A6' }, // Toska Soft
    { bg: '#EFF6FF', text: '#3B82F6' }, // Biru Soft
    { bg: '#EEF2FF', text: '#6366F1' }, // Indigo Soft
    { bg: '#F5F3FF', text: '#A855F7' }, // Ungu Soft
    { bg: '#FDF2F8', text: '#EC4899' }, // Pink Soft
    { bg: '#F8FAFC', text: '#64748B' }  // Grey Soft
];

// 2. Ini fungsi useInitial kamu yang sudah di-update
function useInitial() {
    const nameInput = document.querySelector('input[placeholder="Nama & Gelar"]') || 
                      document.querySelector('input[name="nama_lengkap"]') || 
                      document.getElementById('nama');
    
    const photoBox = document.querySelector('.photo-upload-box');

    if (nameInput && nameInput.value.trim() !== "") {
        const firstLetter = nameInput.value.trim().charAt(0).toUpperCase();
        
        // 1. Bersihkan sisa-sisa objek / frame lama biar gak nabrak
        proactiveRemovePhotoContent(photoBox);

        // 2. Kalkulasi warna dinamis berdasarkan huruf depan
        const charCode = firstLetter.charCodeAt(0);
        const colorIndex = charCode % avatarColors.length; 
        const selectedColor = avatarColors[colorIndex];
        
        // 3. Masukkan HTML avatar inisial baru
        photoBox.innerHTML = `
            <div class="initial-avatar" style="
                display: flex; 
                align-items: center; 
                justify-content: center; 
                width: 100%; 
                height: 100%; 
                font-size: 46px; 
                font-weight: 600;
                font-family: 'Plus Jakarta Sans', 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                letter-spacing: -0.04em;
                color: ${selectedColor.text}; 
                background-color: ${selectedColor.bg};
                border-radius: inherit;
                text-shadow: 0px 1px 1px rgba(0,0,0,0.03);
                transition: all 0.2s ease;
            ">
                ${firstLetter}
            </div>
        `;
        
        const fileInput = document.getElementById('in-foto');
        if (fileInput) fileInput.value = "";

    } else {
        // --- PAKAI FUNGSI TOAST KAMU DI SINI ---
        showToast("Isi nama lengkap kamu dulu ya di form atas!", "warning");
    }
}

// 3. Fungsi Tombol Hapus (Fixed Mismatch)
function removePhoto() {
    const photoBox = document.querySelector('.photo-upload-box');
    const fileInput = document.getElementById('in-foto');
    
    if (fileInput) fileInput.value = "";
    
    // Bersihkan dulu apa pun isinya (baik foto, frame custom, maupun inisial warna)
    proactiveRemovePhotoContent(photoBox);
    
    // Kembalikan kotak ke tampilan "Pilih Foto" semula dengan nama variabel yang benar
    photoBox.innerHTML = originalPlaceholderHtml;
}

// Otomatis hapus inisial/placeholder begitu user milih file foto
document.getElementById('in-foto')?.addEventListener('change', function() {
    const photoBox = document.querySelector('.photo-upload-box');
    if (photoBox) {
        // Pakai fungsi pembersih yang kita buat kemarin
        proactiveRemovePhotoContent(photoBox);
    }
});

function calculateExpiry(element) {
    // Ambil container terdekat biar nggak tabrakan dengan form sertifikat lain kalau di-add banyak
    const container = element.closest('.dynamic-entry-item'); 
    
    // Ambil elemen-elemen yang dibutuhkan
    const tglTerbitInput = container.querySelector('.input-terbit');
    const dateInput = container.querySelector('.input-masa-berlaku');
    const duration = element.value;

    // KONDISI 1: User pilih "Seumur Hidup"
    if (duration === 'lifetime') {
        dateInput.type = 'text'; // Ubah type jadi text biar bisa nampilin kata-kata
        dateInput.value = 'Seumur Hidup';
        dateInput.readOnly = true; // Kunci input biar nggak bisa diketik manual
        return; // Hentikan fungsi di sini
    } 

    // Reset kotak kanan kembali ke 'date' kalau sebelumnya sempet milih Seumur Hidup
    dateInput.type = 'date';
    dateInput.readOnly = false;

    // KONDISI 2: User pilih "Input Tanggal Manual"
    if (duration === 'custom') {
        dateInput.value = ''; // Kosongkan
        dateInput.focus();    // Arahkan kursor langsung ke sana
        return;
    }

   // KONDISI 3: User pilih durasi waktu (1y, 6m, dll)
    if (duration !== '') {
        // Validasi: Cegah hitung kalau Tanggal Terbit belum diisi
        if (!tglTerbitInput.value) {
            // GANTI ALERT JADI TOAST WARNING
            showToast("Silakan isi Tanggal Terbit terlebih dahulu!", "warning");
            
            element.value = ''; // Kembalikan dropdown ke default
            dateInput.value = ''; 
            return;
        }
    } // KONDISI 3: User pilih durasi waktu (1y, 6m, dll)


    if (duration !== '') {
        // Validasi: Cegah hitung kalau Tanggal Terbit belum diisi
        if (!tglTerbitInput.value) {
            alert("Silakan isi Tanggal Terbit terlebih dahulu!");
            element.value = ''; // Kembalikan dropdown ke default
            dateInput.value = ''; 
            return;
        }

        // Mulai kalkulasi tanggal
        let date = new Date(tglTerbitInput.value);

        if (duration.includes('y')) {
            let years = parseInt(duration);
            date.setFullYear(date.getFullYear() + years);
        } else if (duration.includes('m')) {
            let months = parseInt(duration);
            date.setMonth(date.getMonth() + months);
        }

        // Output hasil perhitungan ke kotak kanan (Format: YYYY-MM-DD)
        dateInput.value = date.toISOString().split('T')[0];
    } else {
        // KONDISI 4: User kembali ke opsi "-- Pilih Masa Berlaku --"
        dateInput.value = '';
    }
}

function triggerExpiryRecalc(tglTerbitElement) {
    const container = tglTerbitElement.closest('.dynamic-entry-item');
    const selectDurasi = container.querySelector('.select-durasi');
    
    // Kalau dropdown durasi udah ada isinya (bukan manual/seumur hidup), hitung ulang!
    if (selectDurasi.value && selectDurasi.value !== 'custom' && selectDurasi.value !== 'lifetime') {
        calculateExpiry(selectDurasi);
    }
}
