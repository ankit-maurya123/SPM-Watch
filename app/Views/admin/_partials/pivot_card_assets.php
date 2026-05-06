<style>
  /* ---- Pivot card state-driven styling ---- */
  .pivot-card { background: rgba(255, 255, 255, 0.02); }
  .pivot-card[data-state="primary"],
  .pivot-card[data-state="copy"]    { background: rgba(16, 185, 129, 0.04); }
  .pivot-card                       { box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.10); }
  .pivot-card[data-state="primary"] { box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.40); }
  .pivot-card[data-state="copy"]    { box-shadow: inset 0 0 0 1px rgba(56, 189, 248, 0.40); }

  /* Hide both badges by default; show the matching one based on state */
  .pivot-card [data-badge]                                  { display: none; }
  .pivot-card[data-state="primary"] [data-badge="primary"]  { display: inline-flex; }
  .pivot-card[data-state="copy"]    [data-badge="copy"]     { display: inline-flex; }

  /* Show only the appropriate form */
  .pivot-card form[data-pivot-form]                                  { display: none; }
  .pivot-card[data-state="none"]    form[data-pivot-action="add"]    { display: block; }
  .pivot-card[data-state="primary"] form[data-pivot-action="remove"] { display: block; }
  .pivot-card[data-state="copy"]    form[data-pivot-action="remove"] { display: block; }

  /* Toast */
  #pivotToast { transition: opacity .2s, transform .2s; }
  #pivotToast.show { opacity: 1; transform: translateY(0); }
  #pivotToast       { opacity: 0; transform: translateY(8px); pointer-events: none; }
</style>

<div id="pivotToast"
     class="fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-full bg-emerald-600 text-white text-xs font-bold tracking-[0.18em] uppercase shadow-xl shadow-emerald-600/40 ring-1 ring-emerald-400/40">
  Saved
</div>

<script>
(function () {
  var CSRF_NAME = 'csrf_test_name';
  var toast = document.getElementById('pivotToast');
  var toastTimer = null;

  function showToast(text, isError) {
    if (!toast) return;
    toast.textContent = text;
    toast.classList.toggle('bg-rose-600', !!isError);
    toast.classList.toggle('shadow-rose-600/40', !!isError);
    toast.classList.toggle('ring-rose-400/40', !!isError);
    toast.classList.toggle('bg-emerald-600', !isError);
    toast.classList.toggle('shadow-emerald-600/40', !isError);
    toast.classList.toggle('ring-emerald-400/40', !isError);
    toast.classList.add('show');
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 1800);
  }

  function updateAllCsrf(newHash) {
    if (!newHash) return;
    document.querySelectorAll('input[name="' + CSRF_NAME + '"]').forEach(function (el) {
      el.value = newHash;
    });
  }

  document.addEventListener('submit', function (e) {
    var form = e.target.closest('form[data-pivot-form]');
    if (!form) return;
    e.preventDefault();

    var card    = form.closest('.pivot-card');
    var btn     = form.querySelector('button[type="submit"]');
    var pendOn  = form.querySelectorAll('[data-pending-show]');
    var pendOff = form.querySelectorAll('[data-pending-hide]');

    if (btn) btn.disabled = true;
    pendOn.forEach(function (el) { el.classList.remove('hidden'); });
    pendOff.forEach(function (el) { el.classList.add('hidden'); });

    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      credentials: 'same-origin'
    })
    .then(function (res) {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      return res.json();
    })
    .then(function (data) {
      if (!data || !data.success) throw new Error('save failed');
      updateAllCsrf(data.csrfHash);
      if (card) card.setAttribute('data-state', data.state || 'none');
      showToast(data.action === 'add' ? 'Added' : 'Removed', false);
    })
    .catch(function (err) {
      console.error('[pivot] save failed', err);
      showToast('Save failed', true);
    })
    .finally(function () {
      if (btn) btn.disabled = false;
      pendOn.forEach(function (el) { el.classList.add('hidden'); });
      pendOff.forEach(function (el) { el.classList.remove('hidden'); });
    });
  });
})();
</script>
