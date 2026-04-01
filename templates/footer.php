</div> <!-- .container -->
</div> <!-- .content-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Logout Confirmation with Shopline Blue
    document.body.addEventListener('click', function(e) {
        if (e.target.matches('.logout-btn') || e.target.closest('.logout-btn')) {
            e.preventDefault();
            const url = e.target.closest('a').href;
            Swal.fire({
                title: 'Sign out?',
                text: "Are you sure you want to log out of Shopline?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#007AFF',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sign out'
            }).then((res) => { if (res.isConfirmed) window.location.href = url; });
        }
    });

    // Add to Cart Logic (Same logic, updated CSS selectors)
    const forms = document.querySelectorAll('.add-to-cart-form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = form.querySelector('button');
            const txt = btn.querySelector('.btn-text');
            const spin = btn.querySelector('.spinner-border');

            txt.classList.add('d-none');
            spin.classList.remove('d-none');
            btn.disabled = true;

            fetch('../public/add_to_cart_handler.php', { method: 'POST', body: new FormData(form) })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.cart-count-badge').forEach(el => {
                        el.textContent = data.cart_count;
                        data.cart_count > 0 ? el.classList.remove('d-none') : el.classList.add('d-none');
                    });
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'danger');
                }
            })
            .finally(() => {
                setTimeout(() => {
                    txt.classList.remove('d-none');
                    spin.classList.add('d-none');
                    btn.disabled = false;
                }, 400);
            });
        });
    });

    function showToast(msg, type) {
        const id = 't-' + Date.now();
        const html = `<div id="${id}" class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert"><div class="d-flex"><div class="toast-body">${msg}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>`;
        document.querySelector('.toast-container').insertAdjacentHTML('beforeend', html);
        const tEl = document.getElementById(id);
        new bootstrap.Toast(tEl, { delay: 3000 }).show();
        tEl.addEventListener('hidden.bs.toast', () => tEl.remove());
    }
});
</script>
</body>
</html>