<script>
    document.querySelector('.facility-form')?.addEventListener('submit', function (event) {

        if (this.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();

        const currentForm = this;

        Swal.fire({
            title: 'Simpan Fasilitas?',
            text: 'Pastikan informasi fasilitas sudah benar.',
            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Periksa Kembali',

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