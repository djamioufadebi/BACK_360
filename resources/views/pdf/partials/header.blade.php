
{{-- <header class="header">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 60%; vertical-align: top;">
                    @php
                    $imagePath = public_path('images/innov2b1.png');
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageSrc = 'data:image/png;base64,' . $imageData;
                    @endphp
                    <img src="{{ $imageSrc }}" alt="Logo" style="width:120px;"> <br>
                </td>
                <td style="width: 30%; vertical-align: top;">
                    <p style="font-size: 12px; font-weight: bold;  line-height: 1.4; margin: 0;">
                        Energie électrique, Télécoms<br>
                        Forage et adduction d'eau<br>
                        BTP et Formation
                    </p>
                </td>
                <td style="width: 30%; vertical-align: top; text-align: right;">
                    <div style="margin-bottom: 15px;">
                        <img src="{{ public_path('images/human1.png') }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        <img src="{{ public_path('images/interup1.png') }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        <img src="{{ public_path('images/grille1.png') }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        <img src="{{ public_path('images/wifi1.png') }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                    </div>
                   
                </td>
            </tr>
        </table>
        <div style="margin-top: 30px;">
         <p style="font-size: 12px; margin: 0; text-align: right;">Abomey-Calavi, le 04 octobre 2024</p>
        </div>
        <div style="margin-top: 30px;">
            <p style="font-size: 12px; margin: 0;"><strong>N° :</strong> /24/INOV'2B/Pr/AD/SAF/RH-AJ/SA</p>
        </div>
</header> --}}
<header class="header">
    <table style="width: 100%; border-collapse: collapse; vertical-align: top;">
        <tbody>
            <tr>
                <td style="width: 65%; padding: 0;">
                     @php
                    $imagePath = public_path('images/innov2b1.png');
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageSrc = 'data:image/png;base64,' . $imageData;
                    @endphp
                    <img src="{{ $imageSrc }}" alt="Logo" style="width:120px;"> <br>
                    <p style="font-size: 11px; font-weight: bold; line-height: 1.4; margin: 0;">
                        Energie électrique, Télécoms<br>
                        Forage et adduction d'eau<br>
                        BTP et Formation
                    </p>
                </td>

                <td style="width: 35%; text-align: right; padding: 0;">
                    <div style="margin-bottom: 15px;">
                        @php
                        $imagePath = public_path('images/human1.png');
                        $imageData = base64_encode(file_get_contents($imagePath));
                        $imageSrc = 'data:image/png;base64,' . $imageData;
                        @endphp
                        <img src="{{ $imageSrc }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        @php
                        $imagePath = public_path('images/interup1.png');
                        $imageData = base64_encode(file_get_contents($imagePath));
                        $imageSrc = 'data:image/png;base64,' . $imageData;
                        @endphp
                        <img src="{{ $imageSrc }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        @php
                        $imagePath = public_path('images/grille1.png');
                        $imageData = base64_encode(file_get_contents($imagePath));
                        $imageSrc = 'data:image/png;base64,' . $imageData;
                        @endphp
                        <img src="{{ $imageSrc }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        @php
                        $imagePath = public_path('images/wifi1.png');
                        $imageData = base64_encode(file_get_contents($imagePath));
                        $imageSrc = 'data:image/png;base64,' . $imageData;
                        @endphp
                        <img src="{{ $imageSrc }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                    </div>
                    <p style="font-size: 12px; margin: 0;">

                        Abomey-Calavi, le {{ now()->format('d F Y') }}
                    </p>
                </td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px;">
        <p style="font-size: 12px; margin: 0;"><strong>N° :</strong> /24/INOV'2B/Pr/AD/SAF/RH-AJ/SA</p>
    </div>
</header>