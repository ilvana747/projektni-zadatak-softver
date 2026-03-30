// =============================================
//  Evidencija Učenika – app.js
//  - Bootstrap form validation
//  - Confirm delete modal
//  - Live search debounce
//  - Auto-dismiss alerts
// =============================================

document.addEventListener('DOMContentLoaded', () => {

  // ------------------------------------------
  // 1. Bootstrap HTML5 form validation
  // ------------------------------------------
  const forms = document.querySelectorAll('#studentForm, #courseForm');
  forms.forEach(form => {
    form.addEventListener('submit', e => {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    });

    // JMBG – dozvoli samo cifre
    const jmbgInput = form.querySelector('input[name="jmbg"]');
    if (jmbgInput) {
      jmbgInput.addEventListener('input', () => {
        jmbgInput.value = jmbgInput.value.replace(/\D/g, '').slice(0, 13);
      });
    }
  });

  // ------------------------------------------
  // 2. Confirm delete modal
  // ------------------------------------------
  // Inject modal into DOM once
  if (!document.getElementById('confirmDeleteModal')) {
    document.body.insertAdjacentHTML('beforeend', `
      <div class="modal fade modal-custom" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">
                <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                Potvrda brisanja
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <p class="mb-0">Jesi li siguran/na da želiš obrisati
                <strong id="deleteTargetName"></strong>?
              </p>
              <p class="text-muted small mt-2 mb-0">Ova akcija se ne može poništiti.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                <i class="bi bi-x-lg me-1"></i> Odustani
              </button>
              <a id="confirmDeleteBtn" href="#" class="btn btn-danger-custom">
                <i class="bi bi-trash me-1"></i> Obriši
              </a>
            </div>
          </div>
        </div>
      </div>
    `);
  }

  const deleteModal   = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
  const deleteName    = document.getElementById('deleteTargetName');
  const deleteConfirm = document.getElementById('confirmDeleteBtn');

  document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-delete');
    if (!btn) return;
    e.preventDefault();
    deleteName.textContent    = btn.dataset.name || 'ovaj zapis';
    deleteConfirm.href        = btn.dataset.url;
    deleteModal.show();
  });

  // ------------------------------------------
  // 3. Auto-dismiss success alerts after 4s
  // ------------------------------------------
  document.querySelectorAll('.alert-success-custom').forEach(alert => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }, 4000);
  });

  // ------------------------------------------
  // 4. Search debounce (300ms)
  // ------------------------------------------
  const searchInput = document.querySelector('input[name="search"]');
  if (searchInput) {
    let timer;
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => {
        // only auto-submit if 3+ chars or empty (clear)
        if (searchInput.value.length >= 3 || searchInput.value.length === 0) {
          searchInput.closest('form').submit();
        }
      }, 300);
    });
  }

});
