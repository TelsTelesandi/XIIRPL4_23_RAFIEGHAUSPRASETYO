<?php
// Reusable logout confirmation modal + script
// Form posts to absolute path to ensure consistent behavior across pages
?>
<!-- Logout Confirmation Modal (shared) -->
<form id="logoutFormModal" action="/desasumber/pages/logout.php" method="post">
    <div class="modal fade" id="confirmLogoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin logout sekarang?</p>
                    <input type="hidden" name="confirm" value="yes">
                    <input type="hidden" name="back" id="logoutFormBack" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Logout</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // find logout links anywhere on the page
        const logoutSelector = 'a[href*="logout.php"]';
        const logoutLinks = Array.from(document.querySelectorAll(logoutSelector));
        const modalEl = document.getElementById('confirmLogoutModal');
        if (!modalEl || logoutLinks.length === 0) return;
        const bsModal = new bootstrap.Modal(modalEl, { backdrop: 'static' });

        logoutLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                // preserve middle-click / ctrl/meta behavior
                if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey) return;
                e.preventDefault();
                const backInput = document.getElementById('logoutFormBack');
                if (backInput) backInput.value = window.location.href;
                bsModal.show();
            });
        });
    });
</script>