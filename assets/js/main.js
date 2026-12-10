document.addEventListener('DOMContentLoaded', function () {
  var t = document.querySelector('input[name="ref"][maxlength="19"]');
  if (t) {
    t.addEventListener('input', function () {
      var v = this.value.replace(/\D/g, '').slice(0, 16);
      this.value = v.replace(/(.{4})/g, '$1 ').trim();
    });
  }
  document.querySelectorAll('input[type="number"]').forEach(function (n) {
    n.addEventListener('change', function () {
      var mx = parseInt(n.getAttribute('max') || '999', 10);
      var v = parseInt(n.value, 10);
      if (isNaN(v) || v < 1) { n.value = 1; }
      else if (v > mx) { n.value = mx; }
    });
  });
});