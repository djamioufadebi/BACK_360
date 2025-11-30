<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Notification : Nouvelle assignation de tâche - INOV360</title>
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
        .btn {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            cursor: pointer;
            border: 1px solid transparent;
            border-radius: 4px;
            background-color: #3498db;
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
    <h2>Bonjour {{ $employee->first_name }},</h2>

    <p>
        Une nouvelle tâche vous a été assignée.
    </p>

    <ul>
        <li><strong>Sujet :</strong> {{ $task->name }}</li>
        <li><strong>Description :</strong> {{ $task->description }}</li>
        <li><strong>Priorité :</strong> {{ $task->priority }}</li>
        <li><strong>Délai de fin :</strong> <strong style="color: red;">{{ $task->due_on->format('d/m/Y à H:i') }}</strong></li>
    </ul>

    <p>
        Veuillez vous connecter à la plateforme pour prendre en charge cette tâche.
        <a href="{{ config('bp.tasks_url') }}{{ $task->uuid }}" class="btn">Voir la tâche</a>
        
    </p>
    <div class="footer">
        <p>Cet e-mail a été envoyé automatiquement par INOV360. Ne répondez pas directement à cet e-mail.</p>
        <p>Pour toute question, contactez le support à <a href="mailto:inov360@site-client.shop">inov360@site-client.shop</a> | <a href="https://site-client.shop">Visitez notre site</a></p>
        <p>&copy; {{ date('Y') }} INOV360. Tous droits réservés.</p>
    </div>
    </div>
</body>
</html>