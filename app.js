document.addEventListener('DOMContentLoaded', () => {
  // mobile navigation
  const toggle = document.querySelector('.menu-toggle'), nav = document.getElementById('nav');
  if (toggle && nav) toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });
  // confirmation before destructive actions: <form data-confirm="Are you sure?">
  document.querySelectorAll('form[data-confirm]').forEach(f =>
    f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));
  // show / hide password
  document.querySelectorAll('[data-reveal]').forEach(b => b.addEventListener('click', () => {
    const i = document.getElementById(b.dataset.reveal);
    i.type = i.type === 'password' ? 'text' : 'password';
    b.textContent = i.type === 'password' ? 'Show' : 'Hide';
  }));
  // fade out success messages
  document.querySelectorAll('.alert-success').forEach(a => setTimeout(() => a.classList.add('gone'), 5000));
});
