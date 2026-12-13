@extends('layouts.guest')
@section('title', 'Réinitialiser le mot de passe')
@section('content')<div class="eyebrow">Espace enseignant</div><h1>Mot de passe oublié</h1><p class="lead">Saisissez l’adresse liée à votre compte pour recevoir un lien de réinitialisation.</p>@if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('password.email') }}">@csrf<div class="field"><label for="email">Adresse e-mail</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<span class="error">{{ $message }}</span>@enderror</div><button class="button submit" type="submit">Envoyer le lien</button></form><a class="back" href="{{ route('login') }}">← Retour à la connexion</a>@endsection
