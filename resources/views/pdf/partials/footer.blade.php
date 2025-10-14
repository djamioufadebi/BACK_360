
<div class="footer-content-wrapper">

    {{--  Bloc de gauche doit être à gauche et en bleu et contient les informations de contact  --}}
    <div class="footer-block footer-left-block">
        <div class="contact-item">
            <img src="{{ public_path('images/phone1.png') }}" alt="Téléphone" class="contact-icon">
            <span>+229 97 00 00 93 / 69 66 54 78 / 21 60 38 80</span>
        </div>
        <div class="contact-item">
            <img src="{{ public_path('images/mail1.png') }}" alt="Email" class="contact-icon">
            <span>contact@inov2b.com</span>
        </div>
    </div>

    {{-- Bloc de droite doit être à droite et en blanc et contiendra les informations légales --}}
    <div class="footer-block footer-right-block">
        <p class="legal-info-line">
            <span class="footer-label">RCCM RB/ABC/1BB/2319</span>
            <span class="footer-separator">•</span>
            <span class="footer-label">IFU 3201810370598</span>
        </p>
        <p class="address-line">
            Abomey-Calavi qtier Arconville, Parcelle 416A lot 22 Maison ALEMOU
        </p>
        <p class="copyright-line">
            © {{ date('Y') }} INOV'2B. Tous droits réservés.
        </p>
    </div>

</div>