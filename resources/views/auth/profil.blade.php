<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - ESTSB</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        /* ✅ متغيرات Dark Mode */
        :root{
            --bg:linear-gradient(135deg,#0b1f2d 0%,#1d3a4d 50%,#2c5364 100%);
            --card-bg:rgba(255,255,255,.08);
            --text:#fff;
            --accent:#00c9ff;
        }
        html.dark{
            --bg:linear-gradient(135deg,#000 0%,#111 50%,#222 100%);
            --card-bg:rgba(255,255,255,.05);
            --text:#e6e6e6;
            --accent:#ffd700;
        }

        body{
            background:var(--bg);
            color:var(--text);
            font-family:'Poppins',sans-serif;
            margin:0;
            display:flex;
            flex-direction:column;
            min-height:100vh;
        }

        /* ===== Hero Login ===== */
        .login-hero{
            flex:1;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            text-align:center;
            padding:120px 20px 60px;
        }
        .login-hero h1{
            font-size:clamp(2.5rem,5vw,4rem);
            margin:0 0 20px;
            letter-spacing:2px;
            background:linear-gradient(90deg,var(--accent),#ffffff);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }
        .login-hero .subtitle{
            font-size:clamp(1rem,2vw,1.3rem);
            max-width:600px;
            margin:0 auto 40px;
            opacity:.9;
        }

        /* ===== 6 أزرار Login ===== */
        .login-cards{
            display:flex;
            gap:25px;
            flex-wrap:wrap;
            justify-content:center;
            margin-top:40px;
        }
        .login-card{
            background:var(--card-bg);
    backdrop-filter:blur(10px);
            border-radius:16px;
            padding:30px 25px;
            width:260px;
            text-align:center;
            transition:transform .3s, background .3s;
            text-decoration:none;
            color:var(--text);
            cursor:pointer;
        }
        .login-card:hover{
            background:rgba(255,255,255,.15);
            transform:translateY(-5px);
        }
        .login-card span{
            font-size:40px;
            color:var(--accent);
            margin-bottom:15px;
            transition:transform .3s;
        }
        .login-card:hover span{
            transform:rotate(10deg) scale(1.1);
        }
        .login-card h3{
            margin:0 0 10px;
            font-size:1.1rem;
        }
        .login-card p{
            font-size:.85rem;
            opacity:.8;
            margin:0;
        }

        /* ===== Footer ===== */
        footer{
            padding:40px 20px;
            text-align:center;
            background:rgba(0,0,0,.25);
        }
        footer p{
            font-size:.8rem;
            opacity:.7;
        }

        /* ✅ زر "Retour vers le haut" */
        .back-to-top{
            position:fixed;
            bottom:30px;
            right:30px;
            width:50px;
            height:50px;
            background:var(--accent);
            color:#fff;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            box-shadow:0 4px 20px rgba(0,201,255,.4);
            transition:.3s;
            z-index:1000;
        }
        .back-to-top:hover{
            background:#00b3e6;
            transform:translateY(-4px);
        }

        /* ✅ انتقال ناعم */
        body,.login-card,.back-to-top{
            transition:background .4s ease, color .4s ease;
        }
    </style>
</head>
<body>
    <!-- ===== Hero Login ===== -->
    <section class="login-hero">
        <h1>Connexion par rôle</h1>
        <p class="subtitle">
            Choisissez votre rôle pour accéder à votre espace personnel
        </p>

        <!-- ===== 6 أزرار Login ===== -->
        <div class="login-cards">
            <a href="{{ route('login.etudiant') }}" class="login-card">
                <span class="material-symbols-outlined">school</span>
                <h3>Étudiant</h3>
                <p>Accéder à vos emplois du temps et notes</p>
            </a>
            <a href="{{ route('login.enseignant') }}" class="login-card">
                <span class="material-symbols-outlined">co_present</span>
                <h3>Enseignant</h3>
                <p>Consultez vos cours et emplois du temps</p>
            </a>
            <a href="{{ route('login.admin') }}" class="login-card">
                <span class="material-symbols-outlined">admin_panel_settings</span>
                <h3>Administrateur</h3>
                <p>Gestion globale de la plateforme</p>
            </a>
            <a href="{{ route('login.coordinateur-info') }}" class="login-card">
                <span class="material-symbols-outlined">computer</span>
                <h3>Coordinateur Informatique</h3>
                <p>Gestion du département Informatique et Mathématiques</p>
            </a>
            <a href="{{ route('login.coordinateur-eco') }}" class="login-card">
                <span class="material-symbols-outlined">bar_chart</span>
                <h3>Coordinateur Économie</h3>
                <p>Gestion du département Sciences Economiques et de gestion</p>
            </a>
            <a href="{{ route('login.coordinateur-agro') }}" class="login-card">
                <span class="material-symbols-outlined">agriculture</span>
                <h3>Coordinateur Agronomie</h3>
                <p>Gestion du département Agroenvironnement</p>
            </a>
        </div>
    </section>

    <!-- ===== Footer ===== -->
    <footer>
        <p>&copy; 2026 ESTSB. Tous droits réservés.</p>
    </footer>
    <!-- ===== JavaScript ===== -->
    <script>
        /* ✅ Dark Mode */
        function toggleDarkMode() {
            const html = document.documentElement;
            const icon = document.getElementById('dark-icon');
            const isDark = html.classList.toggle('dark');
            icon.textContent = isDark ? 'light_mode' : 'dark_mode';
            sessionStorage.setItem('darkMode', isDark);
        }

        /* ✅ استرجاع الوضع المحفوظ */
        (function () {
            const html = document.documentElement;
            const icon = document.getElementById('dark-icon');
            if (sessionStorage.getItem('darkMode') === 'true') {
                html.classList.add('dark');
                icon.textContent = 'light_mode';
            }
        })();
    </script>
</body>
</html>