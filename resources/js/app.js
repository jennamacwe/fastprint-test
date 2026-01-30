require('./bootstrap');

document.addEventListener('DOMContentLoaded', function () {

    // MODAL EDIT
    const modalEdit = document.getElementById('modalEdit');
    if (modalEdit) {
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const harga = button.getAttribute('data-harga');
            const kategori = button.getAttribute('data-kategori');
            const status = button.getAttribute('data-status');

            document.getElementById('editNama').value = nama;
            document.getElementById('editHarga').value = harga;
            document.getElementById('editKategori').value = kategori;
            document.getElementById('editStatus').value = status;

            document.getElementById('formEdit').action = `/produk/${id}`;
        });
    }

    // MODAL HAPUS
    const modalHapus = document.getElementById('modalHapus');
    if (modalHapus) {
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');

            document.getElementById('hapusNama').textContent = nama;
            document.getElementById('btnHapus').href = `/produk/${id}/delete`;
        });
    }

});
