$(document).ready(function () {

    $(".status-btn").on("click", function () {

        let btn = $(this);
        let newStatus = btn.data("status");
        let url = btn.data("url");
        let orderId = btn.data("id");

        // 🔥 Show confirmation before processing
        Swal.fire({
            title: "Konfirmasi",
            text: "Apakah Anda yakin ingin mengubah status menjadi '" + newStatus + "'?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, lanjutkan",
            cancelButtonText: "Batal",
            customClass: {
                confirmButton: "btn btn-primary",
                cancelButton: "btn btn-secondary"
            },
        }).then((result) => {

            if (!result.isConfirmed) return; // ❌ Cancel → Stop

            // Disable button + loading
            btn.prop("disabled", true).text("Processing...");

            $.ajax({
                url: url,
                method: "POST",
                data: {
                    _token: token,
                    status: newStatus
                },
                success: function (response) {

                    let classes = {
                        'Draft': 'bg-secondary text-white',
                        'Submitted': 'bg-info text-dark',
                        'Approved': 'bg-custome text-white',
                        'In Transit': 'bg-primary text-white',
                        'Delivered': 'bg-success text-white',
                        'Rejected': 'bg-danger text-white'
                    };

                    $("#order-status-badge-" + orderId)
                        .removeClass()
                        .addClass("badge border rounded-pill px-3 py-2 " + classes[newStatus])
                        .text(newStatus);

                    // 🔥 Success alert + reload
                    Swal.fire({
                        icon: "success",
                        title: "Status Updated",
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function () {
                    Swal.fire("Error", "Gagal update status!", "error");
                    btn.prop("disabled", false).text(btn.data("status"));
                }
            });

        }); // END confirm then()
    });

});
