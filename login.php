<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulaire de connexion — Exemple</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Styles personnalisés */
    :root{
      --accent: #0d6efd; /* bleu bootstrap par défaut */
    }
    body{
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      padding:2rem;
    }
    .login-card{
      width:100%;
      max-width:420px;
      border-radius:12px;
      box-shadow: 0 8px 30px rgba(20,30,60,0.08);
      overflow:hidden;
    }
    .card-header{
      background: linear-gradient(90deg,var(--accent), #3b82f6);
      color:#fff;
    }
    .brand{
      font-weight:700;
      letter-spacing:0.2px;
    }
    .social-btn{
      gap:0.5rem;
    }
    .form-error{
      font-size:0.875rem;
      color:#d63384;
    }
    @media (max-width:420px){
      body{padding:1rem}
    }
  </style>
</head>
<body>

  <main class="login-card card">
    <div class="card-header p-4 text-center">
      <div class="d-flex align-items-center justify-content-center">
        <div class="me-3">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" aria-hidden>
            <rect x="2" y="2" width="20" height="20" rx="6" fill="rgba(255,255,255,0.12)" />
            <path d="M7 12h10M7 8h10M7 16h10" stroke="white" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </div>
        <div class="text-start">
          <div class="brand">Mon Application</div>
          <small class="d-block">Connexion sécurisée</small>
        </div>
      </div>
    </div>

    <div class="card-body p-4">
      <!-- Formulaire de connexion -->
      <form id="loginForm" novalidate>

        <div class="mb-3 form-floating">
          <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required aria-describedby="emailHelp">
          <label for="email">Adresse e-mail</label>
          <div id="emailHelp" class="form-text">Nous ne partagerons jamais votre e-mail.</div>
          <div class="invalid-feedback">Veuillez saisir une adresse e-mail valide.</div>
        </div>

        <div class="mb-3 form-floating position-relative">
          <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required minlength="6" aria-describedby="pwdHelp">
          <label for="password">Mot de passe</label>
          <div id="pwdHelp" class="form-text">6 caractères minimum.</div>
          <div class="invalid-feedback">Le mot de passe doit contenir au moins 6 caractères.</div>

          <!-- bascule afficher/masquer le mot de passe -->
          <button type="button" class="btn btn-sm position-absolute" id="togglePwd" style="right:10px; bottom:10px; transform:translateY(20%);">Afficher</button>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="" id="remember">
            <label class="form-check-label" for="remember">Se souvenir de moi</label>
          </div>
          <a href="#" class="small">Mot de passe oublié ?</a>
        </div>

        <div class="d-grid mb-3">
          <button class="btn btn-primary btn-lg" type="submit">Se connecter</button>
        </div>

        <div class="text-center mb-2"><small>ou se connecter avec</small></div>
        <div class="d-flex gap-2 social-btn justify-content-center mb-3">
          <button type="button" class="btn btn-outline-secondary btn-sm" aria-label="Se connecter avec Google">Google</button>
          <button type="button" class="btn btn-outline-secondary btn-sm" aria-label="Se connecter avec Facebook">Facebook</button>
          <button type="button" class="btn btn-outline-secondary btn-sm" aria-label="Se connecter avec Apple">Apple</button>
        </div>

        <div class="text-center small">Pas encore de compte ? <a href="#">S'inscrire</a></div>
      </form>
    </div>

    <div class="card-footer text-center py-3 small text-muted">© <span id="year"></span> Mon Application — Tous droits réservés</div>
  </main>

  <!-- Bootstrap JS (avec Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Mettre l'année courante
    document.getElementById('year').textContent = new Date().getFullYear();

    // Basique: affichage/masquage du mot de passe
    const toggle = document.getElementById('togglePwd');
    const pwd = document.getElementById('password');
    toggle.addEventListener('click', () => {
      if (pwd.type === 'password'){
        pwd.type = 'text';
        toggle.textContent = 'Masquer';
      } else {
        pwd.type = 'password';
        toggle.textContent = 'Afficher';
      }
    });

    // Validation personnalisée HTML5 + bootstrap
    (function(){
      'use strict'
      const form = document.getElementById('loginForm');
      form.addEventListener('submit', function(event){
        if (!form.checkValidity()){
          event.preventDefault();
          event.stopPropagation();
        } else {
          event.preventDefault(); // Empêcher l'envoi pour l'exemple
          // Simuler envoi: récupérer valeurs
          const data = {
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            remember: document.getElementById('remember').checked
          };
          // Ici: appeler votre API (fetch) ou rediriger après authentification
          console.log('Données soumises:', data);
          alert('Connexion simulée — regardez la console pour les données.');
        }
        form.classList.add('was-validated');
      }, false);
    })();

    // Amélioration d'accessibilité: focus sur premier champ
    document.getElementById('email').focus();
  </script>
</body>
</html>

</body>
</html>