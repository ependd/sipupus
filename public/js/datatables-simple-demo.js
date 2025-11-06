// Simple-DataTables Configuration
// https://github.com/fiduswriter/Simple-DataTables/wiki

window.addEventListener('DOMContentLoaded', event => {
    // Cari semua tabel dengan ID datatablesSimple
    const datatablesSimple = document.getElementById('datatablesSimple');
    
    if (datatablesSimple) {
        const dataTable = new simpleDatatables.DataTable(datatablesSimple, {
            // KONFIGURASI ENTRIES PER PAGE - OPSI LENGKAP
            perPageSelect: [5, 10, 15, 20, 25, 50, 100],
            perPage: 10, // Default: 10 entries per page
            
            // Konfigurasi Pencarian & Sorting
            searchable: true,
            sortable: true,
            fixedHeight: false,
            
            // Label dalam Bahasa Indonesia
            labels: {
                placeholder: "Cari data...",
                perPage: "entri per halaman",
                noRows: "Tidak ada data yang ditemukan",
                info: "Menampilkan {start} sampai {end} dari {rows} entri",
                noResults: "Tidak ada hasil yang cocok dengan pencarian Anda",
            },
            
            // Konfigurasi Layout
            layout: {
                top: "{select}{search}",
                bottom: "{info}{pager}"
            }
        });

        // Simpan instance datatable ke element untuk diakses dari script lain
        datatablesSimple.datatable = dataTable;
        
        console.log('DataTables initialized with perPageSelect:', [5, 10, 15, 20, 25, 50, 100]);
    }
});