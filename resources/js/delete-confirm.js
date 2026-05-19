document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {

            let form = this.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This user will be moved to trash!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    });

});
