@extends('voyager::auth.master')

@section('title', 'Login')

@section('pre_css')
<style>
  body.login {
    background-image: url('https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?auto=format&fit=crop&w=1920&q=80') !important;
    background-size: cover !important;
    background-position: center center !important;
    background-repeat: no-repeat !important;
  }

  body.login .logo-title-container {
    display: none !important;
  }

  body.login .login-sidebar {
    background: linear-gradient(155deg, #0f1723 0%, #182536 45%, #1f3146 100%) !important;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    box-shadow: inset 0 0 120px rgba(0, 0, 0, 0.28);
  }

  body.login .container-fluid,
  body.login .container-fluid > .row,
  body.login .container-fluid > .row > div {
    min-height: 100vh;
  }

  .login-container {
    width: 100%;
    max-width: 520px;
    margin: 0 auto;
    transform: translateY(-140px);
  }

  .login-container .helper-text {
    color: #c5d0dc;
    margin-bottom: 16px;
  }

  .login-container .form-group-default {
    background: rgba(255, 255, 255, 0.06) !important;
    border-color: rgba(203, 219, 235, 0.35) !important;
  }

  .login-container .form-group-default label {
    color: #c2cfdd !important;
  }

  .login-container .form-group-default .form-control {
    color: #eef4fb !important;
    background: transparent !important;
  }

  .login-container .form-group-default .form-control::placeholder {
    color: #aebccd !important;
  }

  .login-container .brand-svg {
    text-align: center;
    margin: 0 auto 16px;
  }

  .login-container .brand-svg svg {
    width: 100%;
    max-width: 484px;
    height: auto;
    display: inline-block;
  }

  .login-container .alert.alert-red {
    margin-top: 14px;
    display: none;
  }

  .login-container .alert.alert-red.visible {
    display: block;
  }

  .login-container .login-button {
    border: 0;
    color: #fff;
    background: linear-gradient(135deg, #2b8be6 0%, #236db3 100%) !important;
    display: block;
    width: 100%;
    float: none;
  }

  .login-container .auth-link {
    margin-top: 14px;
    text-align: center;
    color: #c2cfdd;
    font-size: 13px;
    display: block;
    clear: both;
  }

  .login-container .auth-link a {
    color: #22A7F0;
    text-decoration: none;
    font-weight: 600;
  }

  .login-container .auth-link a:hover {
    text-decoration: underline;
  }
</style>
@endsection

@section('content')
<div class="login-container">
  <div class="brand-svg" aria-hidden="true">
    <svg width="680" height="260" viewBox="0 0 680 260" xmlns="http://www.w3.org/2000/svg">
        <title>seu imovel.com</title>
        <desc>Logotipo com ícone de casa em contorno azul claro e pingo amarelo, texto "seu imovel" em vermelho claro e ".com" em amarelo, ambos com contorno branco</desc>
        <g transform="translate(240,60)">
            <path d="M50 10 L95 45 L95 100 L65 100 L65 70 L35 70 L35 100 L5 100 L5 45 Z" fill="none" stroke="#64B5F6" stroke-width="6" stroke-linejoin="round" stroke-linecap="round"/>
            <circle cx="50" cy="52" r="7" fill="#FFD600"/>
        </g>
        <text x="340" y="150" font-family="Arial, sans-serif" font-size="40" font-weight="500" fill="#EF5350" stroke="#FFFFFF" stroke-width="2" paint-order="stroke fill" text-anchor="middle">seu imovel<tspan fill="#FFD600">.com</tspan></text>
        <text x="340" y="185" font-family="Arial, sans-serif" font-size="15" fill="#fafafa" text-anchor="middle" letter-spacing="3">SISTEMA IMOBILIÁRIO</text>
    </svg>
  </div>

  <p class="helper-text">Use seu e-mail e senha para entrar.</p>

  <form id="loginForm" novalidate>
    <div class="form-group form-group-default" id="emailGroup">
      <label>Email</label>
      <div class="controls">
        <input id="email" type="email" class="form-control" placeholder="Email" required>
      </div>
    </div>

    <div class="form-group form-group-default" id="passwordGroup">
      <label>Senha</label>
      <div class="controls">
        <input id="password" type="password" class="form-control" placeholder="Senha" required>
      </div>
    </div>

    <button class="btn btn-block login-button" type="submit">
      <span class="signingin hidden"><span class="voyager-refresh"></span> Entrando...</span>
      <span class="signin">Entrar</span>
    </button>

    <p class="auth-link">Nao tem cadastro? <a href="/register">Criar conta</a></p>

    <div id="alert" class="alert alert-red"></div>
  </form>
</div>
@endsection

@section('post_js')
<script>
document.getElementById('loginForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const submitBtn = document.querySelector('#loginForm button[type="submit"]');
  const email = document.getElementById('email').value;
  const password = document.getElementById('password').value;

  const alertEl = document.getElementById('alert');
  alertEl.classList.remove('visible');
  alertEl.textContent = '';

  submitBtn.querySelector('.signingin').classList.remove('hidden');
  submitBtn.querySelector('.signin').classList.add('hidden');

  try{
    const res = await fetch('/api/auth/login', {
      method: 'POST', headers: {'Content-Type':'application/json'},
      body: JSON.stringify({email, password})
    });

    const text = await res.text();
    let data = null;
    try {
      data = text ? JSON.parse(text) : {};
    } catch(e) {
      throw new Error('Resposta inválida do servidor: ' + text);
    }

    if(!res.ok){ throw new Error(data.message || data.error || 'Erro'); }
    // save token and redirect
    localStorage.setItem('api_token', data.token);
    window.location.href = '/dashboard';
  } catch(err){
    submitBtn.querySelector('.signingin').classList.add('hidden');
    submitBtn.querySelector('.signin').classList.remove('hidden');
    alertEl.textContent = err.message;
    alertEl.classList.add('visible');
  }
});

const email = document.getElementById('email');
const password = document.getElementById('password');
const emailGroup = document.getElementById('emailGroup');
const passwordGroup = document.getElementById('passwordGroup');

emailGroup.classList.add('focused');
email.addEventListener('focusin', function(){ emailGroup.classList.add('focused'); });
email.addEventListener('focusout', function(){ emailGroup.classList.remove('focused'); });
password.addEventListener('focusin', function(){ passwordGroup.classList.add('focused'); });
password.addEventListener('focusout', function(){ passwordGroup.classList.remove('focused'); });
</script>
@endsection
