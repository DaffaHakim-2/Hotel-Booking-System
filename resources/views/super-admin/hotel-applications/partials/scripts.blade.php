<script>

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-confirm-action').forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const result = await window.Swal.fire({
                title: form.dataset.title,
                text: form.dataset.text,
                icon: form.dataset.icon,

                showCancelButton: true,
                reverseButtons: true,

                confirmButtonText: form.dataset.confirmText,
                cancelButtonText: 'Batal',

                confirmButtonColor: form.dataset.confirmColor,
                cancelButtonColor: '#6c757d',

                buttonsStyling: true,
                focusCancel: true,

                customClass: {
                    popup: 'hotel-swal-popup',
                    title: 'hotel-swal-title',
                    confirmButton: 'hotel-swal-button',
                    cancelButton: 'hotel-swal-button'
                }
            });

            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});

function copyTemporaryPassword() {
    const passwordInput = document.getElementById('temporaryPassword');

    if (!passwordInput) return;

    navigator.clipboard.writeText(passwordInput.value)
        .then(() => {
            alert('Password sementara berhasil disalin.');
        })
        .catch(() => {
            passwordInput.select();
            document.execCommand('copy');
            alert('Password sementara berhasil disalin.');
        });
}

</script>