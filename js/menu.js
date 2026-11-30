const usuarioMenu = document.querySelector('.usuario-menu');
const botaoUsuario = document.querySelector('[data-usuario-abrir]');
const dropdownUsuario = document.querySelector('#usuario-dropdown');
const selectsCustomizados = new Map();

function criarElemento(tag, classe, texto) {
  const elemento = document.createElement(tag);
  if (classe) elemento.className = classe;
  if (texto !== undefined) elemento.textContent = texto;
  return elemento;
}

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

function fecharTodosSelects(exceto = null) {
  selectsCustomizados.forEach((instancia) => {
    if (instancia !== exceto) {
      instancia.wrapper.classList.remove('aberto');
      instancia.lista.hidden = true;
      instancia.botao.setAttribute('aria-expanded', 'false');
    }
  });
}

function sincronizarSelect(select) {
  const instancia = selectsCustomizados.get(select);
  if (!instancia) return;

  const { botao, rotulo, lista } = instancia;

  const criarOpcaoBotao = (opcao) => {
    const ativo = select.value === opcao.value;
    const item = criarElemento('button', ativo ? 'select-opcao ativo' : 'select-opcao');
    item.type = 'button';
    item.setAttribute('role', 'option');
    item.setAttribute('aria-selected', String(ativo));
    item.append(criarElemento('span', '', opcao.textContent));
    if (ativo) {
      item.append(criarElemento('i', 'bi bi-check2'));
    }
    item.addEventListener('click', () => {
      select.value = opcao.value;
      sincronizarSelect(select);
      fecharTodosSelects();
      select.dispatchEvent(new Event('change', { bubbles: true }));
    });
    return item;
  };

  const itens = [...select.options]
    .filter((op) => op.value !== '')
    .map(criarOpcaoBotao);

  lista.replaceChildren(...itens);
  const selecionada = select.selectedOptions[0];
  const ehPlaceholder = !selecionada || selecionada.value === '';
  rotulo.textContent = selecionada ? selecionada.textContent : 'Selecione';
  botao.classList.toggle('placeholder', ehPlaceholder);
}

function inicializarSelectCustomizado(select) {
  if (!select || selectsCustomizados.has(select)) return;

  const wrapper = criarElemento('div', 'select-custom');
  select.parentNode.insertBefore(wrapper, select);
  select.classList.add('select-nativo');
  select.tabIndex = -1;
  wrapper.append(select);

  const botao = criarElemento('button', 'select-botao');
  botao.type = 'button';
  botao.setAttribute('aria-haspopup', 'listbox');
  botao.setAttribute('aria-expanded', 'false');

  const rotulo = criarElemento('span', 'select-rotulo');
  const seta = criarElemento('i', 'bi bi-chevron-down select-seta');
  seta.setAttribute('aria-hidden', 'true');
  botao.append(rotulo, seta);

  const lista = criarElemento('div', 'select-lista');
  lista.setAttribute('role', 'listbox');
  lista.hidden = true;

  const labelAssociada = select.id ? document.querySelector(`label[for="${select.id}"]`) : null;
  if (labelAssociada) {
    labelAssociada.addEventListener('click', (evento) => {
      evento.preventDefault();
      botao.focus();
      botao.click();
    });
  }

  const instancia = { wrapper, botao, rotulo, lista };
  selectsCustomizados.set(select, instancia);

  botao.addEventListener('click', () => {
    const abrir = lista.hidden;
    fecharTodosSelects(instancia);
    wrapper.classList.toggle('aberto', abrir);
    lista.hidden = !abrir;
    botao.setAttribute('aria-expanded', String(abrir));
  });

  wrapper.append(botao, lista);
  sincronizarSelect(select);
}

document.addEventListener('click', (evento) => {
  if (usuarioMenu && !usuarioMenu.contains(evento.target)) {
    definirMenuUsuario(false);
  }
  const clicouEmSelect = [...selectsCustomizados.values()].some(({ wrapper }) =>
    wrapper.contains(evento.target)
  );
  if (!clicouEmSelect) {
    fecharTodosSelects();
  }
});

document.addEventListener('keydown', (evento) => {
  if (evento.key === 'Escape') {
    fecharTodosSelects();
    if (dropdownUsuario && !dropdownUsuario.hidden) {
      definirMenuUsuario(false);
      if (botaoUsuario) botaoUsuario.focus();
    }
  }
});
