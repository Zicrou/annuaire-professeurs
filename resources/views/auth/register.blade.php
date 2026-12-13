@extends('layouts.guest')
@section('title', 'Inscription professeur')
@section('content')
<div class="eyebrow">Espace enseignant</div><h1>Créer un compte professeur</h1><p class="lead">Inscrivez-vous pour ajouter votre fiche à l’annuaire.</p>
@if($errors->any())<div class="notice">Vérifiez les informations signalées ci-dessous.</div>@endif
<form method="POST" action="{{ route('register') }}">@csrf
<div class="field"><label for="name">Nom complet</label><input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">@error('name')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="email">Adresse e-mail</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="password">Mot de passe</label><input id="password" type="password" name="password" required autocomplete="new-password">@error('password')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="password_confirmation">Confirmer le mot de passe</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
<button class="button submit" type="submit">Créer mon compte</button></form>
<p class="muted">Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p><a class="back" href="{{ route('teachers.index') }}">← Revenir à l’annuaire public</a>
@endsection
