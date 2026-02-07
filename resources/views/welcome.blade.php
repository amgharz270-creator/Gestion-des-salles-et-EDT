<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESTSB - Gestion des Salles & Emplois du Temps</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <style>
        /* ✅ متغيرات الألوان (Dark Mode) */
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

/* ✅ تطبيق المتغيرات */
body{
    background:var(--bg);
    color:var(--text);
    transition:background .4s ease, color .4s ease;
}
.card{
    background:var(--card-bg);
    transition:background .4s ease;
}
.cta{
    background:var(--accent);
    transition:background .4s ease;
}
/* ✅ انتقال ناعم بين الأوضاع */
body,
.card,
.cta,
.contact-form input,
.contact-form textarea{
    transition:background .4s ease, color .4s ease;
}
        html{scroll-behavior:smooth;}
        body{
            margin:0;
            font-family:'Poppins',sans-serif;
            color:#fff;
            background:linear-gradient(135deg,#0b1f2d 0%,#1d3a4d 50%,#2c5364 100%);
            background-size:400% 400%;
            animation:gradientBG 15s ease infinite;
        }
        @keyframes gradientBG{
            0%{background-position:0% 50%;}
            50%{background-position:100% 50%;}
            100%{background-position:0% 50%;}
        }


        /* ===== Hero Section ===== */
        .hero{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            text-align:center;
            padding:120px 20px 60px;
            position:relative;
        }
        .hero h1{
            font-size:clamp(3.2rem,6vw,5.5rem);
            margin:0 0 20px;
            letter-spacing:3px;
            background:linear-gradient(90deg,#00c9ff,#ffffff);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            animation:fadeInDown 1s ease;
        }
        .hero .subtitle{
            font-size:clamp(1.2rem,2.5vw,1.6rem);
            max-width:800px;
            margin:0 auto 50px;
            opacity:.9;
            animation:fadeInUp 1s ease .3s both;
        }
        .cta{
            background:#00c9ff;
            color:#fff;
            padding:18px 48px;
            border-radius:30px;
            font-weight:700;
            font-size:1.2rem;
            text-decoration:none;
            transition:.3s;
            box-shadow:0 12px 36px rgba(0,201,255,.4);
            animation:fadeInUp 1s ease .6s both;
        }
        .cta:hover{
            background:#00b3e6;
            box-shadow:0 16px 44px rgba(0,201,255,.6);
            transform:translateY(-4px);
        }

        /* ===== بطاقات الميزات ===== */
        .info-cards{
            display:flex;
            gap:25px;
            flex-wrap:wrap;
            justify-content:center;
            margin-top:40px;
        }
        .card{
            background:rgba(255,255,255,.08);
            backdrop-filter:blur(10px);
            border-radius:16px;
            padding:30px 25px;
            width:220px;
            text-align:center;
            transition:transform .3s, background .3s;
            cursor:pointer;
        }
        .card:hover{
            background:rgba(255,255,255,.15);
            transform:translateY(-8px) scale(1.03);
        }
        .card span{
            font-size:40px;
            color:#00c9ff;
            margin-bottom:15px;
            transition:transform .3s;
        }
        .card:hover span{
            transform:rotate(10deg) scale(1.1);
        }
        .card h3{
            margin:0 0 10px;
            font-size:1.1rem;
        }
        .card p{
            font-size:.85rem;
            opacity:.8;
            margin:0;
        }

        /* ===== section À propos (نفس الصفحة) ===== */
        .apropos{
            padding:100px 20px;
            text-align:center;
            background:rgba(0,0,0,.15);
        }
        .apropos h2{
            font-size:2.2rem;
            margin-bottom:25px;
        }
        .apropos p{
            max-width:700px;
            margin:0 auto 50px;
            font-size:1.1rem;
            opacity:.85;
            line-height:1.7;
        }

        @keyframes fadeInDown{
            from{opacity:0;transform:translateY(-30px);}
            to{opacity:1;transform:translateY(0);}
        }
        @keyframes fadeInUp{
            from{opacity:0;transform:translateY(30px);}
            to{opacity:1;transform:translateY(0);}
        }
/* ===== section Contact ===== */
.contact{
    padding:100px 20px;
    text-align:center;
    background:rgba(0,0,0,.25);
}
.contact h2{
    font-size:2.2rem;
    margin-bottom:25px;
}

/* ===== الكاردز الأفقية ===== */
.contact-cards{
    display:flex;
    gap:25px;
    justify-content:center;
    flex-wrap:wrap;
    margin-bottom:50px;
}
.contact-cards .card{
    width:280px; /* ✅ عرض ثابت */
    text-align:center;
}
.contact-cards .card span{
    font-size:36px;
    color:var(--accent);
    margin-bottom:15px;
}
.contact-cards .card h3{
    margin:0 0 10px;
    font-size:1.1rem;
}
.contact-cards .card p{
    font-size:.85rem;
    opacity:.8;
    margin:0;
}

/* ===== الفورم الاحترافي ===== */
.contact-form{
    max-width:600px;
    margin:0 auto;
    display:flex;
    flex-direction:column;
    gap:20px;
}
.form-group input,
.form-group textarea{
    width:100%;
    padding:14px 18px;
    border:none;
    border-radius:12px;
    background:var(--card-bg);
    color:var(--text);
    font-size:1rem;
    backdrop-filter:blur(10px);
    transition:background .3s;
}
.form-group input::placeholder,
.form-group textarea::placeholder{
    color:rgba(255,255,255,.6);
}
.form-group input:focus,
.form-group textarea:focus{
    background:rgba(255,255,255,.2);
    outline:none;
}
.contact-form button{
    width:100%;
    max-width:300px;
    margin:0 auto;
}
/* ===== Footer ===== */
.footer{
    padding:60px 20px 20px;
    background:var(--card-bg);
    backdrop-filter:blur(10px);
    color:var(--text);
    text-align:center;
    transition:background .4s ease, color .4s ease;
}
.footer-content{
    display:flex;
    flex-wrap:wrap;
    justify-content:space-between;
    max-width:1200px;
    margin:0 auto;
    gap:30px;
}
.footer-section{
    flex:1 1 250px;
    text-align:left;
}
.footer-section h3{
    font-size:1.3rem;
    margin-bottom:15px;
}
.footer-section p{
    font-size:.9rem;
    opacity:.8;
    margin:8px 0;
    display:flex;
    align-items:center;
    gap:8px;
}
.footer-section a{
    color:var(--accent);
    text-decoration:none;
    font-size:.9rem;
    margin:5px 0;
    display:block;
    transition:color .3s;
}
.footer-section a:hover{
    color:#fff;
}
.footer-bottom{
    margin-top:40px;
    font-size:.8rem;
    opacity:.7;
}
    </style>
</head>
<body>
    @include('layouts.navbar')

    <!-- ===== Hero Section ===== -->
    <section id="hero" class="hero">
        <h1>Gestion des Salles & Emplois du Temps</h1>
        <p class="subtitle">
            Plateforme intelligente dédiée à l'ESTSB pour optimiser l'allocation des salles et la planification des cours.
        </p>
        <div class="info-cards">
            <div class="card">
                <span class="material-symbols-outlined">schedule</span>
                <h3>Emplois du temps</h3>
                <p>Automatisation & visualisation en temps réel</p>
            </div>
            <div class="card">
                <span class="material-symbols-outlined">meeting_room</span>
                <h3>Salles</h3>
                <p>Gestion intelligente selon capacité & type</p>
            </div>
            <div class="card">
                <span class="material-symbols-outlined">school</span>
                <h3>Enseignants</h3>
                <p>Consultation sans conflits horaires</p>
            </div>
        </div>
    </section>

    <!-- ===== Section À propos (نفس الصفحة) ===== -->
    <section id="apropos" class="apropos">
        <h2>À propos de la plateforme</h2>
        <p>
            Cette solution a été conçue pour répondre aux besoins spécifiques de
            <strong>l'École Supérieure de Technologie de Sidi Bennour</strong>
            dans la gestion intelligente des salles et l'optimisation des emplois du temps.
        </p>

        <div class="info-cards">
            <div class="card">
                <span class="material-symbols-outlined">schedule</span>
                <h3>Planification automatisée</h3>
                <p>Évite les chevauchements et maximise l'utilisation des salles.</p>
            </div>
            <div class="card">
                <span class="material-symbols-outlined">meeting_room</span>
                <h3>Gestion des ressources</h3>
                <p>Affectation intelligente selon la capacité, le type et les équipements.</p>
            </div>
            <div class="card">
                <span class="material-symbols-outlined">devices</span>
                <h3>Accessibilité multi-rôles</h3>
                <p>Admin, Coordinateur, Enseignant & Étudiant : chacun son espace.</p>
            </div>
            <div class="card">
                <span class="material-symbols-outlined">analytics</span>
                <h3>Tableaux de bord</h3>
                <p>Statistiques et visualisations claires en temps réel.</p>
            </div>
        </div>

    </section>
    <script>
    function toggleNavbar() {
        const navbar = document.getElementById('navbar');
        const icon = document.getElementById('menu-icon');
        navbar.classList.toggle('open');
        icon.textContent = navbar.classList.contains('open') ? 'close' : 'menu';
    }

    function closeNavbar() {
        const navbar = document.getElementById('navbar');
        const icon = document.getElementById('menu-icon');
        navbar.classList.remove('open');
        icon.textContent = 'menu';
    }
</script>
<!-- ===== section Contact (نفس الصفحة) ===== -->
<section id="contact" class="contact">
    <h2>Contactez-nous</h2>

    <!-- الكاردز أفقياً تحت العنوان -->
    <div class="contact-cards">
        <div class="card">
            <span class="material-symbols-outlined">mail</span>
            <h3>Email</h3>
            <p>estsb@ucd.ac.ma</p>
        </div>
        <div class="card">
            <span class="material-symbols-outlined">phone</span>
            <h3>Téléphone</h3>
            <p>+212 5 28 24 12 34</p>
        </div>
        <div class="card">
            <span class="material-symbols-outlined">location_on</span>
            <h3>Adresse</h3>
            <p>AVENUE DES FAR B.P 180-24350 SIDI-BENNOUR - MAROC</p>
        </div>
    </div>

    <!-- الفورم تحت الكاردز -->
    <form class="contact-form" action="{{ route('contact.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <input type="text" name="nom" placeholder="Nom complet" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Adresse email" required>
        </div>
        <div class="form-group">
            <input type="text" name="objet" placeholder="Objet" required>
        </div>
        <div class="form-group">
            <textarea name="message" rows="5" placeholder="Votre message" required></textarea>
        </div>
        <button type="submit" class="cta">Envoyer</button>
    </form>
</section>
<!-- ===== قبل نهاية body ===== -->
<script>
    /* ✅ تفعيل/إلغاء الـ dark mode */
    function toggleDarkMode() {
        const html = document.documentElement;
        const icon = document.getElementById('dark-icon');
        const isDark = html.classList.toggle('dark');

        /* ✅ تبديل الأيقونة */
        icon.textContent = isDark ? 'light_mode' : 'dark_mode';

        /* ✅ حفظ الاختيار فـ الجلسة */
        sessionStorage.setItem('darkMode', isDark);
    }

    /* ✅ استرجاع الـ dark mode عند تحميل الصفحة */
    (function () {
        const html = document.documentElement;
        const icon = document.getElementById('dark-icon');
        const saved = sessionStorage.getItem('darkMode') === 'true';

        if (saved) {
            html.classList.add('dark');
            icon.textContent = 'light_mode';
        }
    })();
   
</script>
<!-- ===== Footer ===== -->
<footer id="footer" class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h3>ESTSB</h3>
            <p>École Supérieure de Technologie de Sidi Bennour – votre passerelle vers l'excellence en technologie.</p>
        </div>
        <div class="footer-section">
            <h3>Contact</h3>
            <p><span class="material-symbols-outlined">mail</span> estsb@ucd.ac.ma</p>
            <p><span class="material-symbols-outlined">phone</span> +212 5 28 24 12 34</p>
            <p><span class="material-symbols-outlined">location_on</span> AVENUE DES FAR B.P 180-24350 SIDI-BENNOUR - MAROC</p>
        </div>
        <div class="footer-section">
    <h3>Liens utiles</h3>
    <a href="#hero" onclick="scrollToSection('hero')">Accueil</a>
    <a href="#apropos" onclick="scrollToSection('apropos')">À propos</a>
    <a href="#contact" onclick="scrollToSection('contact')">Contact</a>
    <a href="{{ route('profil') }}">Connexion</a>
</div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 ESTSB. Tous droits réservés.</p>
    </div>
</footer>
<script>
    function scrollToSection(sectionId) {
        event.preventDefault();
        const section = document.getElementById(sectionId);
        if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
</script>
</body>
</html>