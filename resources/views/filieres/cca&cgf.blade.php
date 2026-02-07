<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Filière CCA & CGF – ESTSB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        :root{
            --bg:               linear-gradient(135deg, #0b1f2d 0%, #1d3a4d 50%, #2c5364 100%);
            --bg-dark:          linear-gradient(135deg, #000 0%, #111 50%, #222 100%);
            --card:             rgba(255,255,255,.08);
            --card-dark:        rgba(255,255,255,.05);
            --accent:           #00c9ff;
            --accent-dark:      #ffd700;
            --text:             #ffffff;
            --text-dark:        #e6e6e6;
            --shadow:           0 8px 32px rgba(0,0,0,.37);
            --radius:           12px;
            --transition:       .35s cubic-bezier(.25,.8,.25,1);
        }
        html.dark{--bg:var(--bg-dark);--card:var(--card-dark);--accent:var(--accent-dark);--text:var(--text-dark);}

        body{margin:0;background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh;display:flex;flex-direction:column;transition:background var(--transition),color var(--transition);}

        main{padding:calc(70px + 2rem) 30px 40px;flex:1;max-width:1200px;margin:0 auto;width:100%;box-sizing:border-box;}

        .top-bar{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:32px;}
        .top-bar div{flex:1;}
        .top-bar h1{font-size:1.75rem;font-weight:600;letter-spacing:-.5px;}
        .top-bar p{font-size:1rem;opacity:.85;}

        .section-title{margin:40px 0 20px;font-size:1.4rem;font-weight:600;letter-spacing:-.5px;}
        .section-title span{color:var(--accent);}

        /* ====== intro grid : texte ⬅️ | image ➡️ ====== */
        .intro-grid{
            display:grid;
            grid-template-columns:1fr 420px;
            gap:30px;
            align-items:center;
            background:var(--card);
            border:1px solid rgba(255,255,255,.1);
            border-radius:var(--radius);
            padding:30px;
            box-shadow:var(--shadow);
            backdrop-filter:blur(10px);
            transition:transform var(--transition),background var(--transition);
        }
        .intro-text .section-title{margin:0 0 12px;font-size:1.3rem;font-weight:500;letter-spacing:-.5px;}
        .intro-text p{font-size:.95rem;line-height:1.6;opacity:.9;}

        .intro-img{
            width:100%;
            height:220px;
            object-fit:cover;
            border-radius:var(--radius);
        }

        /* responsive : image تحت النصّ فـ الشاشات الصغيرة */
        @media (max-width:768px){
            .intro-grid{grid-template-columns:1fr;}
            .intro-img{height:180px;}
        }

        .sem-cards{display:flex;gap:24px;flex-wrap:wrap;justify-content:center;margin-top:30px;}
        .sem-card{
            background:var(--card);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.1);
            border-radius:var(--radius);
            padding:28px 24px;
            width:180px;
            text-align:center;
            text-decoration:none;
            color:var(--text);
            box-shadow:var(--shadow);
            transition:transform var(--transition),background var(--transition),box-shadow var(--transition);
        }
        .sem-card:hover{transform:translateY(-6px) scale(1.02);background:rgba(255,255,255,.12);box-shadow:0 12px 40px rgba(0,0,0,.5);}
        .sem-card span{font-size:32px;color:var(--accent);margin-bottom:10px;}
        .sem-card h4{margin:0 0 6px;font-size:1rem;font-weight:500;}
        .sem-card p{font-size:.8rem;opacity:.8;margin:0;}

        footer{padding:40px 20px;text-align:center;background:rgba(0,0,0,.25);font-size:.8rem;opacity:.7;}

        /* Logout button (re-used) */
        .logout-float{position:fixed;top:20px;right:30px;z-index:1100;}
        .logout-btn{
            all:unset;width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;
        }
        .logout-icon{
            width:100%;height:100%;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
            border-radius:50%;display:flex;align-items:center;justify-content:center;transition:all .3s ease;
            box-shadow:var(--shadow);position:relative;overflow:hidden;
        }
        .logout-icon:hover{
            background:var(--accent);border-color:var(--accent);transform:scale(1.1) rotate(90deg);
        }
        .logout-icon span{font-size:22px;color:var(--accent);transition:color .3s ease, transform .3s ease;}
        .logout-icon:hover span{color:#fff;transform:translateY(-1px) rotate(-90deg);}
        @keyframes pulse{0%{transform:scale(.7);opacity:.6;}100%{transform:scale(1.4);opacity:0;}}
    </style>
</head>
<body>
  <form method="POST" action="{{ route('logout') }}" class="logout-float">
    @csrf
    <button type="submit" class="logout-btn" title="Déconnexion">
        <span class="logout-icon">
            <span class="material-symbols-outlined">logout</span>
        </span>
    </button>
</form>

    <main>
        <div class="top-bar">
            <div>
                <h1>Bonjour {{ Auth::user()->name }}</h1>
            </div>
        </div>

        <!-- ====== GRID : TEXT | IMAGE ====== -->
        <section class="intro-grid">
            <div class="intro-text">
                <h2 class="section-title"><span>Présentation</span> de la filière CCA & CGF</h2>
                <p>
    La filière <strong>Comptabilité, Contrôle & Audit – Gestion des Finances</strong> forme des techniciens supérieurs capables de gérer les activités financières et comptables des organisations.
    <br><br>
    Les diplômés maîtrisent :
</p>
<ul style="margin-left: 1.2rem; font-size: 0.9rem; opacity: .9;">
    <li>L’établissement des états financiers (bilan, compte de résultat, annexes).</li>
    <li>Le contrôle budgétaire, l’analyse des écarts et le reporting de gestion.</li>
    <li>L’audit interne et externe : procédures, tests et rédaction des rapports.</li>
    <li>La gestion de la trésorerie : prévision, financement court terme et couverture des risques.</li>
    <li>L’optimisation fiscale et le respect des normes et déclarations légales.</li>
</ul>
<p style="margin-top: 1rem; font-size: 0.9rem; opacity: .9;">
    Le programme se termine par un stage de 2 mois en entreprise ou cabinet d’audit.
</p>
            </div>
            <img src="{{ asset('images/cca&cgf.jpg') }}" alt="cca&cgf" class="intro-img">
        </section>

        <section>
            <h2 class="section-title"><span>Semestre</span> de la filière ISITW</h2>
            <div class="sem-cards">
                <a href="{{ route('coordinateur-info.semestre', ['CCA&CGF', 'S5']) }}" class="sem-card">
                    <span class="material-symbols-outlined">cloud</span>
                    <h4>Semestre 5</h4>
                    <p>Spécialisation IT-Web</p>
                </a>
            </div>
        </section>
    </main>

    <footer>
        © 2026 ESTSB – Tous droits réservés.
    </footer>
</body>
</html>