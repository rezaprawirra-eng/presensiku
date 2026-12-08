</main>
<dialog id="dlgLogout" class="dlg center">
  <form method="post" action="logout.php">
    <div class="dlg-icon red"><?= icon('out', 26) ?></div>
    <h3>Keluar dari Akun?</h3>
    <p class="muted">Sesi Anda akan diakhiri. Anda perlu masuk kembali untuk menggunakan aplikasi.</p>
    <button class="btn danger block" type="submit"><?= icon('out', 16) ?> Ya, Keluar</button>
    <button class="btn light block" type="button" data-close>Batal</button>
  </form>
</dialog>
<script src="app.js"></script>
<?= $js_tambahan ?? '' ?>
</body>
</html>
