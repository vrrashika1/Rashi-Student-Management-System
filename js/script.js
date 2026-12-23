// Mobile sidebar drawer toggle for Rashi SMS (PHP Edition)
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const toggleBtn = document.getElementById('sidebarToggle');
  const closeBtn = document.getElementById('sidebarClose');

  const openSidebar = () => {
    sidebar?.classList.add('show');
    overlay?.classList.add('show');
  };

  const closeSidebar = () => {
    sidebar?.classList.remove('show');
    overlay?.classList.remove('show');
  };

  toggleBtn?.addEventListener('click', openSidebar);
  closeBtn?.addEventListener('click', closeSidebar);
  overlay?.addEventListener('click', closeSidebar);

  // Instant visual hint for phone prefix rule (server PHP still strictly validates on POST)
  const phoneInput = document.getElementById('phone');
  if (phoneInput) {
    phoneInput.addEventListener('input', () => {
      const value = phoneInput.value.replace(/[^0-9]/g, '').slice(0, 10);
      phoneInput.value = value;
      if (value.length > 0 && /^[0-5]/.test(value)) {
        phoneInput.classList.add('is-invalid');
      } else if (/^[6-9][0-9]{9}$/.test(value)) {
        phoneInput.classList.remove('is-invalid');
        phoneInput.classList.add('is-valid');
      } else {
        phoneInput.classList.remove('is-valid', 'is-invalid');
      }
    });
  }
});
