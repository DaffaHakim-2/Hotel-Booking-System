{{-- Konfirmasi pengarsipan tipe kamar --}}
<script>
    document.querySelectorAll('.archive-form').forEach(form => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'Arsipkan Tipe Kamar?',
                text: 'Tipe kamar akan diarsipkan dan tidak ditampilkan lagi dalam daftar aktif.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Arsipkan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });
    });
</script>