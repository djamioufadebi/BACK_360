{{-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification : {{ ucfirst(str_replace('_', ' ', $data['action'])) }} - Note de Service INOV360</title>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
        .header { background: #2c3e50; color: white; text-align: center; padding: 10px; }
        .header img { max-height: 50px; }
        h1 { color: #2c3e50; font-size: 24px; margin: 20px 0 10px; }
        p { margin: 10px 0; }
        .content { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        a { color: #3498db; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
        .footer { font-size: 12px; color: #7f8c8d; text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>INOV360 - Note de Service</h2>
        </div>
        <div class="content">
            <h1>Bonjour {{ $data['employee_name'] }},</h1>
            @if ($data['action'] === 'added')
                <p>Nous vous informons que vous avez été ajouté(e) en tant que destinataire de la note de service : <strong>{{ $data['note_title'] }}</strong>.</p>
            @elseif ($data['action'] === 'removed')
                <p>Nous vous informons que vous avez été retiré(e) de la liste des destinataires de la note de service : <strong>{{ $data['note_title'] }}</strong>.</p>
            @elseif ($data['action'] === 'published')
                <p>Nous vous informons que la note de service : <strong>{{ $data['note_title'] }}</strong> a été publiée.</p>
            @endif
            
            @if ($data['action'] === 'added')
                <p>Vous avez été ajouté(e) en tant que destinataire. Voici le contenu de la note :</p>
                <p><em>{{ $data['content'] }}</em></p>
                <p>Pour consulter la note complète, cliquez sur ce lien : <a href="{{ $data['url'] }}">Voir la note</a></p>
            @elseif ($data['action'] === 'removed')
                <p>Vous avez été retiré(e) de la liste des destinataires de cette note.</p>
            @elseif ($data['action'] === 'published')
                <p>Cette note a été publiée le <strong>{{ $data['published_at'] ?? 'non spécifié' }}</strong>.</p>
                <p>Elle expirera le <strong>{{ $data['expiration_date'] ?? 'non spécifié' }}</strong>.</p>
                <p>Voici le contenu de la note :</p>
                <p><em>{{ $data['content'] }}</em></p>
                <p>Pour consulter la note complète, cliquez sur ce lien : <a href="{{ $data['url'] }}">Voir la note</a></p>
            @endif
        </div>
        <div class="footer">
            <p>Cet e-mail a été envoyé automatiquement par INOV360. Ne répondez pas directement à cet e-mail.</p>
            <p>Pour toute question, contactez le support à <a href="mailto:inov360@site-client.shop">inov360@site-client.shop</a> | <a href="https://site-client.shop">Visitez notre site</a></p>
            <p>&copy; {{ date('Y') }} INOV360. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification : {{ ucfirst(str_replace('_', ' ', $data['action'])) }} - Note de Service INOV360</title>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
        .header { background: #2c3e50; color: white; text-align: center; padding: 10px; }
        .header img { max-height: 50px; }
        h1 { color: #2c3e50; font-size: 24px; margin: 20px 0 10px; }
        p { margin: 10px 0; }
        .content { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        a { color: #3498db; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
        .footer { font-size: 12px; color: #7f8c8d; text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>INOV360 - Note de Service</h2>
        </div>
        <div class="content">
            <h1>Bonjour {{ $data['employee_name'] }},</h1>
            @if ($data['action'] === 'added')
                <p>Nous vous informons que vous avez été ajouté(e) en tant que destinataire de la note de service : <strong>{{ $data['note_title'] }}</strong>.</p>
            @elseif ($data['action'] === 'removed')
                <p>Nous vous informons que vous avez été retiré(e) de la liste des destinataires de la note de service : <strong>{{ $data['note_title'] }}</strong>.</p>
            @elseif ($data['action'] === 'published')
                <p>Nous vous informons que la note de service : <strong>{{ $data['note_title'] }}</strong> a été publiée.</p>
                <p>Voici le contenu de la note :</p>
                <p>{!! substr($data['content'], 0, 50) !!}</p>
                <p>Pour consulter la note complète, cliquez sur ce lien : <a href="{{ $data['url'] }}">Voir la note</a></p>
            @elseif ($data['action'] === 'cancelled')
                <p>Nous vous informons que la note de service : <strong>{{ $data['note_title'] }}</strong> a été annulée.</p>
                <p>Voici l'observation :</p>
                <p>{!!  substr($data['observation'], 0, 50) !!}</p>
            @endif
            
            @if ($data['action'] === 'added')
                <p>Vous avez été ajouté(e) en tant que destinataire. Voici le contenu de la note :</p>
                <p>{!! substr($data['content'], 0, 50) !!}</p>
                {{-- <p>Pour consulter la note complète, cliquez sur ce lien : <a href="{{ $data['url'] }}">Voir la note</a></p> --}}
            @elseif ($data['action'] === 'removed')
                <p>Vous avez été retiré(e) de la liste des destinataires de cette note.</p>
            @elseif ($data['action'] === 'published')
                <p>Cette note a été publiée le <strong>{{ $data['published_at'] ?? 'non spécifié' }}</strong>.</p>
                <p>Elle expirera le <strong>{{ $data['expiration_date'] ?? 'non spécifié' }}</strong>.</p>
                <p>Voici le contenu de la note :</p>
                <p>{!! substr($data['content'], 0, 50) !!}</p>
                {{-- <p>Pour consulter la note complète, cliquez sur ce lien : <a href="{{ $data['url'] }}">Voir la note</a></p> --}}
            @elseif ($data['action'] === 'cancelled')
                <p>Cette note a été annulée.</p>
                <p>{!! substr($data['observation'], 0, 50) !!}</p>
            @endif
            {{-- Lien du fichier s'il y en a un --}}
            @if ($data['document_path'])
                <p>Pour consulter le fichier, cliquez sur ce lien : <a href="{{ $data['document_path'] }}">Voir le fichier</a></p>
            @endif
        </div>
        <div class="footer">
            <p>Cet e-mail a été envoyé automatiquement par INOV360. Ne répondez pas directement à cet e-mail.</p>
            <p>Pour toute question, contactez le support à <a href="mailto:inov360@site-client.shop">inov360@site-client.shop</a> | <a href="https://site-client.shop">Visitez notre site</a></p>
            <p>&copy; {{ date('Y') }} INOV360. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
