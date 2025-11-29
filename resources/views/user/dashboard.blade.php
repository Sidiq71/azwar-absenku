@extends('layouts.app')

@section('title', 'Dashboard Karyawan')
@section('page-title', 'Dashboard Karyawan')

@section('extra-css')
<style>
    .absensi-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 400px;
    }
    
    .absensi-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        max-width: 600px;
        width: 100%;
    }

    .btn-group-absen {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }

    .btn-absen-hadir, .btn-absen-pulang {
        flex: 1;
        padding: 20px;
        font-size: 16px;
        font-weight: 700;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        color: white;
    }

    .btn-absen-hadir {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .btn-absen-hadir:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .btn-absen-hadir:disabled {
        background: #ccc;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .btn-absen-pulang {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .btn-absen-pulang:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .btn-absen-pulang:disabled {
        background: #ccc;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .form-keterangan {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 10px;
        margin-top: 20px;
        border-left: 5px solid #ffc107;
    }

    .form-keterangan h5 {
        color: #667eea;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }

    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-family: inherit;
        font-size: 14px;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .btn-submit-keterangan {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        color: white;
        border: none;
        padding: 12px 30px;
        font-weight: 700;
        border-radius: 8px;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s;
    }

    .btn-submit-keterangan:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .btn-submit-keterangan:disabled {
        background: #ccc;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .info-section {
        background: white;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .info-section h3 {
        color: #667eea;
        margin-bottom: 20px;
        font-weight: 700;
    }
    
    .profile-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    
    .profile-item:last-child {
        border-bottom: none;
    }
    
    .profile-label {
        font-weight: 600;
        color: #666;
    }
    
    .profile-value {
        color: #333;
    }

    .status-card {
        border-left: 5px solid #28a745;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .status-card.hadir {
        background: #d4edda;
        color: #155724;
        border-left-color: #28a745;
    }

    .status-card.pulang {
        background: #d1ecf1;
        color: #0c5460;
        border-left-color: #17a2b8;
    }

    .status-card.sakit {
        background: #f8d7da;
        color: #721c24;
        border-left-color: #dc3545;
    }

    .status-card.izin {
        background: #cfe2ff;
        color: #084298;
        border-left-color: #0d6efd;
    }

    .status-card.tidak-hadir {
        background: #f8d7da;
        color: #721c24;
        border-left-color: #dc3545;
    }

    .waktu-absen-item {
        padding: 12px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .waktu-label {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
    }

    .waktu-value {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin-top: 4px;
    }

    .nav-tabs .nav-link {
        color: #666;
        border: none;
        border-bottom: 3px solid transparent;
    }

    .nav-tabs .nav-link.active {
        color: #667eea;
        border-bottom-color: #667eea;
        background: none;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Profile Card -->
        <div class="info-section">
            <h3><i class="fas fa-user"></i> Profil Saya</h3>
            
            <div style="text-align: center; margin-bottom: 20px;">
                @if(auth('karyawan')->user()->foto)
                    <img src="{{ asset('storage/' . auth('karyawan')->user()->foto) }}" 
                         alt="{{ auth('karyawan')->user()->nama }}"
                         style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
                @else
                    <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: bold; margin: 0 auto;">
                        {{ substr(auth('karyawan')->user()->nama, 0, 1) }}
                    </div>
                @endif
            </div>

            <div class="profile-item">
                <span class="profile-label">Nama:</span>
                <span class="profile-value">{{ auth('karyawan')->user()->nama }}</span>
            </div>
            <div class="profile-item">
                <span class="profile-label">Email:</span>
                <span class="profile-value">{{ auth('karyawan')->user()->email }}</span>
            </div>
            <div class="profile-item">
                <span class="profile-label">NIP:</span>
                <span class="profile-value">{{ auth('karyawan')->user()->nip }}</span>
            </div>
            <div class="profile-item">
                <span class="profile-label">Jabatan:</span>
                <span class="profile-value">{{ auth('karyawan')->user()->jabatan }}</span>
            </div>
            <div class="profile-item">
                <span class="profile-label">Bidang:</span>
                <span class="profile-value">{{ auth('karyawan')->user()->bidang->nama_bidang }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Absensi Section -->
        <div class="absensi-container">
            <div class="absensi-card">
                <h3 style="text-align: center; color: #667eea; margin-bottom: 10px;">
                    <i class="fas fa-clock"></i> Sistem Absensi
                </h3>
                <p style="text-align: center; color: #999; margin-bottom: 20px;">
                    Pilih jenis absensi atau kirim keterangan
                </p>

                <div id="status-absensi"></div>

                <div id="tombol-absen-section">
                    <div class="btn-group-absen">
                        <form method="POST" action="{{ route('absensi.store') }}" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn-absen-hadir" id="btn-absen-hadir" style="width: 100%;">
                                <i class="fas fa-sign-in-alt"></i> ABSEN HADIR
                            </button>
                        </form>

                        <form method="POST" action="{{ route('absensi.pulang') }}" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn-absen-pulang" id="btn-absen-pulang" style="width: 100%;">
                                <i class="fas fa-sign-out-alt"></i> ABSEN PULANG
                            </button>
                        </form>
                    </div>
                </div>

                <div id="form-keterangan-section" style="display: none;">
                    <div class="form-keterangan">
                        <h5><i class="fas fa-clipboard-list"></i> Kirim Keterangan Sakit/Izin</h5>
                        <form method="POST" action="{{ route('absensi.keterangan') }}" id="form-keterangan">
                            @csrf
                            <div class="form-group">
                                <label for="jenis">Jenis Keterangan <span style="color: red;">*</span></label>
                                <select id="jenis" name="jenis" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Izin">Izin</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="keterangan">Alasan/Keterangan <span style="color: red;">*</span></label>
                                <textarea id="keterangan" name="keterangan" required placeholder="Jelaskan alasan Anda..."></textarea>
                            </div>
                            <button type="submit" class="btn-submit-keterangan">
                                <i class="fas fa-paper-plane"></i> Kirim Keterangan
                            </button>
                        </form>
                    </div>
                </div>

                <div style="margin-top: 20px;" id="info-absensi"></div>
            </div>
        </div>

        <!-- History Absensi -->
        <div class="info-section" style="margin-top: 30px;">
            <h3><i class="fas fa-history"></i> Riwayat Absensi Hari Ini</h3>
            <div id="absensi-list">
                <p style="text-align: center; color: #999;">Memuat data...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadAbsensiData();
        setInterval(loadAbsensiData, 5000); // Refresh setiap 5 detik
    });

    function formatDateTime(dateString) {
        if (!dateString) return null;
        
        // Parse datetime string - format dari server: YYYY-MM-DD HH:MM:SS
        const parts = dateString.split(' ');
        const dateParts = parts[0].split('-');
        const timeParts = parts[1].split(':');
        
        const tahun = parseInt(dateParts[0]);
        const bulan = parseInt(dateParts[1]) - 1; // 0-indexed
        const tanggal = parseInt(dateParts[2]);
        const jam = parseInt(timeParts[0]);
        const menit = parseInt(timeParts[1]);
        const detik = parseInt(timeParts[2]);
        
        // Format tanggal
        const hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                           'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const hari = hariNames[new Date(tahun, bulan, tanggal).getDay()];
        const tgl = String(tanggal).padStart(2, '0');
        const blnName = bulanNames[bulan];
        const thn = tahun;
        
        // Format waktu
        const h = String(jam).padStart(2, '0');
        const m = String(menit).padStart(2, '0');
        const s = String(detik).padStart(2, '0');
        
        return {
            tanggal: `${hari}, ${tgl} ${blnName} ${thn}`,
            waktu: `${h}:${m}:${s}`,
            jamMenit: `${h}:${m}`
        };
    }

    function loadAbsensiData() {
        fetch("{{ route('absensi.hari-ini') }}")
            .then(response => response.json())
            .then(data => {
                const statusDiv = document.getElementById('status-absensi');
                const infoDiv = document.getElementById('info-absensi');
                const listDiv = document.getElementById('absensi-list');
                const btnAbsenHadir = document.getElementById('btn-absen-hadir');
                const btnAbsenPulang = document.getElementById('btn-absen-pulang');
                const tembulAbsenSection = document.getElementById('tombol-absen-section');
                const formKeteranganSection = document.getElementById('form-keterangan-section');

                let statusHtml = '';
                let historyHtml = '';
                let jamSekarang = data.jam_sekarang;

                // Cek apakah sudah kirim sakit/izin
                let sudahKeterangan = data.sakit || data.izin;

                if (sudahKeterangan) {
                    // Jika sudah kirim sakit/izin, sembunyikan tombol absen dan form
                    tembulAbsenSection.style.display = 'none';
                    formKeteranganSection.style.display = 'none';
                    
                    if (data.sakit) {
                        statusHtml += `
                            <div class="status-card sakit">
                                <strong>🏥 Sakit</strong>
                                <br><small>Keterangan: ${data.sakit.keterangan}</small>
                            </div>
                        `;
                        historyHtml += `
                            <div class="waktu-absen-item">
                                <div class="waktu-label"><i class="fas fa-hospital-user"></i> Status Sakit</div>
                                <div class="waktu-value">Sakit</div>
                                <small class="text-muted">${data.sakit.keterangan}</small>
                            </div>
                        `;
                    }

                    if (data.izin) {
                        statusHtml += `
                            <div class="status-card izin">
                                <strong>📋 Izin</strong>
                                <br><small>Keterangan: ${data.izin.keterangan}</small>
                            </div>
                        `;
                        historyHtml += `
                            <div class="waktu-absen-item">
                                <div class="waktu-label"><i class="fas fa-clipboard"></i> Status Izin</div>
                                <div class="waktu-value">Izin</div>
                                <small class="text-muted">${data.izin.keterangan}</small>
                            </div>
                        `;
                    }
                } else {
                    // Tampilkan tombol absen dan form
                    tembulAbsenSection.style.display = 'block';
                    formKeteranganSection.style.display = 'block';

                    // Status Absen Hadir
                    if (data.absen_hadir) {
                        const dt = formatDateTime(data.absen_hadir.waktu_absen);
                        const statusText = data.absen_hadir.status === 'Hadir' ? 
                            '✓ Hadir Tepat Waktu' : '⚠ Terlambat';
                        
                        statusHtml += `
                            <div class="status-card hadir">
                                <strong>${statusText}</strong>
                                <br><small>${dt.tanggal}</small>
                                <br><strong>${dt.waktu} WIB</strong>
                            </div>
                        `;
                        
                        historyHtml += `
                            <div class="waktu-absen-item">
                                <div class="waktu-label"><i class="fas fa-sign-in-alt"></i> Absen Hadir</div>
                                <div class="waktu-value">${dt.jamMenit} WIB</div>
                                <small class="text-muted">${dt.tanggal}</small>
                            </div>
                        `;
                        
                        btnAbsenHadir.disabled = true;
                    } else {
                        btnAbsenHadir.disabled = false;
                        historyHtml += `
                            <div class="status-card tidak-hadir">
                                <i class="fas fa-info-circle"></i> Belum absen hadir hari ini
                            </div>
                        `;
                    }

                    // Status Absen Pulang
                    if (data.absen_pulang) {
                        const dt = formatDateTime(data.absen_pulang.waktu_absen);
                        
                        statusHtml += `
                            <div class="status-card pulang">
                                <strong>✓ Pulang</strong>
                                <br><small>${dt.tanggal}</small>
                                <br><strong>${dt.waktu} WIB</strong>
                            </div>
                        `;
                        
                        historyHtml += `
                            <div class="waktu-absen-item">
                                <div class="waktu-label"><i class="fas fa-sign-out-alt"></i> Absen Pulang</div>
                                <div class="waktu-value">${dt.jamMenit} WIB</div>
                                <small class="text-muted">${dt.tanggal}</small>
                            </div>
                        `;
                        
                        btnAbsenPulang.disabled = true;
                    } else if (data.bisa_absen_pulang) {
                        btnAbsenPulang.disabled = false;
                        historyHtml += `
                            <div class="status-card">
                                <i class="fas fa-info-circle" style="color: #17a2b8;"></i> 
                                Anda bisa absen pulang sekarang (${jamSekarang} WIB)
                            </div>
                        `;
                    } else {
                        btnAbsenPulang.disabled = true;
                        historyHtml += `
                            <div class="status-card tidak-hadir">
                                <i class="fas fa-lock"></i> 
                                Absen pulang hanya bisa dilakukan setelah jam 16:50 WIB<br>
                                <small>Waktu sekarang: ${jamSekarang} WIB</small>
                            </div>
                        `;
                    }
                }

                statusDiv.innerHTML = statusHtml || '<p class="text-muted">Silakan absen hadir terlebih dahulu atau kirim keterangan</p>';
                listDiv.innerHTML = historyHtml;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('absensi-list').innerHTML = `
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px;">
                        <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan saat memuat data.
                    </div>
                `;
            });
    }
</script>
@endsection
