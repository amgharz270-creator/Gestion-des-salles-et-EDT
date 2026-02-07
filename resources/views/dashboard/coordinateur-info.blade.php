<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Coordinateur Info – ESTSB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
   <style>
    /* ======== VARIABLES & BASE ======== */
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

body{
    margin:0;
    background:var(--bg);
    color:var(--text);
    font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;
    font-size:15px;
    line-height:1.65;
    letter-spacing:-.015em;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    transition:background var(--transition),color var(--transition);
}

/* ======== LAYOUT ======== */
main{padding:calc(70px + 2rem) 30px 40px;flex:1;max-width:1200px;margin:0 auto;width:100%;box-sizing:border-box;}

/* ======== TOP BAR ======== */
.top-bar{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:32px;}
.top-bar div{flex:1;}
.top-bar h1{
    font-size:2rem;
    font-weight:600;
    letter-spacing:-.02em;
    background:linear-gradient(90deg,var(--accent) 0%,#fff 100%);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin:0 0 4px;
}
.top-bar p{font-size:1rem;opacity:.8;}

/* ======== INTRO CARD ======== */
.intro-card{
    display:flex;
    align-items:center;
    gap:30px;
    background:var(--card);
    border:1px solid rgba(255,255,255,.1);
    border-radius:var(--radius);
    padding:30px;
    box-shadow:var(--shadow);
    backdrop-filter:blur(10px);
}
.intro-content{flex:1 1 60%;}
.intro-img{
    flex:0 0 280px;
    height:200px;
    object-fit:contain;
    border-radius:var(--radius);
}
@media (max-width:768px){
    .intro-card{flex-direction:column;text-align:center;}
    .intro-img{flex:0 0 100%;height:160px;}
}

/* ======== CARDS ======== */
.cards{display:flex;gap:24px;flex-wrap:wrap;justify-content:center;}
.card{
    background:var(--card);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.1);
    border-radius:var(--radius);
    padding:28px 24px;
    width:260px;
    text-align:center;
    text-decoration:none;
    color:var(--text);
    box-shadow:var(--shadow);
    transition:transform var(--transition),background var(--transition),box-shadow var(--transition);
}
.card:hover{transform:translateY(-6px) scale(1.02);background:rgba(255,255,255,.12);box-shadow:0 12px 40px rgba(0,0,0,.5);}
.card span{font-size:38px;color:var(--accent);margin-bottom:12px;}
.card h3{font-size:1.05rem;font-weight:500;margin:12px 0 4px;}
.card p{font-size:.875rem;opacity:.75;margin:0;}

/* ======== SECTION TITLE ======== */
.section-title{margin:40px 0 20px;font-size:1.5rem;font-weight:500;letter-spacing:-.01em;}
.section-title span{color:var(--accent);}

/* ======== PROF CHIPS ======== */
.prof-chips{display:flex;flex-wrap:wrap;gap:10px;margin-top:15px;}
.prof-chip{background:rgba(255,255,255,.12);padding:6px 14px;border-radius:20px;font-size:.8rem;font-weight:500;letter-spacing:.01em;transition:background .3s;}
.prof-chip:hover{background:rgba(255,255,255,.2);}

/* ======== LOGOUT BUTTON ======== */
.logout-float{position:fixed;top:20px;right:30px;z-index:1100;}
.logout-btn{
    all:unset;
    width:44px;
    height:44px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
}
.logout-icon{
    width:100%;
    height:100%;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.2);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:all .3s ease;
    box-shadow:var(--shadow);
    position:relative;
    overflow:hidden;
}
.logout-icon:hover{
    background:var(--accent);
    border-color:var(--accent);
    transform:scale(1.1) rotate(90deg);
}
.logout-icon span{
    font-size:22px;
    color:var(--accent);
    transform:translateY(-1px);
    transition:color .3s ease, transform .3s ease;
}
.logout-icon:hover span{
    color:#fff;
    transform:translateY(-1px) rotate(-90deg);
}
.logout-icon::after{
    content:'';
    position:absolute;
    inset:0;
    border-radius:50%;
    background:var(--accent);
    opacity:0;
    transform:scale(.7);
    z-index:-1;
}
.logout-icon:hover::after{animation:pulse .6s ease-out;}
@keyframes pulse{
    0%{transform:scale(.7);opacity:.6;}
    100%{transform:scale(1.4);opacity:0;}
}
.logout-btn:focus-visible{outline:none;}

/* ======== FOOTER ======== */
footer{padding:40px 20px;text-align:center;background:rgba(0,0,0,.25);font-size:.8rem;opacity:.7;}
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
        {{-- أعلى يسار: الترحيب --}}
        <div class="top-bar">
            <div>
                <h1>Bonjour {{ Auth::user()->name }}</h1>
                <p>Coordinateur du département <span>Informatique & Mathématiques</span><br> – gestion complète des filières, emplois du temps et réservations.</p>
            </div>
        </div>

       <section class="intro-card">
    <div class="intro-content">
        <h2 class="section-title"><span>Présentation</span> du département</h2>
        <p>Le département Informatique et Mathématiques de l’ESTSB forme des techniciens supérieurs dans les domaines du génie informatique, des réseaux, du développement web, de l’intelligence artificielle et des mathématiques appliquées. Les formations sont organisées en 3 filières : GI, ISITW et CSTC.</p>
    </div>
    <img src="{{ asset('images/informatique.jpg') }}" alt="Informatique" class="intro-img">
</section>

        <!-- Choix filière -->
        <section>
            <h2 class="section-title"><span>Choisissez</span> une filière</h2>
            <div class="cards">
                <a href="{{ route('filiere.gi') }}" class="card">
                    <span class="material-symbols-outlined">computer</span>
                    <h3>GI</h3>
                    <p>Génie Informatique</p>
                </a>
                <a href="{{ route('filiere.isitw') }}" class="card">
                    <span class="material-symbols-outlined">cloud</span>
                    <h3>ISITW</h3>
                    <p>Informatique & Systèmes IT Web</p>
                </a>
                <a href="{{ route('filiere.cstc') }}" class="card">
                    <span class="material-symbols-outlined">security</span>
                    <h3>CSTC</h3>
                    <p>Cyber-Sécurité & Cloud</p>
                </a>
            </div>
        </section>
    </main>

    <footer>
        © 2026 ESTSB – Tous droits réservés.
    </footer>
</body>
</html>