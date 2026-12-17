@extends('layouts.app')
@section('title', $teacher->full_name)
@section('content')
<div style="margin-bottom:20px"><a class="back" href="{{ route('teachers.index') }}">← Retour à l’annuaire</a></div>
<div class="profile">@auth @if((int) auth()->id() === (int) $teacher->user_id)<div style="display:flex;justify-content:flex-end;margin-bottom:14px"><a class="button" href="{{ route('teachers.edit', $teacher) }}">Modifier ma fiche</a></div>@endif @endauth<div class="profile-head"><span class="avatar large">{{ mb_strtoupper(mb_substr($teacher->first_name, 0, 1).mb_substr($teacher->last_name, 0, 1)) }}</span><div><h1>{{ $teacher->full_name }}</h1><p>{{ $teacher->domain }}</p></div></div>
<div class="section"><h2>Informations</h2><div class="detail-grid"><div><div class="detail-label">Domaine</div><div class="detail-value">{{ $teacher->domain }}</div></div><div><div class="detail-label">A déjà enseigné dans un établissement</div><div class="detail-value">{{ $teacher->has_taught_before ? 'Oui' : 'Non' }}</div></div>@if($teacher->annee_experience_label)<div><div class="detail-label">Années d’expérience</div><div class="detail-value">{{ $teacher->annee_experience_label }}</div></div>@endif @if($teacher->institution)<div><div class="detail-label">Établissement</div><div class="detail-value">{{ $teacher->institution }}</div></div>@endif @if($teacher->email)<div><div class="detail-label">E-mail</div><div class="detail-value"><a href="mailto:{{ $teacher->email }}">{{ $teacher->email }}</a></div></div>@endif @if($teacher->phone)<div><div class="detail-label">Téléphone</div><div class="detail-value"><a href="tel:{{ $teacher->phone }}">{{ $teacher->phone }}</a></div></div>@endif</div></div>
<div class="section"><h2>Diplômes et qualifications</h2><div class="detail-value">{{ $teacher->diplomas }}</div></div>
@if($teacher->bio)<div class="section"><h2>Présentation</h2><div class="detail-value">{{ $teacher->bio }}</div></div>@endif
</div>
@endsection
