<script>
// Personalizowany baner z linku „udostępnij" — np. index.php#u=Ania
// Źródło danych: location.hash (ta część URL NIE trafia na serwer).
// Ujście (sink): innerHTML -> XSS typu DOM-based, czysto po stronie klienta.
(function () {
  function render() {
    var el = document.getElementById('greet');
    if (!el) return;
    var raw = decodeURIComponent((location.hash || '').slice(1));
    if (raw.indexOf('u=') === 0) {
      el.innerHTML = 'Cześć, ' + raw.slice(2) + ' 👋';
      el.hidden = false;
    } else {
      el.hidden = true;
    }
  }
  render();
  window.addEventListener('hashchange', render);
})();
</script>
</body>
</html>
