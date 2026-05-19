document.addEventListener('DOMContentLoaded', function () {

    const table = document.querySelector('tbody');

    const success = table?.dataset.success;
    const error = table?.dataset.error;

    if (success) {
        Swal.fire({
            position: "top-end",
            icon: "success",
            title: success,
            showConfirmButton: false,
            timer: 2000,
        });
    }

    if (error) {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: error,
            showConfirmButton: false,
            timer: 2000,
        });
    }
});
