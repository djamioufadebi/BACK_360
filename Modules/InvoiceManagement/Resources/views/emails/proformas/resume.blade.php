<x-mail::message>
# Bonjour {{ $client }},

Nous vous informons que votre facture proforma a bien été générée.

Vous trouverez ci-dessous, le lien pour accéder à ladite proforma. Il récapitule le détail des produits/services commandés pour un montant total de {{ $total_amount_ttc }} F CFA.

Cette facture proforma vous sert de devis détaillé. Pour mofifier ou valider votre commande et la transformer en facture, merci de cliquer sur le lien ci-dessous.

Nous vous remercions pour votre confiance.


<x-mail::button :url="$link">
Accéder à la proforma
</x-mail::button>


Si vous n'avez pas initié cette opération, vous pouvez ignorer cet e-mail en toute sécurité.

Merci de faire confiance à notre plateforme.

Cordialement,
L'équipe {{ config('app.name') }}
</x-mail::message>