<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div class="footer__brand">
                <img src="{{ asset('images/logo-footer.svg') }}" alt="Florin Auto Service" class="footer__logo">
                <p class="footer__tagline">Mecanică de Încredere, de Ani de Zile</p>
                <p class="footer__desc">Service auto cu experiență, echipă dedicată și prețuri corecte. Primul la care mergi, ultimul de care ai nevoie.</p>
            </div>
            <div class="footer__nav">
                <h4 class="footer__heading">Navigare</h4>
                <ul class="footer__links">
                    <li><a href="#acasa" class="footer__link">Acasă</a></li>
                    <li><a href="#despre" class="footer__link">Despre Noi</a></li>
                    <li><a href="#servicii" class="footer__link">Servicii</a></li>
                    <li><a href="#echipa" class="footer__link">Echipa</a></li>
                    <li><a href="#contact" class="footer__link">Contact</a></li>
                </ul>
            </div>
            <div class="footer__contact">
                <h4 class="footer__heading">Contact Rapid</h4>
                <a href="tel:+40720794990" class="footer__phone">0720 794 990</a>
                <address class="footer__address">
                    Șoseaua Dudești-Pantelimon 4<br>
                    077145 București
                </address>
                <div class="footer__hours">
                    <p>Luni &ndash; Vineri: 08:00 &ndash; 18:00</p>
                    <p>Sâmbătă: 08:00 &ndash; 14:00</p>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <p class="footer__copy">&copy; {{ date('Y') }} Florin Auto Service. Toate drepturile rezervate.</p>
            <p class="footer__credit">Construit cu pasiune pentru mecanică</p>
        </div>
    </div>
</footer>
