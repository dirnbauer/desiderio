// The native pattern and the server also check the name without JavaScript.
for (const form of document.querySelectorAll('form[data-d-member-delete]')) {
  const panel = form.closest('details');
  const input = form.querySelector('#femanager-delete-confirmation');
  const name = form.querySelector('#femanager-delete-username');
  const error = form.querySelector('#femanager-delete-error');
  const copy = form.querySelector('[data-delete-copy]');
  const status = form.querySelector('[role="status"]');
  const submit = form.querySelector('button[type="submit"]');

  function update() {
    submit.disabled = !input.value || input.value !== name.textContent;
    const mismatch = submit.disabled && input.value !== '' && !name.textContent.startsWith(input.value);
    error.hidden = !mismatch;
    input.setAttribute('aria-invalid', String(mismatch));
  }

  function clear() {
    input.value = '';
    status.textContent = '';
    update();
  }

  copy.hidden = false;
  copy.querySelector('button').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(name.textContent);
      status.textContent = status.dataset.copied;
      input.focus();
    } catch {
      const selection = window.getSelection();
      selection.selectAllChildren(name);
      status.textContent = status.dataset.selected;
    }
  });
  input.addEventListener('input', update);
  panel.addEventListener('toggle', () => { if (!panel.open) clear(); });
  window.addEventListener('pageshow', clear);
  clear();
}
