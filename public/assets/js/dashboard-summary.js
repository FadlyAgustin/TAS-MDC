document.addEventListener("DOMContentLoaded", function () {

    function loadSummary() {
        fetch("/tenant/api/order-summary")
            .then(response => response.json())
            .then(data => {
                document.getElementById("totalOrdersCount").innerText = data.totalOrders;
                document.getElementById("ApprovalCount").innerText = data.Approval;
                document.getElementById("pendingApprovalCount").innerText = data.pendingApproval;
                document.getElementById("inTransitCount").innerText = data.inTransit;
                document.getElementById("deliveredCount").innerText = data.delivered;
            })
            .catch(error => console.error("Error summary:", error));
    }

    // load pertama kali
    loadSummary();

    // refresh otomatis setiap 10 detik
    setInterval(loadSummary, 10000);
});
