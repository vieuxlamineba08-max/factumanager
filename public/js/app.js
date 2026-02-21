/* public/js/app.js */

// ========== CONFIRM DELETE ==========
document.addEventListener('DOMContentLoaded', function () {

    // Confirmation de suppression
    const deleteForms = document.querySelectorAll('.form-delete');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-hide alerts après 5 secondes
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 5000);
    });
});