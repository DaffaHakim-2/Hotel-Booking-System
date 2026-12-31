<script>
    document.querySelectorAll('.archive-facility-form').forEach((form) => {

        form.addEventListener('submit', function (event) {

            if (this.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();

            const currentForm = this;

            Swal.fire({
                title: 'Arsipkan Fasilitas?',
                text: 'Fasilitas yang diarsipkan tidak akan ditampilkan sebagai fasilitas aktif.',
                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'Ya, Arsipkan',
                cancelButtonText: 'Batal',

                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',

                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {
                    currentForm.dataset.confirmed = 'true';
                    currentForm.requestSubmit();
                }

            });

        });

    });
</script>