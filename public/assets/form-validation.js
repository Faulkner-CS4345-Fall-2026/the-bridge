// Friendly client-side checks. The server validates again, so this is only a convenience.
(function () {
  var form = document.querySelector('form.form');
  if (!form) return;

  function message(field) {
    var v = field.value.trim();
    if (field.required && v === '') return 'This field is required.';
    if (field.type === 'email' && v !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter a valid email address.';
    if (field.name === 'title' && v.length < 5) return 'Use at least 5 characters.';
    if (field.name === 'description' && v.length < 20) return 'Use at least 20 characters.';
    if (field.name === 'applicant_name' && v.length < 2) return 'Use at least 2 characters.';
    if (field.name === 'deadline' && v !== '' && v < new Date().toISOString().slice(0, 10)) return 'The date cannot be in the past.';
    return '';
  }

  function show(field, text) {
    var id = field.id + '-error';
    var old = document.getElementById(id);
    if (old) old.remove();
    field.removeAttribute('aria-invalid');
    field.removeAttribute('aria-describedby');
    if (!text) return;
    var p = document.createElement('p');
    p.className = 'field-error';
    p.id = id;
    p.textContent = text;
    field.setAttribute('aria-invalid', 'true');
    field.setAttribute('aria-describedby', id);
    field.insertAdjacentElement('afterend', p);
  }

  var fields = form.querySelectorAll('input:not([type=hidden]), select, textarea');
  fields.forEach(function (f) {
    f.addEventListener('blur', function () { show(f, message(f)); });
  });

  form.addEventListener('submit', function (e) {
    var first = null;
    fields.forEach(function (f) {
      var m = message(f);
      show(f, m);
      if (m && !first) first = f;
    });
    if (first) {
      e.preventDefault();
      first.focus();
    }
  });
})();
