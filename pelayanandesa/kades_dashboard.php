
<?php
require_once 'koneksi.php';
$jumlah_surat = $conn->query("SELECT COUNT(*) FROM pelayanan_surat")->fetch_row()[0];
$jumlah_pengaduan = $conn->query("SELECT COUNT(*) FROM pengaduan")->fetch_row()[0];
$jumlah_warga = $conn->query("SELECT COUNT(*) FROM users WHERE role='warga'")->fetch_row()[0];
$qSurat = $conn->query("SELECT ps.*, u.nik, u.nama_lengkap FROM pelayanan_surat ps LEFT JOIN users u ON ps.id_user=u.id ORDER BY ps.tanggal_pengajuan DESC LIMIT 10");
$qPengaduan = $conn->query("SELECT * FROM pengaduan ORDER BY created_at DESC LIMIT 10");

include 'layout_kades.php';
?>
<style>
    .stat-modern { display: flex; gap: 2rem; margin-bottom: 2.2rem; justify-content: center; }
    .stat-card {
        background: linear-gradient(135deg,#2563eb 0%,#60a5fa 100%);
        color: #fff;
        border-radius: 1.5rem;
        box-shadow: 0 4px 24px #2563eb33;
        padding: 1.7rem 2.2rem;
        text-align: center;
        min-width: 220px;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-6px) scale(1.04);
        box-shadow: 0 8px 32px #2563eb55;
    }
    .stat-card .num {
        font-size: 2.7rem;
        font-weight: 900;
        margin-bottom: 0.3rem;
        letter-spacing: 1px;
        text-shadow: 0 2px 12px #2563eb44;
    }
    .stat-card .label {
        font-size: 1.15rem;
        font-weight: 600;
        opacity: 0.93;
        margin-bottom: 0.2rem;
    }
    .section-title-modern {
        font-size: 1.35rem;
        font-weight: 800;
        color: #2563eb;
        margin-bottom: 1.1rem;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 2.2rem;
        background: #fff;
        border-radius: 1.2rem;
        box-shadow: 0 2px 16px #2563eb22;
        overflow: hidden;
    }
    .modern-table th, .modern-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 1rem;
    }
    .modern-table th {
        background: linear-gradient(90deg,#dbeafe 0%,#2563eb22 100%);
        color: #2563eb;
        text-align: left;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .modern-table tr:hover td {
        background: #f0f9ff;
        transition: background 0.2s;
    }
    @media (max-width: 900px) {
        .stat-modern { flex-direction: column; gap: 1.2rem; }
        .stat-card { min-width: 160px; padding: 1.2rem 1rem; font-size: 0.97rem; }
        .section-title-modern { font-size: 1.1rem; }
        .modern-table th, .modern-table td { font-size: 0.95rem; }
    }
    @media (max-width: 700px) {
        .stat-modern { flex-direction: column; gap: 0.7rem; }
        .stat-card { min-width: 120px; padding: 0.7rem 0.5rem; font-size: 0.93rem; }
        .section-title-modern { font-size: 1rem; gap: 0.4rem; }
        .modern-table th, .modern-table td { font-size: 0.91rem; padding: 7px 4px; }
    }
</style>
<h1 class="section-title-modern"><i class="fa fa-user-tie"></i> Dashboard Kades</h1>
<div class="stat-modern">
    <div class="stat-card">
        <div class="num"><i class="fa fa-envelope-open-text"></i> <?= $jumlah_surat ?></div>
        <div class="label">Total Surat</div>
    </div>
    <div class="stat-card">
        <div class="num"><i class="fa fa-comments"></i> <?= $jumlah_pengaduan ?></div>
        <div class="label">Total Pengaduan</div>
    </div>
    <div class="stat-card">
        <div class="num"><i class="fa fa-users"></i> <?= $jumlah_warga ?></div>
        <div class="label">Total Warga</div>
    </div>
</div>
<div class="section-title-modern"><i class="fa fa-envelope"></i> Pengajuan Surat Terbaru</div>
<div style="overflow-x:auto;">
<table class="modern-table">
    <thead>
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama Lengkap</th>
            <th>Jenis Surat</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = $qSurat->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nik']) ?></td>
            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td><?= htmlspecialchars($row['jenis_surat']) ?></td>
            <td><?= htmlspecialchars($row['tanggal_pengajuan']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>
<div class="section-title-modern"><i class="fa fa-comments"></i> Pengaduan Terbaru</div>
<div style="overflow-x:auto;">
<table class="modern-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pelapor</th>
            <th>NIK</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = $qPengaduan->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_pelapor']) ?></td>
            <td><?= htmlspecialchars($row['nik']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td><?= htmlspecialchars($row['deskripsi']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php // Tutup main di layout_kades.php ?>
        </div>
</body>
</html>
