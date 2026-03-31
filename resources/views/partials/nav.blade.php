<nav class="nav {{ Request::is('/') ? '' : 'nav--scrolled' }}" id="navbar">
    <div class="nav__container">
        <a href="/" class="nav__logo-link">
            <img src="{{ asset('images/logo.svg') }}" alt="Florin Auto Service" class="nav__logo">
        </a>
        <button class="nav__toggle" id="navToggle" aria-label="Deschide meniul">
            <span class="nav__toggle-bar"></span>
            <span class="nav__toggle-bar"></span>
            <span class="nav__toggle-bar"></span>
        </button>
        <ul class="nav__menu" id="navMenu">
            <li><a href="{{ Request::is('/') ? '#acasa' : '/#acasa' }}" class="nav__link">Acasă</a></li>
            <li><a href="{{ Request::is('/') ? '#echipa' : '/#echipa' }}" class="nav__link">Despre Noi</a></li>
            <li><a href="{{ Request::is('/') ? '#servicii' : '/#servicii' }}" class="nav__link">Servicii</a></li>
            <li><a href="/contact" class="nav__link nav__link--cta">Contact</a></li>
        </ul>
    </div>
</nav>
