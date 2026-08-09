document.addEventListener("DOMContentLoaded", () => {

    const alerts = document.querySelectorAll(".alert-item");

    alerts.forEach(alert => {

        alert.addEventListener("mouseenter", () => {

            alert.style.transform = "translateX(8px)";

        });

        alert.addEventListener("mouseleave", () => {

            alert.style.transform = "translateX(0px)";

        });

    });

});