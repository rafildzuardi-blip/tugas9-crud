function konfirmasiHapus(id) {
    if (confirm("Apakah yakin ingin menghapus data ini?")) {
        window.location = "hapus.php?id=" + id;
    }
}
