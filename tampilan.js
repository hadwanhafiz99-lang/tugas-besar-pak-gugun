// Aktifkan DataTables (bahasa Indonesia) pada semua tabel data
$(function () {
  $('table.table').each(function () {
    var $t = $(this);
    var kolom = $t.find('thead th').length;
    var baris = $t.find('tbody tr:first td').length;
    if (!kolom || kolom !== baris) return; // lewati tabel kosong / ber-colspan
    var aksi = $t.find('thead th').filter(function () { return $(this).text().trim() === 'Aksi'; }).index();
    $t.DataTable({
      pageLength: 10,
      columnDefs: aksi >= 0 ? [{ orderable: false, targets: aksi }] : [],
      language: {
        lengthMenu: 'Tampilkan _MENU_ data per halaman',
        search: 'Cari:',
        zeroRecords: 'Data tidak ditemukan',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(disaring dari _MAX_ data)',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
      }
    });
  });
});
