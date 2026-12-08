<?php
// Navbar tunggal bergaya Bootstrap standar, menu menyesuaikan role yang login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$username_aktif = $_SESSION['username'] ?? '';
$role_aktif     = strtolower($_SESSION['role'] ?? '');
$label_akun     = ucfirst($role_aktif ?: 'Akun') . ' ( ' . htmlspecialchars($username_aktif) . ')';

// Menu per role: [judul => [ [label, link], ... ]]  (link langsung = string)
if ($role_aktif === 'admin') {
    $home    = 'tabel_admin.php';
    $profile = 'form_edit_admin.php';
    $menu = [
        'User' => [
            ['Daftar User', 'tabel_admin.php'],
            null,
            ['Tambah User', 'formsemuanyah.php'],
            ['Tambah Admin', 'formadmin.php'],
        ],
        'Siswa' => [
            ['Daftar Siswa', 'tabel_admin.php?role=siswa'],
            ['Tambah Siswa', 'formsemuanyah.php'],
        ],
        'Guru' => [
            ['Daftar Guru', 'tabel_admin.php?role=guru'],
            ['Tambah Guru', 'formsemuanyah.php'],
        ],
        'Mapel' => [
            ['Daftar Mapel', 'tabelmapel.php'],
            ['Tambah Mapel', 'formmapel.php'],
        ],
        'Mengajar' => [
            ['Daftar Mengajar', 'daftar_mengajar.php'],
            ['Tambah Mengajar', 'form_tambah_mengajar.php'],
        ],
    ];
} elseif ($role_aktif === 'guru') {
    $home    = 'tabel_guru.php';
    $profile = 'form_edit_guru.php';
    $menu = [
        'Siswa' => [['Daftar Murid', 'data_siswa.php']],
        'Guru'  => [['Daftar Guru', 'data_guru.php']],
    ];
} else {
    $home    = 'usersss.php';
    $profile = 'form_edit_siswa.php';
    $menu = [
        'Mapel' => [['Daftar Mapel', 'data_mapel.php']],
        'Nilai' => [['Nilai Saya', 'nilai_siswa.php']],
    ];
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="tampilan.css" rel="stylesheet">
  </head>
  <body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo $home; ?>">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="<?php echo $home; ?>">Home</a>
        </li>
        <?php foreach ($menu as $judul => $items) { ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo $judul; ?>
          </a>
          <ul class="dropdown-menu">
            <?php foreach ($items as $it) {
                if ($it === null) { echo '<li><hr class="dropdown-divider"></li>'; continue; } ?>
            <li><a class="dropdown-item" href="<?php echo $it[1]; ?>"><?php echo $it[0]; ?></a></li>
            <?php } ?>
          </ul>
        </li>
        <?php } ?>
      </ul>

      <form class="d-flex me-lg-3 mb-2 mb-lg-0" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>

      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php echo $label_akun; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?php echo $profile; ?>">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
