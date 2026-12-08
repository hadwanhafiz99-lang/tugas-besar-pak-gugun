<?php
include "koneksi.php";
include "navadmin.php";

$data = []; 

// Query untuk mengambil data dari tabel 'mapel'
// Menggunakan LEFT JOIN ke tabel 'guru' agar bisa menampilkan nama guru
$sql = "SELECT mapel.*, guru.nama AS nama_guru 
        FROM mapel 
        LEFT JOIN guru ON mapel.guru_id = guru.id 
        ORDER BY mapel.id ASC;";

$hasil = mysqli_query($koneksi, $sql);

if ($hasil && mysqli_num_rows($hasil) > 0) { 
    while($row = mysqli_fetch_assoc($hasil)) {
        $data[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mata Pelajaran - pripayer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <div class="container-fluid halaman">
        <h3 class="text-center mb-3">Daftar Mata Pelajaran</h3>
        <div class="d-flex justify-content-end gap-2 mb-3"></div>

        <div class="table-responsive"><table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Mapel</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($data)) {
                    $no = 1;
                    foreach ($data as $mapel) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($mapel['kode_mapel']); ?></td>
                    <td><?php echo htmlspecialchars($mapel['nama_mapel']); ?></td>
                    <td><?php echo !empty($mapel['nama_guru']) ? htmlspecialchars($mapel['nama_guru']) : 'Guru ID: ' . htmlspecialchars($mapel['guru_id']); ?></td>
                    <td>
                        <a href="formedit_mapel.php?id=<?php echo $mapel['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="hapus_mapel.php?id=<?php echo $mapel['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus data mata pelajaran ini?')">Hapus</a>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data mata pelajaran.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="tampilan.js"></script>
</body>
</html>