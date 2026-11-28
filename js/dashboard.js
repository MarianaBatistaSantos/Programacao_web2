const usuarioMenu = document.querySelector('.usuario-menu');
const botaoUsuario = document.querySelector('[data-usuario-abrir]');
const dropdownUsuario = document.querySelector('#usuario-dropdown');

function definirMenuUsuario(aberto) {
  if (!botaoUsuario || !dropdownUsuario) return;
  dropdownUsuario.hidden = !aberto;
  botaoUsuario.setAttribute('aria-expanded', String(aberto));
}

if (botaoUsuario) {
  botaoUsuario.addEventListener('click', () => {
    definirMenuUsuario(dropdownUsuario.hidden);
  });
}

document.addEventListener('click', (evento) => {
  if (usuarioMenu && !usuarioMenu.contains(evento.target)) {
    definirMenuUsuario(false);
  }
});

document.addEventListener('keydown', (evento) => {
  if (evento.key === 'Escape' && dropdownUsuario && !dropdownUsuario.hidden) {
    definirMenuUsuario(false);
    if (botaoUsuario) botaoUsuario.focus();
  }
});
