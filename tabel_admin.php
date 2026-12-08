<?php
session_start(); // Wajib di paling atas untuk membaca sesi login

// Cek apakah user sudah login, kalau belum lempar kembali ke form login
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location.href='formlogin.php';</script>";
    exit;
}

include "koneksi.php";
include "navadmin.php";

$data = []; 
$filter_role = $_GET['role'] ?? '';
if (!in_array($filter_role, ['siswa', 'guru', 'admin'], true)) { $filter_role = ''; }
$judul = $filter_role ? 'Daftar ' . ucfirst($filter_role) : 'Daftar User';
$username_aktif = $_SESSION['username'];
$role_aktif = $_SESSION['role'];

// Membedakan Query berdasarkan Role
if ($role_aktif == 'siswa') {
    // Jika siswa, HANYA tampilkan data miliknya sendiri
    $sql = "SELECT users.*, 
            COALESCE(siswa.nama, guru.nama) AS nama, siswa.kelas AS kelas
            FROM users
            LEFT JOIN siswa ON users.id = siswa.user_id
            LEFT JOIN guru ON users.id = guru.user_id
            WHERE users.username = '$username_aktif'
            ORDER BY users.id DESC;";
} else {
    // Jika guru atau admin, tampilkan SEMUA data
    $sql = "SELECT users.*, 
            COALESCE(siswa.nama, guru.nama) AS nama, siswa.kelas AS kelas
            FROM users
            LEFT JOIN siswa ON users.id = siswa.user_id
            LEFT JOIN guru ON users.id = guru.user_id
            " . ($filter_role ? "WHERE users.role = '$filter_role'" : "") . "
            ORDER BY users.id DESC;";
}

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
    <title><?php echo $judul; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <div class="container-fluid halaman">
        <h3 class="text-center mb-3"><?php echo $judul; ?></h3>

        <div class="table-responsive"><table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                                        <th>Role</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <!-- Sembunyikan kolom action (Edit/Hapus) jika yang login adalah siswa -->
                    <?php if ($role_aktif != 'siswa') { ?>
                    <th>Aksi</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($data as $user) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td><?php echo htmlspecialchars($user['nama'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($user['kelas'] ?? ''); ?></td>
                    
                    <!-- Hanya tampilkan tombol aksi jika bukan siswa -->
                    <?php if ($role_aktif != 'siswa') { ?>
                    <td>
                        <a href="formedit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="aksi_hapus.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
                    </td>
                    <?php } ?>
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
