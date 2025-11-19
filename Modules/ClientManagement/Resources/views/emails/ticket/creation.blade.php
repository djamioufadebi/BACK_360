@component('mail::message')
# Un nouveau ticket a été émis !

Bonjour,

Un nouveau ticket vient d'être créé par un client. Voici les détails :

- **Référence** : {{ $ticket->reference }}
- **Sujet** : {{ $ticket->object }}
- **Priorité** : {{ $ticket->priority }}
- **Département** : {{ $ticket->department->name }}

### Description du ticket :
{{ $ticket->description }}


@endcomponent

Merci,<br>
L'équipe {{ config('app.name') }}
@endcomponent