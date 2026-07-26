    </div><!-- /.admin-content -->
  </div><!-- /.admin-main -->
</div><!-- /.admin-layout -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ duration: 500, once: true });

function toggleTheme() {
  var h = document.documentElement;
  var t = h.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  h.setAttribute('data-theme', t);
  localStorage.setItem('biocarry_theme', t);
}

// Auto-logout après 10 min d'inactivité
let inactivityTimer;
function resetTimer() {
  clearTimeout(inactivityTimer);
  inactivityTimer = setTimeout(() => {
    window.location.href = '/admin/logout.php?timeout=1';
  }, 10 * 60 * 1000);
}
['mousemove','keypress','click','scroll'].forEach(e => document.addEventListener(e, resetTimer));
resetTimer();

// Polling nouvelles commandes (toutes les 30s)
setInterval(async () => {
  try {
    const r = await fetch('/api/admin/new_orders_count.php');
    const d = await r.json();
    if (d.count > 0) {
      const b = document.querySelector('.new-orders-badge');
      if (b) b.textContent = d.count;
    }
  } catch(e) {}
}, 30000);
</script>
</body>
</html>
