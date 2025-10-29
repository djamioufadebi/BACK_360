<header class="header">
    <table style="width: 100%; border-collapse: collapse; vertical-align: top;">
        <tbody>
            <tr>
                <td style="width: 50%; padding: 0;">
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

                <td style="width: 50%; text-align: right; padding: 0;">
                    @php
                     $imagePath = public_path('images/human1.png');
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageSrcHuman = 'data:image/png;base64,' . $imageData;
                    @endphp
                    @php
                     $imagePath = public_path('images/interup1.png');
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageSrcInterup = 'data:image/png;base64,' . $imageData;
                    @endphp
                    @php
                     $imagePath = public_path('images/grille1.png');
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageSrcGrille = 'data:image/png;base64,' . $imageData;
                    @endphp
                    @php
                     $imagePath = public_path('images/wifi1.png');
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageSrcWifi = 'data:image/png;base64,' . $imageData;
                    @endphp
                    <div style="margin-bottom: 15px;">
                        <img src="{{ $imageSrcHuman }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        <img src="{{ $imageSrcInterup }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        <img src="{{ $imageSrcGrille }}" alt="Icon" style="height: 24px; margin-left: 8px;">
                        <img src="{{ $imageSrcWifi }}" alt="Icon" style="height: 24px; margin-left: 8px;">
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


