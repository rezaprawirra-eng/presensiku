// JavaScript khusus halaman login
var teksLabel = {
  siswa: 'NIS / Username Siswa',
  guru: 'NIP / Username Guru',
  admin: 'NIP / Username Admin'
};
var catatan = document.getElementById('catatan');

// Ganti label saat tab peran diklik
document.querySelectorAll('input[name=role]').forEach(function (r) {
  r.addEventListener('change', function () {
    document.getElementById('labelKode').textContent = teksLabel[r.value];
  });
});

// Tampilkan / sembunyikan kata sandi
document.getElementById('tombolMata').addEventListener('click', function () {
  var isi = document.getElementById('password');
  isi.type = isi.type === 'password' ? 'text' : 'password';
  this.classList.toggle('shown');
});

// Validasi sebelum dikirim
document.getElementById('formLogin').addEventListener('submit', function (e) {
  if (this.kode.value.trim() === '' || this.password.value === '') {
    e.preventDefault();
    catatan.textContent = 'NIS/NIP/Username dan kata sandi wajib diisi.';
    catatan.style.display = 'block';
  }
});

// Pesan jika login gagal (dikirim dari auth.php)
var url = new URLSearchParams(location.search);
if (url.get('role') && teksLabel[url.get('role')]) {
  var pilihan = document.getElementById('r-' + url.get('role'));
  pilihan.checked = true;
  document.getElementById('labelKode').textContent = teksLabel[url.get('role')];
}
if (url.get('gagal')) {
  catatan.textContent = 'Identitas atau kata sandi salah, atau akun tidak aktif.';
  catatan.style.display = 'block';
}
