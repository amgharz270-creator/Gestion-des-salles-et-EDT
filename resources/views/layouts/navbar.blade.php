<!-- Icône menu (haut gauche) -->
<div class="menu-toggle" onclick="toggleNav()">
    <span id="menu-icon" class="material-symbols-outlined">menu</span>
</div>


<!-- Menu latéral -->
<nav id="side-nav" class="side-nav">
    <ul class="nav-list">
        <li><a href="#hero"   onclick="closeNav()"><span class="material-symbols-outlined">home</span><span>Accueil</span></a></li>
        <li><a href="#apropos"onclick="closeNav()"><span class="material-symbols-outlined">info</span><span>À propos</span></a></li>
        <li><a href="#contact" onclick="closeNav()"><span class="material-symbols-outlined">mail</span><span>Contact</span></a></li>
        <li><a href="{{ route('profil') }}" onclick="closeNav()"><span class="material-symbols-outlined">person</span><span>Profil</span></a></li>
        <li>
            <button onclick="toggleDarkMode(); closeNav();">
                <span id="dark-icon" class="material-symbols-outlined">dark_mode</span><span>Mode sombre</span>
            </button>
        </li>
    </ul>
</nav>
<script>
    function toggleNav(){
        const nav=document.getElementById('side-nav');
        const icon=document.getElementById('menu-icon');
        nav.classList.toggle('open');
        icon.textContent=nav.classList.contains('open')?'close':'menu';
    }
    function closeNav(){
        document.getElementById('side-nav').classList.remove('open');
        document.getElementById('menu-icon').textContent='menu';
    }
    function toggleDarkMode(){
        const html=document.documentElement;
        const icon=document.getElementById('dark-icon');
        const isDark=html.classList.toggle('dark');
        icon.textContent=isDark?'light_mode':'dark_mode';
        sessionStorage.setItem('darkMode',isDark);
    }
    (function(){
        if(sessionStorage.getItem('darkMode')==='true')document.documentElement.classList.add('dark');
    })();
</script>