document.addEventListener('DOMContentLoaded', function() {
    // Tombol hapus dengan konfirmasi SweetAlert
    document.querySelectorAll('.btn-delete').forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();
  
        const form = this.closest('form');
        const entity = this.dataset.entity || 'data';
        
        Swal.fire({
          title: `Hapus ${entity}?`,
          text: `Data ${entity.toLowerCase()} akan dihapus secara permanen!`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });
  
    // Notifikasi sukses (jika ada dari session)
    const successEl = document.getElementById('swal-success');
    if (successEl && successEl.dataset.message) {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: successEl.dataset.message,
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true
      });
    }
  });
  
  document.addEventListener('DOMContentLoaded', function() {

    const btnSubmit = document.getElementById('btnSubmitOrder');

    if (btnSubmit) {
        btnSubmit.addEventListener('click', function () {

            Swal.fire({
                title: "Submit this order?",
                text: "Sebelum disubmit, pastikan data sudah benar.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Submit",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('submitOrderForm').submit();
                }
            });

        });
    }

});
