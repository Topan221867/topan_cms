/**
 * JavaScript Helper TopanTAI Plant A
 * File: public/assets/js/script.js
 */

document.addEventListener('DOMContentLoaded', () => {
    // Inisialisasi DataTable jika ada
    if (typeof $.fn.DataTable !== 'undefined') {
        const table = $('#tablePengumuman');
        if (table.length) {
            table.DataTable({
                language: {
                    search: "Cari Informasi:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Tidak ada data yang cocok ditemukan",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)"
                }
            });
        }
    }
});

