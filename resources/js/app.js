// Kikonews front-end interactions
const menuBtn = document.getElementById('menu-btn');
const nav = document.getElementById('main-nav');
if (menuBtn && nav) {
  menuBtn.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
    nav.classList.remove('open');
    menuBtn.setAttribute('aria-expanded', 'false');
  }));
}
// Dismiss toast notifications
const toast = document.querySelector('.toast');
if (toast) setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity .4s'; setTimeout(() => toast.remove(), 450); }, 6000);
// Admin: confirm destructive actions
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('submit', e => { if (!confirm(el.dataset.confirm || 'Are you sure?')) e.preventDefault(); });
  el.addEventListener('click', e => { if (el.tagName === 'BUTTON' && !confirm(el.dataset.confirm || 'Are you sure?')) e.preventDefault(); });
});
