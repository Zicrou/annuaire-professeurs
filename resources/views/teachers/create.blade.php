@extends('layouts.app')
@section('title', 'Ajouter un professeur')
@section('content')
<div class="form-card"><div class="form-head"><div class="eyebrow">Annuaire académique</div><h1>Ajouter un professeur</h1><p>Renseignez ses coordonnées, son domaine et ses diplômes.</p></div>
@if($errors->any())<div class="notice">Certains champs sont à corriger. Vérifiez les informations signalées ci-dessous.</div>@endif
<form method="POST" action="{{ route('teachers.store') }}">@csrf<div class="form-grid">
<div class="field"><label for="first_name">Prénom *</label><input id="first_name" name="first_name" value="{{ old('first_name') }}" required maxlength="100" autocomplete="given-name">@error('first_name')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="last_name">Nom *</label><input id="last_name" name="last_name" value="{{ old('last_name') }}" required maxlength="100" autocomplete="family-name">@error('last_name')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="phone">Téléphone</label><input id="phone" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel">@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="domain">Domaine d’enseignement *</label><input id="domain" name="domain" value="{{ old('domain') }}" required maxlength="120" placeholder="Ex. Mathématiques">@error('domain')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field"><label for="institution">Établissement</label><input id="institution" name="institution" value="{{ old('institution') }}" maxlength="180" placeholder="Ex. Lycée ou université">@error('institution')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field full"><label for="diplomas">Diplômes et qualifications *</label><textarea id="diplomas" name="diplomas" required maxlength="5000" placeholder="Un diplôme par ligne :
Master en… — Université… (année)">{{ old('diplomas') }}</textarea><span class="hint">Indiquez le diplôme, l’établissement et éventuellement l’année.</span>@error('diplomas')<span class="error">{{ $message }}</span>@enderror</div>
<div class="field full"><label for="bio">Présentation</label><textarea id="bio" name="bio" maxlength="5000" placeholder="Expérience, spécialités ou autres informations utiles…">{{ old('bio') }}</textarea>@error('bio')<span class="error">{{ $message }}</span>@enderror</div>
</div><div class="form-actions"><a class="back" href="{{ route('teachers.index') }}">← Retour à l’annuaire</a><button type="submit" class="button">Enregistrer le professeur</button></div></form></div>
@endsection
