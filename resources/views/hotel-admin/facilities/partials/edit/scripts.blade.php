<script>
    document.querySelector('.facility-form')?.addEventListener('submit', function (event) {

        if (this.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();

        const currentForm = this;

        Swal.fire({
            title: 'Simpan Perubahan?',
            text: 'Informasi fasilitas akan diperbarui.',
            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Ya, Perbarui',
            cancelButtonText: 'Batal',

            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',

            reverseButtons: true
        }).then((result) => {

            if (result.isConfirmed) {
                currentForm.dataset.confirmed = 'true';
                currentForm.requestSubmit();
            }

        });

    });
</script>