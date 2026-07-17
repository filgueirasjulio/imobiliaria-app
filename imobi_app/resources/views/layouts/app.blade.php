<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Imobiliária Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      :root{
        --soft-bg: #f7fafc;
        --primary: #6aa0a3; /* muted teal */
        --accent: #f6d6c8; /* soft peach */
      }
      body{ background-color: var(--soft-bg); }
      .brand{ color: var(--primary); font-weight:700; display:flex; align-items:center; }
      .brand svg{ width: 195px; max-width: 100%; height: auto; display:block; }
      .navbar .navbar-nav{ align-items:center; }
      .card-soft{ background: linear-gradient(180deg, #ffffff 0%, #fbfbfb 100%); border: none; box-shadow: 0 6px 18px rgba(41,50,60,0.06); }
      .btn-primary{ background-color: var(--primary); border-color: var(--primary); }
      .muted{ color:#7b8a8a }
      .auth-user-menu{ display:flex; align-items:center; position:relative; }
      .auth-user-menu .dropdown-menu{ display:block !important; opacity:0; visibility:hidden; transform:translateY(-6px); margin-top:13px; left:auto; right:-8px; position:absolute; z-index:1050; pointer-events:none; transition:opacity .7s ease, transform .7s ease, visibility .7s ease; }
      .auth-user-menu.is-open .dropdown-menu{ opacity:1; visibility:visible; transform:translateY(0); pointer-events:auto; }
      .auth-user-toggle{ display:inline-flex !important; align-items:center; justify-content:flex-end; gap:10px; color:#324b4d; text-decoration:none; padding:4px 8px; border-radius:999px; line-height:1; border:0; background:transparent; appearance:none; white-space:nowrap; flex-wrap:nowrap; vertical-align:middle; cursor:pointer; min-height:36px; }
      .auth-user-toggle > *{ flex-shrink:0; }
      .auth-user-toggle:hover{ color:#243839; text-decoration:none; }
      .auth-user-name{ display:block; font-weight:600; font-size:14px; line-height:36px; max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
      .avatar-wrap{ position:relative; display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; flex:0 0 36px; align-self:center; }
      .avatar-circle{ width:36px; height:36px; border-radius:50%; background:#dbe8e9; border:1px solid #c7d8d9; display:flex; align-items:center; justify-content:center; color:#3c5c5f; }
      .avatar-chevron{ position:absolute; right:-3px; bottom:-3px; width:14px; height:14px; border-radius:50%; background:#ffffff; border:1px solid #d4dfe0; display:flex; align-items:center; justify-content:center; color:#6f8587; pointer-events:none; }
      .avatar-chevron svg{ display:block; }
      @media (max-width: 576px){
        .auth-user-name{ max-width:120px; }
      }
    </style>
    @stack('head')
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container d-flex align-items-center">
        <a class="navbar-brand brand" href="/" aria-label="seu imovel.com">
          <svg width="800" height="3000" viewBox="0 0 680 260" xmlns="http://www.w3.org/2000/svg" role="img">
            <title>seu imovel.com</title>
            <g transform="translate(240,60)">
              <path d="M50 10 L95 45 L95 100 L65 100 L65 70 L35 70 L35 100 L5 100 L5 45 Z" fill="none" stroke="#1E3A5F" stroke-width="6" stroke-linejoin="round" stroke-linecap="round"/>
              <circle cx="50" cy="52" r="7" fill="#C9A24B"/>
            </g>
            <text x="340" y="150" font-family="Arial, sans-serif" font-size="40" font-weight="500" fill="#A0A5AC" text-anchor="middle">seu imovel<tspan fill="#C9A24B">.com</tspan></text>
            <text x="340" y="185" font-family="Arial, sans-serif" font-size="15" fill="#6B7280" text-anchor="middle" letter-spacing="3">SISTEMA IMOBILIARIO</text>
          </svg>
        </a>
        <ul class="navbar-nav ms-auto flex-row align-items-center gap-2">
          <li class="nav-item guest-only"><a class="nav-link" href="/login">Login</a></li>
          <li class="nav-item guest-only"><a class="nav-link" href="/register">Registrar</a></li>
          <li class="nav-item auth-user-menu d-none">
            <div class="auth-user-toggle" role="button" tabindex="0" aria-haspopup="true" aria-expanded="false" aria-label="Menu do usuário">
              <span class="auth-user-name" id="navUserName">Usuário</span>
              <span class="avatar-wrap" aria-hidden="true">
                <span class="avatar-circle">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M4.5 20C5.5 16.7 8.4 15 12 15C15.6 15 18.5 16.7 19.5 20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                </span>
                <span class="avatar-chevron">
                  <svg width="8" height="8" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </span>
              </span>
            </div>
            <ul class="dropdown-menu shadow-sm border-0">
              <li><button class="dropdown-item" id="navLogoutBtn" type="button">Sair</button></li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>

    <main class="py-5">
      <div class="container">
        @yield('content')
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      (function () {
        var token = localStorage.getItem('api_token');
        var userMenu = document.querySelector('.auth-user-menu');
        var userNameEl = document.getElementById('navUserName');
        var logoutBtn = document.getElementById('navLogoutBtn');

        if (!token) {
          if (userMenu) userMenu.classList.add('d-none');
          return;
        }

        document.querySelectorAll('.guest-only').forEach(function (el) {
          el.style.display = 'none';
        });

        if (userMenu) userMenu.classList.remove('d-none');

        fetch('/api/user', {
          headers: {
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + token,
          }
        })
          .then(function (res) {
            if (!res.ok) throw new Error('Failed to load user');
            return res.json();
          })
          .then(function (data) {
            if (data && data.name && userNameEl) userNameEl.textContent = data.name;
          })
          .catch(function () {
            if (userNameEl) userNameEl.textContent = 'Usuário';
          });

        if (logoutBtn) {
          logoutBtn.addEventListener('click', async function () {
            try {
              await fetch('/api/auth/logout', {
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + token }
              });
            } catch (e) {}

            localStorage.removeItem('api_token');
            window.location.href = '/login';
          });
        }

        if (userMenu) {
          userMenu.querySelector('.auth-user-toggle').addEventListener('click', function (e) {
            e.stopPropagation();
            userMenu.classList.toggle('is-open');
          });
          document.addEventListener('click', function () {
            userMenu.classList.remove('is-open');
          });
        }
      })();
    </script>
    @stack('scripts')
  </body>
</html>
