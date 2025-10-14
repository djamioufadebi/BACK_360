<div class="header-content">
    <div class="header-left">
        {{-- {{ public_path('images/inov2b_logo.png') }}, {{ asset('assets/images/innov2b1.jpg') }}--}}
        <img src="{{ public_path('assets/images/inov2b_logo.png') }}" alt="INOV'2B Logo">
        <p>Energie électrique, Télécoms<br>Forage et adduction d'eau<br>BTP et Formation</p>
    </div>
    <div class="header-right">
        <div class="icons">
            {{-- Ajoutez des icônes ici si vous les avez en fichiers image --}}
            <img src="{{ public_path('assets/images/human1.png') }}" alt="Energy">
            <img src="{{ public_path('assets/images/phone.png') }}" alt="Telecom">
            <img src="{{ public_path('assets/images/phone.png') }}" alt="Telecom">
        </div>
        {{-- <p>Abomey-Calavi, le {{ $report_date }}</p> --}}
        {{-- <p>N° : /24/INOV'2B/Pr/AD/SAF/RH-AJ/SA</p> --}}
        <!-- numéro doit être dynamique -->
        {{-- <p>N° : {{ $report_number }}</p> --}}
    </div>
</div>