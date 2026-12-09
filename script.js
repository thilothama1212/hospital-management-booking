document.addEventListener('DOMContentLoaded', () => {
  const localDateString = date => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
  const ageOk = value => {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
    if (!match) return false;
    const [, yearText, monthText, dayText] = match;
    const year = Number(yearText), month = Number(monthText), day = Number(dayText);
    const dob = new Date(year, month - 1, day);
    if (dob.getFullYear() !== year || dob.getMonth() !== month - 1 || dob.getDate() !== day) return false;
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    let age = today.getFullYear() - dob.getFullYear();
    const beforeBirthday = today.getMonth() < dob.getMonth() || (today.getMonth() === dob.getMonth() && today.getDate() < dob.getDate());
    if (beforeBirthday) age--;
    return dob <= today && age >= 18;
  };
  document.querySelectorAll('[data-adult-dob]').forEach(input => {
    const today = new Date(); input.max = localDateString(new Date(today.getFullYear() - 18, today.getMonth(), today.getDate()));
    input.addEventListener('change', () => input.setCustomValidity(ageOk(input.value) ? '' : 'You must be at least 18 and enter a valid date of birth.'));
  });
  document.querySelectorAll('[data-confirm-password]').forEach(input => {
    const form = input.form, password = form?.querySelector('[data-password]');
    const check = () => input.setCustomValidity(input.value === password?.value ? '' : 'Passwords do not match.');
    input.addEventListener('input', check); password?.addEventListener('input', check);
  });
  document.querySelectorAll('form[data-validate]').forEach(form => form.addEventListener('submit', event => {
    if (!form.checkValidity()) { event.preventDefault(); form.reportValidity(); }
  }));
  document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
  }));
});
