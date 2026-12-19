<?php
/**
 * Layout Footer — SIMASET.
 *
 * Merender footer minimalis, penampung flash message (untuk SweetAlert2),
 * Bootstrap 5 Bundle JS, SweetAlert2 v11, serta skrip interaksi progresif `app.js`.
 */

$flashMessage = $inlineAlert ?? Flash::get();
?>
        </main>

        <footer class="app-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; <?= date('Y') ?> <strong class="text-dark">SIMASET</strong> &middot; Sistem Manajemen Multi-Tabel Sederhana</span>
            <span>Skema Sertifikasi BNSP Pemrogram Muda &middot; PHP Native &amp; MySQL PDO</span>
        </footer>
    </div>
</div>

<?php if ($flashMessage !== null): ?>
<div id="simaset-flash-data"
     data-type="<?= e($flashMessage['type']) ?>"
     data-title="<?= e($flashMessage['title']) ?>"
     data-message="<?= e($flashMessage['message']) ?>"
     hidden></div>
<?php endif; ?>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 v11 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Custom SIMASET Progressive Scripts -->
<script src="assets/js/app.js"></script>
</body>
</html>
