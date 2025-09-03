<!DOCTYPE html>
<html>
<head>
    <title>Gestion d'achat</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" >
</head>
<style>
    body{
        padding:15px;
        border-width: 2px;
    }
    h2{
        text-align:center;
        line-height: 1em;
    }
   h3{
    text-align:center;
   }
   .p4{
    text-align:center;
   }
    span{
        color:blue;
        text-decoration:underline;
    }
    
    div {
      text-align: center;
    }
    #signature{
       float: right;
    }
    .p2{
        text-align:right;
    }

th, td{
   border-bottom: 1px solid black;
   text-align: center;
}
table{
   
    width: 100%;
}

.foot{
    text-align:center;
}
hr{
    color: silver;
    
}
</style>
<body>
<div>
 <img  src="{{'data:image/png;base64,'.base64_encode(file_get_contents(public_path('back_auth/assets/images/Bc1.jpg')))}}" style="width:180px; height: auto;">
</div>
<p class="p4">341, Angle Delmas 77 et Autoroute de Delmas.<br/>
Téléphone: +(509) 41 96 95 04 <br/>
Email: contact@purebienetreclinique.com
<hr>
</p>

<br/>
 
<p>
     {{ $name }} <br/>
    {{ $email }} <br/>
    {{ $adresse }} <br/>
    +(509) {{ $telephone }}
</p>
<br>
<p class="p4"><strong>Réponse à votre demande</strong></p>
<br>
<p>Bonjour,<br><br>
                    Nous vous confirmons votre rendez-vous pédiatrique prévu le {{ $date_appointment." à ".$time_appointment  }} à la Clinique Bien-Être.
                    Merci d’avoir pris rendez-vous avec nous. <br><br/>
                    Bien cordialement,
                    L’équipe de la Clinique Bien-Être.
                    </p>
<br><br>
<br><br><br>
<p class="p2">
    Fait à Delmas 77, le {{ \Carbon\Carbon::now()->isoFormat('LL') }}
</p>


    </body>
    </html>


                           
                                     