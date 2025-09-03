<x-mail::message>
# Hello, you have got an enquiry

<h3>Nom: {{$data['nom']}}</h3>
<h3>Email: {{$data['emal']}}</h3>
<h3>Sujet: {{$data['sujet']}}</h3>
<h3>Message: {{$data['message']}}</h3>

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
