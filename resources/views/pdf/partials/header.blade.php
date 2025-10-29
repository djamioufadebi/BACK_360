
<header class="header">
    @php
        // Encodage Base64 d'une image du dossier public
        $b64 = function (string $relPath): string {
            $path = public_path($relPath);
            if (!is_file($path)) return '';
            $mime = function_exists('mime_content_type') ? mime_content_type($path) : 'image/png';
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        };

        $logoSrc     = $b64('images/innov2b1.png');
        $icons       = ['images/human1.png','images/interup1.png','images/grille1.png','images/wifi1.png'];
        $iconStyle   = 'height: 24px; margin-left: 8px;';
        $taglineStyle = 'font-size: 11px; font-weight: bold; line-height: 1.4; margin: 0;';
    @endphp

    <table style="width: 100%; border-collapse: collapse; vertical-align: top;">
        <tbody>
            <tr>
                <td style="width: 60%; padding: 0;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 130px; vertical-align: middle; white-space: nowrap;">
                                @if($logoSrc !== '')
                                    <img src="{{ $logoSrc }}" alt="Logo" style="width:120px;">
                                @endif
                            </td>
                            <td style="vertical-align: middle; padding-left: 30px; padding-right: 30px;">
                                <p style="{{ $taglineStyle }}">
                                    Energie électrique, Télécoms<br>
                                    Forage et adduction d'eau<br>
                                    BTP et Formation
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>

                <td style="width: 40%; text-align: right; padding: 0;">
                    <div style="margin-bottom: 15px;">
                        @foreach ($icons as $icon)
                            @php $src = $b64($icon); @endphp
                            @if($src !== '')
                                <img src="{{ $src }}" alt="Icon" style="{{ $iconStyle }}">
                            @endif
                        @endforeach
                    </div>
                    <p style="font-size: 12px; margin: 0;">
                        Abomey-Calavi, le {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('D MMMM YYYY') }}
                    </p>
                </td>
            </tr>
        </tbody>
    </table>

    {{-- <div style="margin-top: 30px;">
        <p style="font-size: 12px; margin: 0;"><strong>N° :</strong> /24/INOV'2B/Pr/AD/SAF/RH-AJ/SA</p>
    </div> --}}
</header>




