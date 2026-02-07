<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Étudiant – Connexion / Inscription – ESTSB</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root{--bg:linear-gradient(135deg,#0b1f2d,#2c5364);--card:rgba(255,255,255,.08);--accent:#00c9ff;--text:#fff;}
        html.dark{--bg:#000;--card:rgba(255,255,255,.05);--accent:#ffd700;--text:#e6e6e6;}
        body{margin:0;background:var(--bg);color:var(--text);font-family:'Poppins',sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:40px 20px;transition:background .4s ease,color .4s ease;}
        .card{background:var(--card);backdrop-filter:blur(10px);border-radius:16px;padding:40px;width:380px;text-align:center;transition:background .4s ease;}
        h2{margin:0 0 8px;font-size:1.6rem;}p{margin:0 0 24px;opacity:.8;}
        .tabs{display:flex;border-radius:12px;overflow:hidden;margin-bottom:24px;}
        .tab{flex:1;padding:10px;border:none;background:rgba(255,255,255,.1);color:var(--text);cursor:pointer;font-weight:500;transition:background .3s;}
        .tab.active{background:var(--accent);}
        .form-group{width:100%;text-align:left;margin-bottom:16px;}
        .form-group label{font-size:.85rem;margin-bottom:6px;display:block;opacity:.9;}
        input{width:100%;padding:12px;border:none;border-radius:8px;background:rgba(255,255,255,.15);color:var(--text);}
        input::placeholder{color:rgba(255,255,255,.6);}
        .options{display:flex;justify-content:space-between;align-items:center;font-size:.8rem;margin-top:8px;}
        .options a{color:var(--accent);text-decoration:none;}
        button{width:100%;padding:12px;border:none;border-radius:8px;background:var(--accent);color:#fff;font-weight:600;cursor:pointer;transition:background .3s;}
        button:hover{background:#00b3e6;}
        .switch{color:var(--accent);cursor:pointer;font-size:.8rem;margin-top:12px;}
        .hide{display:none;}
    </style>
</head>
<body>
    <div class="card">
        <h2 id="form-title">Connexion</h2>
        <p id="form-sub">Accédez à vos emplois du temps et notes</p>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" onclick="showSignIn()">Sign In</button>
            <button class="tab" onclick="showSignUp()">Sign Up</button>
        </div>

        <!-- Sign In -->
        <form id="signin-form" method="POST" action="{{ route('etudiant.login') }}">
            @csrf
            <!-- حقل مخفي باش يكون role = etudiant -->
    <input type="hidden" name="role" value="etudiant">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Email académique" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="Mot de passe" required>
            </div>
            <div class="options" style="display:flex;justify-content:space-between;align-items:center;font-size:.8rem;margin-top:8px;">
    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
        <input type="checkbox" name="remember">
        <span>Remember me</span>
    </label>
    <button type="button" onclick="openRecovery()" style="background:none;border:none;color:var(--accent);cursor:pointer;font-size:.8rem;">Forgot password ?</button>
</div>
            <button type="submit">Sign In</button>
            <!-- Mini formulaire de récupération -->
<div id="recovery" class="hide" style="margin-top:12px;padding:12px;border:1px solid rgba(255,255,255,.2);border-radius:8px;">
    <label style="font-size:.75rem;">Récupération par :</label>
    <div style="display:flex;gap:8px;margin-top:6px;">
        <label style="display:flex;align-items:center;gap:4px;font-size:.75rem;"><input type="radio" name="recovery_type" value="email" checked> Email académique</label>
        <label style="display:flex;align-items:center;gap:4px;font-size:.75rem;"><input type="radio" name="recovery_type" value="phone"> Téléphone</label>
    </div>
    <input type="text" id="recovery_input" placeholder="Email @ucd.ac.ma ou +212..." style="margin-top:6px;">
    <button type="button" onclick="sendRecovery()" style="margin-top:6px;width:100%;padding:8px;font-size:.75rem;background:var(--accent);color:#fff;border:none;border-radius:6px;cursor:pointer;">Envoyer le code</button>
</div>
        </form>

        <!-- Sign Up -->
        <form id="signup-form" class="hide" method="POST" action="{{ route('etudiant.register') }}">
            @csrf
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="name" placeholder="Prénom Nom" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Email académique" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="8 caractères min." required>
            </div>
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" placeholder="Répétez le mot de passe" required>
            </div>
            <button type="submit">Sign Up</button>
        </form>

        <span class="switch" id="switch-text" onclick="toggleForm()">Pas encore de compte ? S’inscrire</span>
        <a href="{{ route('accueil') }}" style="display:block;margin-top:16px;font-size:.8rem;color:var(--accent);">Retour à l’accueil</a>
    </div>

    <script>
        const signinForm=document.getElementById('signin-form');
        const signupForm=document.getElementById('signup-form');
        const title=document.getElementById('form-title');
        const subtitle=document.getElementById('form-sub');
        const switchText=document.getElementById('switch-text');

        function showSignIn(){
            signinForm.classList.remove('hide');
            signupForm.classList.add('hide');
            document.querySelector('.tab').classList.add('active');
            document.querySelectorAll('.tab')[1].classList.remove('active');
            title.textContent='Connexion';
            subtitle.textContent='Accédez à vos emplois du temps et notes';
            switchText.textContent='Pas encore de compte ? S’inscrire';
        }
        function showSignUp(){
            signinForm.classList.add('hide');
            signupForm.classList.remove('hide');
            document.querySelector('.tab').classList.remove('active');
            document.querySelectorAll('.tab')[1].classList.add('active');
            title.textContent='Inscription';
            subtitle.textContent='Créez votre compte étudiant';
            switchText.textContent='Déjà inscrit ? Se connecter';
        }
        function toggleForm(){
            signinForm.classList.contains('hide')?showSignIn():showSignUp();
        }

        /* Dark mode */
        function toggleDarkMode(){
            document.documentElement.classList.toggle('dark');
        }
        (function(){
            if(localStorage.getItem('darkMode')==='true')document.documentElement.classList.add('dark');
        })();
        function openRecovery(){
        document.getElementById('recovery').classList.remove('hide');
    }
    function sendRecovery(){
        const type=document.querySelector('input[name="recovery_type"]:checked').value;
        const input=document.getElementById('recovery_input').value.trim();
        if(!input){alert('Veuillez entrer votre '+type);return;}
        fetch("{{ route('etudiant.sendRecovery') }}",{
            method:'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
            body:JSON.stringify({recovery_type:type,recovery_input:input})
        })
        .then(r=>r.json())
        .then(d=>alert(d.message))
        .catch(()=>alert('Erreur réseau.'));
    }
    </script>
</body>
</html>