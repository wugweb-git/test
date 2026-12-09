// Share: the native share sheet where the browser has one; otherwise copy the link and say so.
document.querySelectorAll('.share-native').forEach(function (b) {
  b.addEventListener('click', function () {
    var u = b.getAttribute('data-share-url') || location.href, t = b.getAttribute('data-share-title') || document.title;
    if (navigator.share) { navigator.share({ title: t, url: u }).catch(function () {}); return; }
    if (navigator.clipboard) navigator.clipboard.writeText(u).then(function () {
      var l = b.querySelector('span'); if (!l) return; l.textContent = 'Link copied';
      setTimeout(function () { l.textContent = 'Share'; }, 1500);
    }).catch(function () {});
  });
});
