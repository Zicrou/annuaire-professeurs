@extends('layouts.guest')
@section('title', 'Connexion')
@section('content')
<div class="eyebrow">Espace enseignant</div><h1>Connexion</h1><p class="lead">Connectez-vous pour gérer votre fiche professeur.</p>
@if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
@if($errors->any())<div class="notice">Les informations de connexion sont incorrectes ou incomplètes.</div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
<div class="field"><label for="email">Adresse e-mail</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="password">Mot de passe</label><input id="password" type="password" name="password" required autocomplete="current-password">@error('password')<span class="error">{{ $message }}</span>@enderror</div>
<div class="row"><label><input type="checkbox" name="remember"> Se souvenir de moi</label><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></div>
<button class="button submit" type="submit">Se connecter</button></form>
<p class="muted">Vous êtes professeur ? <a href="{{ route('register') }}">Créer un compte</a></p><a class="back" href="{{ route('teachers.index') }}">← Revenir à l’annuaire public</a>
@endsection
