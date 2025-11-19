# Bonjour, {{ $client_name }}

Nous espérons que ce message vous trouve en bonne santé.

<x-mail::panel>
    **Objet :** {{ $subject }}
</x-mail::panel>

{!! nl2br(e($content)) !!}

Cordialement,  
L'équipe {{ config('app.name') }}
