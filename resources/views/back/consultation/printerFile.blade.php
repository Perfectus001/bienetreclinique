{{-- resources/views/back/consultation/printerFile.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Lettre de confirmation</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 40px;
            line-height: 1.6;
            font-size: 14px;
        }
        .header-info {
            text-align: center;
            margin-bottom: 20px;
        }
        .header-info img {
            margin-bottom: 10px;
        }
        .header-info p {
            font-size: 13px;
            margin: 0;
            line-height: 1.4;
        }
        hr {
            margin-top: 10px;
            margin-bottom: 30px;
        }
        .date {
            text-align: right;
            margin-bottom: 20px;
        }
        .subject {
            font-weight: bold;
            margin-bottom: 20px;
        }
        .content {
            margin-bottom: 40px;
            text-align: justify;
        }
        footer {
            text-align: center;
            margin-top: 50px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    {{-- En-tête --}}
    <div class="header-info">
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('back_auth/assets/images/Bc1.jpg'))) }}" style="width:180px; height:auto;">
        <p>
            341, Angle Delmas 77 et Autoroute de Delmas.<br/>
            Téléphone: +(509) 41 96 95 04 <br/>
            Email: contact@purebienetreclinique.com
        </p>
        <hr>
    </div>

    {{-- Corps de la lettre --}}
    <div class="date">
        Delmas, le {{ \Carbon\Carbon::now()->isoFormat('LL') }}
    </div>

    <div class="subject">
        Objet : Confirmation de rendez-vous pédiatrique
    </div>

    <div class="content">
        Madame, Monsieur, <br><br>

        Par la présente, nous avons le plaisir de vous confirmer le rendez-vous pédiatrique de l’enfant 
        {{ $child->first_name }} {{ $child->last_name }}
        @if($child->guardian && $child->guardian->user)
            sous la responsabilité de Mr/Mme {{ $child->guardian->full_name }}
        @endif
        le {{ \Carbon\Carbon::parse($consultation->appointment_date)->format('d/m/Y') }}
        à {{ \Carbon\Carbon::parse($consultation->appointment_time)->format('H:i') }}, 
        pour: {{ $consultation->reason }}. <br><br>

        Nous vous prions de bien vouloir vous présenter à la Clinique Bien-Être à la date et à l’heure indiquées. <br><br>

        Nous vous remercions de la confiance que vous accordez à notre établissement et restons à votre disposition pour toute information complémentaire. <br><br>

        Veuillez agréer, Madame, Monsieur, l’expression de nos salutations distinguées. <br>
    </div>

    {{-- Bas de page --}}
    <footer>
        <strong>L’équipe de la Clinique Bien-Être</strong>
    </footer>
</body>
</html>
