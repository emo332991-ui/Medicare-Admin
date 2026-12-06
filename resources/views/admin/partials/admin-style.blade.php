{{--
  admin-style.blade.php
  ─────────────────────
  Page-level script included by admin views.
  - closeDelModal() used by any page with a delete modal.
  - Del-modal backdrop dismiss.
--}}
<script>
function closeDelModal() {
  var overlay = document.getElementById('delOverlay');
  if (overlay) overlay.classList.remove('active');
}
document.addEventListener('DOMContentLoaded', function () {
  var overlay = document.getElementById('delOverlay');
  if (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === this) closeDelModal();
    });
  }
});
</script>
