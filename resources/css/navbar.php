<nav class="navbar-custom" id="navbar">
    <!-- ✅ الأيقونة ديال القائمة أو الإغلاق -->
    <div class="logo" onclick="toggleNavbar()">
        <span id="menu-icon" class="material-symbols-outlined">menu</span>
    </div>
    
    <ul id="nav-list">
        <li><a href="{{ route('login') }}"><span class="material-symbols-outlined">person</span><p>Profil</p></a></li>
        <li><a href="{{ route('accueil') }}"><span class="material-symbols-outlined">home</span><p>Accueil</p></a></li>
        <li><a href="#apropos" onclick="closeNavbar()"><span class="material-symbols-outlined">info</span><p>À propos</p></a></li>
        <li><a href="#contact" onclick="closeNavbar()"><span class="material-symbols-outlined">mail</span><p>Contact</p></a></li>
      <li>
    <button class="nav-btn" onclick="toggleDarkMode(); closeNavbar();">
        <span id="dark-icon" class="material-symbols-outlined">dark_mode</span>
        <p>Mode sombre</p>
    </button>
</li>
        
    </ul>
</nav>

<script>
    function toggleDarkMode() {
        const html = document.documentElement;
        const icon = document.getElementById('dark-icon');
        const isDark = html.classList.toggle('dark');
        icon.textContent = isDark ? 'light_mode' : 'dark_mode';
        sessionStorage.setItem('darkMode', isDark);
    }

    function closeNavbar() {
        const navbar = document.getElementById('navbar');
        const icon = document.getElementById('menu-icon');
        navbar.classList.remove('open');
        icon.textContent = 'menu';
    }

    // استرجاع الوضع المحفوظ عند التحميل
    (function () {
        const html = document.documentElement;
        const icon = document.getElementById('dark-icon');
        if (sessionStorage.getItem('darkMode') === 'true') {
            html.classList.add('dark');
            icon.textContent = 'light_mode';
        }
    })();
</script>