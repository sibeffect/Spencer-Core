<p><strong>Nom :</strong> {{ $lastName }}</p>
<p><strong>Prénom :</strong> {{ $firstName }}</p>
<p><strong>Email :</strong> {{ $email }}</p>
<p><strong>Téléphone :</strong> {{ $phone }}</p>
<p><strong>Sujet :</strong> {{ $topic }}</p>
<p><strong>Message :</strong></p>
<p>{!! nl2br(e($body)) !!}</p>
