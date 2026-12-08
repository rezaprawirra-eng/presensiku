// JavaScript dialog (pop-up) untuk halaman setelah login
document.addEventListener('click', function (e) {
  var tombol = e.target.closest('[data-open]');
  if (tombol) {
    var dlg = document.getElementById(tombol.dataset.open);
    var form = dlg.querySelector('form');
    if (form) {
      form.reset();
      if (form.elements['id']) form.elements['id'].value = '';
      // data-f-nama="..." mengisi input bernama "nama", dst.
      Object.keys(tombol.dataset).forEach(function (k) {
        if (k.length > 1 && k[0] === 'f' && k[1] === k[1].toUpperCase()) {
          var nama = k[1].toLowerCase() + k.slice(2);
          if (form.elements[nama]) form.elements[nama].value = tombol.dataset[k];
        }
      });
    }
    var judul = dlg.querySelector('[data-title]');
    if (judul) judul.textContent = tombol.dataset.title || '';
    dlg.showModal();
  }
  if (e.target.closest('[data-close]')) e.target.closest('dialog').close();
  if (e.target.tagName === 'DIALOG') e.target.close();
});
