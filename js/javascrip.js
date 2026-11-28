const formulario = document.querySelector('[data-formulario]');
const senha = document.querySelector('#senha');
const confirmacao = document.querySelector('#confirmar-senha');
const mensagem = document.querySelector('[data-mensagem]');

if (new URLSearchParams(window.location.search).get('cadastro') === 'sucesso') {
  mensagem.dataset.estado = 'sucesso';
  mensagem.textContent = 'Conta criada. Entre com seu usuário e senha.';
}

document.querySelectorAll('[data-alternar-senha]').forEach((botao) => {
  botao.addEventListener('mousedown', (evento) => {
    evento.preventDefault();
  });
  botao.addEventListener('click', () => {
    const campo = document.getElementById(botao.dataset.alternarSenha);
    const visivel = campo.type === 'password';
    campo.type = visivel ? 'text' : 'password';
    botao.setAttribute('aria-pressed', String(visivel));
    botao.setAttribute('aria-label', visivel ? 'Ocultar senha' : 'Mostrar senha');
  });
});

function validarSenha() {
  const valor = senha.value;
  const regras = {
    tamanho: [...valor].length >= 8,
    maiuscula: /[A-Z]/.test(valor),
    minuscula: /[a-z]/.test(valor),
    numero: /[0-9]/.test(valor),
  };
  Object.entries(regras).forEach(([nome, valida]) => {
    const item = document.querySelector('[data-regra="' + nome + '"]');
    item.classList.toggle('atendida', valida);
    item.querySelector('[data-estado]').textContent = valida ? '✓' : '○';
  });
  const quantidade = Object.values(regras).filter(Boolean).length;
  document.querySelector('[data-resumo-senha]').textContent = quantidade + ' de 4 requisitos atendidos.';
  const longaDemais = new TextEncoder().encode(valor).length > 72;
  senha.setCustomValidity(longaDemais ? 'A senha é longa demais. Use menos caracteres.' : quantidade === 4 ? '' : 'Atenda aos requisitos indicados para a senha.');
}

function validarConfirmacao() {
  confirmacao.setCustomValidity(
    confirmacao.value !== senha.value ? 'As senhas precisam ser iguais.' : ''
  );
}

if (confirmacao) {
  senha.addEventListener('input', validarSenha);
  validarSenha();
  senha.addEventListener('input', validarConfirmacao);
  confirmacao.addEventListener('input', validarConfirmacao);
}

let enviando = false;
const botaoLogin = document.querySelector('.login-botao');

function atualizarBotaoLogin() {
  if (!botaoLogin) return;
  const nome = document.querySelector('#nome');
  const loginPreenchido = document.querySelector('#login').value.trim() !== '' && senha.value !== '';
  const cadastroPreenchido = !confirmacao || ((nome ? nome.value.trim() !== '' : true) && confirmacao.value !== '');
  const preenchido = loginPreenchido && cadastroPreenchido;
  botaoLogin.disabled = enviando || !preenchido;
  botaoLogin.classList.toggle('preenchido', preenchido);
}

formulario.addEventListener('input', atualizarBotaoLogin);
formulario.addEventListener('change', atualizarBotaoLogin);
window.addEventListener('pageshow', atualizarBotaoLogin);
document.addEventListener('animationstart', (evento) => {
  if (evento.animationName === 'autofill-detectado') atualizarBotaoLogin();
});
atualizarBotaoLogin();

formulario.addEventListener('submit', async (evento) => {
  evento.preventDefault();
  const botao = formulario.querySelector('button[type="submit"]');
  enviando = true;
  botao.disabled = true;
  mensagem.dataset.estado = 'carregando';
  mensagem.textContent = 'Aguarde…';

  try {
    const resposta = await fetch(formulario.action, {
      method: 'POST',
      body: new FormData(formulario),
    });
    const dados = await resposta.json();

    if (!resposta.ok) {
      throw new Error(dados.erro || 'Não foi possível concluir. Tente novamente.');
    }

    window.location.assign(dados.redirecionar);
  } catch (erro) {
    mensagem.dataset.estado = 'erro';
    mensagem.textContent = erro instanceof TypeError ? 'Falha de conexão. Tente novamente.' : erro.message;
  } finally {
    enviando = false;
    if (botaoLogin) atualizarBotaoLogin();
    else botao.disabled = false;
  }
});

formulario.addEventListener('input', () => {
  mensagem.textContent = '';
});
