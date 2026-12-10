$(document).ready(function () {

    // Pratinjau nama mahasiswa
    $('#nama').on('keyup', function () {
        let nama = $(this).val();

        $('#previewNama').text(nama || '-');
    });

    // Mengambil data program studi menggunakan Ajax
    $.ajax({
        url: '/program-studi',
        method: 'GET',
        dataType: 'json',

        success: function (data) {
            $.each(data, function (index, prodi) {
                $('#prodi').append(
                    $('<option>', {
                        value: prodi,
                        text: prodi
                    })
                );
            });
        },

        error: function () {
            alert('Data program studi gagal dimuat');
        }
    });

    // Pengujian tombol simpan
    $('#formMahasiswa').on('submit', function (e) {
        e.preventDefault();

        alert('Pengujian tombol Simpan berhasil!');
    });

});