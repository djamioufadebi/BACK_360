<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification de mise à jour de la Note de Service</title>
</head>
<body>
<h1>Bonjour {{ $data['employee_name'] }},</h1>
    <p>Une mise à jour a été effectuée concernant la note : <strong>{{ $data['note_title'] }}</strong>.</p>
    @if ($data['action'] === 'added')
        <p>Vous avez été ajouté comme destinataire. Contenu : {{ $data['content'] }}</p>
        <p><a href="{{ $data['url'] }}">Voir la note</a></p>
    @elseif ($data['action'] === 'removed')
        <p>Vous avez été retiré comme destinataire.</p>
    @endif
</body>
</html>