<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Filières – ESTSB</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        :root{
            --bg:linear-gradient(135deg,#0b1f2d 0%,#1d3a4d 50%,#2c5364 100%);
            --card:rgba(255,255,255,.08);
            --accent:#00c9ff;
            --text:#fff;
            --radius:20px;
            --shadow:0 12px 40px rgba(0,0,0,.45);
            --trans:.35s cubic-bezier(.25,.8,.25,1);
        }
        html.dark{--bg:#000;--card:rgba(255,255,255,.05);--accent:#ffd700;--text:#e6e6e6;}
        body{margin:0;background:var(--bg);color:var(--text);font-family:'Poppins',sans-serif;min-height:100vh;display:flex;flex-direction:column;transition:background var(--trans),color var(--trans);}
        main{padding:calc(70px + 2rem) 30px 40px;flex:1;max-width:1200px;margin:auto;width:100%;box-sizing:border-box;}

        .navbar{position:fixed;top:0;left:0;width:100%;background:rgba(11,31,45,.85);backdrop-filter:blur(10px);z-index:1000;display:flex;align-items:center;justify-content:space-between;padding:10px 30px;box-sizing:border-box;}
        .nav-logo{font-size:1.2rem;font-weight:600;color:var(--accent);}
        .nav-links{display:flex;gap:20px;list-style:none;margin:0;padding:0;}
        .nav-links a{display:flex;align-items:center;gap:6px;padding:8px 12px;border-radius:8px;color:#fff;text-decoration:none;transition:background .3s;}
        .nav-links a:hover{background:rgba(255,255,255,.15);}

        .top-bar{text-align:center;margin-bottom:50px;}
        .top-bar h1{font-size:2.4rem;font-weight:600;letter-spacing:-.5px;background:linear-gradient(90deg,var(--accent),#fff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
        .top-bar p{font-size:1.05rem;opacity:.8;}

        .dept-card{background:var(--card);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.1);border-radius:var(--radius);padding:30px;width:100%;max-width:100%;box-sizing:border-box;margin-bottom:40px;}
        .dept-title{text-align:center;font-size:1.8rem;margin-bottom:30px;font-weight:500;letter-spacing:-.5px;color:var(--accent);}

        .cards{display:flex;gap:20px;flex-wrap:wrap;justify-content:center;margin-top:20px;}
        .card{
            background:var(--card);
            backdrop-filter:blur(14px);
            border:1px solid rgba(255,255,255,.1);
            border-radius:var(--radius);
            padding:40px 30px;
            width:250px;
            text-align:center;
            text-decoration:none;
            color:var(--text);
            box-shadow:var(--shadow);
            transform:translateY(30px);opacity:0;
            animation:fadeInUp .6s forwards;
            transition:transform var(--trans),background var(--trans),box-shadow var(--trans);
        }
        .card:hover{transform:translateY(-8px) scale(1.03);background:rgba(255,255,255,.12);box-shadow:0 16px 50px rgba(0,0,0,.55);}
        .card:nth-child(1){animation-delay:.1s;}
        .card:nth-child(2){animation-delay:.2s;}
        .card:nth-child(3){animation-delay:.3s;}
        .card:nth-child(4){animation-delay:.4s;}
        @keyframes fadeInUp{to{transform:translateY(0);opacity:1;}}

        .card span{font-size:48px;color:var(--accent);margin-bottom:20px;transition:transform var(--trans);}
        .card:hover span{transform:rotate(10deg) scale(1.1);}
        .card h3{margin:0 0 10px;font-size:1.3rem;font-weight:500;}
        .card p{font-size:.9rem;opacity:.8;margin:0;}

        .sem-btns{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:20px;}
        .sem-btn{
            background:var(--accent);
            color:#fff;
            padding:8px 16px;
            border-radius:20px;
            font-size:.8rem;
            font-weight:500;
            text-decoration:none;
            box-shadow:0 4px 12px rgba(0,201,255,.3);
            transition:background .3s,transform .2s;
        }
        .sem-btn:hover{background:#0098c7;transform:translateY(-2px);}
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
        footer{padding:40px 20px;text-align:center;background:rgba(0,0,0,.25);font-size:.8rem;opacity:.7;}
    </style>
</head>
<body>
<form method="POST" action="{{ route('logout') }}" class="logout-float">
    @csrf
    <button type="submit" class="logout-btn" title="Déconnexion">
        <span class="logout-icon"><span class="material-symbols-outlined">logout</span></span>
    </button>
</form>
    <main>
        <div class="top-bar">
            <h1>Bonjour {{ Auth::user()->name }}</h1>
    <p>Votre espace étudiant – accédez à vos filières et emplois du temps</p>
        </div>
        <div class="dept-wrapper" style="display:flex; gap:40px; flex-wrap:wrap; justify-content:center;">
        <!-- ===== 1. DÉPARTEMENT INFORMATIQUE ===== -->
        <div class="dept-card" style="width:100%; max-width:100%; padding:30px;">
            <h2 class="dept-title">Département Informatique et Mathématiques</h2>
            <div class="cards">
                <div class="card">
                    <span class="material-symbols-outlined">computer</span>
                    <h3>GI</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/GI/S1" class="sem-btn">S1</a>
                        <a href="/etudiant/emploi/GI/S2" class="sem-btn">S2</a>
                        <a href="/etudiant/emploi/GI/S3" class="sem-btn">S3</a>
                        <a href="/etudiant/emploi/GI/S4" class="sem-btn">S4</a>
                    </div>
                </div>
                <div class="card">
                    <span class="material-symbols-outlined">cloud</span>
                    <h3>ISITW</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/ISITW/S5" class="sem-btn">S5</a>
                    </div>
                </div>
                <div class="card">
                    <span class="material-symbols-outlined">security</span>
                    <h3>CSTC</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/CSTC/S5" class="sem-btn">S5</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== 2. DÉPARTEMENT ÉCO / GESTION ===== -->
        <div class="dept-card" style="width:100%; max-width:100%; padding:30px;">
            <h2 class="dept-title">Département Sciences Économiques et Gestion</h2>
            <div class="cards">
                <div class="card">
                    <span class="material-symbols-outlined">bar_chart</span>
                    <h3>TM</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/TM/S1" class="sem-btn">S1</a>
                        <a href="/etudiant/emploi/TM/S2" class="sem-btn">S2</a>
                        <a href="/etudiant/emploi/TM/S3" class="sem-btn">S3</a>
                        <a href="/etudiant/emploi/TM/S4" class="sem-btn">S4</a>
                    </div>
                </div>
                <div class="card">
                    <span class="material-symbols-outlined">account_balance</span>
                    <h3>CCA & CGF</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/CCA&CGF/S5" class="sem-btn">S5</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== 3. DÉPARTEMENT AGRO ===== -->
        <div class="dept-card" style="width:100%; max-width:100%; padding:30px;">
            <h2 class="dept-title">Département Agroenvironnement</h2>
            <div class="cards">
                <div class="card">
                    <span class="material-symbols-outlined">nature</span>
                    <h3>GA</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/GA/S1" class="sem-btn">S1</a>
                        <a href="/etudiant/emploi/GA/S2" class="sem-btn">S2</a>
                        <a href="/etudiant/emploi/GA/S3" class="sem-btn">S3</a>
                        <a href="/etudiant/emploi/GA/S4" class="sem-btn">S4</a>
                    </div>
                </div>
                <div class="card">
                    <span class="material-symbols-outlined">horse</span>
                    <h3>GE</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/GE/S1" class="sem-btn">S1</a>
                        <a href="/etudiant/emploi/GE/S2" class="sem-btn">S2</a>
                        <a href="/etudiant/emploi/GE/S3" class="sem-btn">S3</a>
                        <a href="/etudiant/emploi/GE/S4" class="sem-btn">S4</a>
                    </div>
                </div>
                <div class="card">
                    <span class="material-symbols-outlined">water_pump</span>
                    <h3>ETDE</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/ETDE/S1" class="sem-btn">S1</a>
                    </div>
                </div>
                <div class="card">
                    <span class="material-symbols-outlined">biotech</span>
                    <h3>BDAPA</h3>
                    <div class="sem-btns">
                        <a href="/etudiant/emploi/BDAPA/S5" class="sem-btn">S5</a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </main>

    <footer>
        © 2026 ESTSB – Tous droits réservés.
    </footer>
</body>
</html>