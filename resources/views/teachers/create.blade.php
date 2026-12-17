@extends('layouts.app')

@section('title', !empty($editing) ? 'Modifier ma fiche' : 'Créer ma fiche')

@section('content')
    <div class="form-card">
        <div class="form-head">
            <div class="eyebrow">Annuaire académique</div>
            <h1>
                {{ !empty($editing) ? 'Modifier ma fiche professeur' : 'Créer ma fiche professeur' }}
            </h1>
            <p>Renseignez vos coordonnées, votre domaine et vos diplômes.</p>
        </div>

        @if ($errors->any())
            <div class="notice">
                Certains champs sont à corriger. Vérifiez les informations signalées ci-dessous.
            </div>
        @endif

        <form
            method="POST"
            action="{{ !empty($editing) ? route('teachers.update', $teacher) : route('teachers.store') }}"
        >
            @csrf

            @if (!empty($editing))
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="field">
                    <label for="first_name">Prénom *</label>
                    <input
                        id="first_name"
                        name="first_name"
                        value="{{ old('first_name', $teacher?->first_name) }}"
                        required
                        maxlength="100"
                        autocomplete="given-name"
                    >
                    @error('first_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="last_name">Nom *</label>
                    <input
                        id="last_name"
                        name="last_name"
                        value="{{ old('last_name', $teacher?->last_name) }}"
                        required
                        maxlength="100"
                        autocomplete="family-name"
                    >
                    @error('last_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Adresse e-mail</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $teacher?->email ?? auth()->user()->email) }}"
                        maxlength="255"
                        autocomplete="email"
                    >
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="phone">Téléphone</label>
                    <input
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $teacher?->phone) }}"
                        maxlength="40"
                        autocomplete="tel"
                    >
                    @error('phone')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="domain">Domaine d’enseignement *</label>
                    <input
                        id="domain"
                        name="domain"
                        value="{{ old('domain', $teacher?->domain) }}"
                        required
                        maxlength="120"
                        placeholder="Ex. Mathématiques"
                    >
                    @error('domain')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="institution">Établissement</label>
                    <input
                        id="institution"
                        name="institution"
                        value="{{ old('institution', $teacher?->institution) }}"
                        maxlength="180"
                        placeholder="Ex. Lycée ou université"
                    >
                    @error('institution')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>


                <div class="field full">
                    <label for="has_taught_before">
                        Avez-vous déjà enseigné dans un établissement ?
                    </label>

                    <div>
                        <input type="hidden" name="has_taught_before" value="0">

                        <label
                            for="has_taught_before"
                            style="display: inline-flex; align-items: center; gap: 8px; font-weight: 400"
                        >
                            <input
                                id="has_taught_before"
                                name="has_taught_before"
                                type="checkbox"
                                value="1"
                                style="width: auto; padding: 0; accent-color: var(--green)"
                                @checked(old('has_taught_before', $teacher?->has_taught_before ?? false))
                            >
                            Oui
                        </label>

                        <div class="hint">Laissez la case décochée pour répondre non.</div>
                    </div>

                    @error('has_taught_before')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>


                <div class="field">
                    <label for="annee_experience">Années d’expérience</label>
                    <select
                        id="annee_experience"
                        name="annee_experience">
                        <option value="">Sélectionnez vos années d'expérience</option>
                        @foreach (\App\Models\Teacher::EXPERIENCE_OPTIONS as $value => $label)
                            <option value="{{ $value }}" @selected(old('annee_experience', $teacher?->annee_experience) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('annee_experience')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>


                <div class="field full">
                    <label for="diplomas">Diplômes et qualifications *</label>
                    <textarea
                        id="diplomas"
                        name="diplomas"
                        required
                        maxlength="5000"
                        placeholder="Un diplôme par ligne :
                                        Master en… — Université… (année)"
                    >{{ old('diplomas', $teacher?->diplomas) }}</textarea>
                    <span class="hint">
                        Indiquez le diplôme, l’établissement et éventuellement l’année.
                    </span>
                    @error('diplomas')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field full">
                    <label for="bio">Présentation</label>
                    <textarea
                        id="bio"
                        name="bio"
                        maxlength="5000"
                        placeholder="Expérience, spécialités ou autres informations utiles…"
                    >{{ old('bio', $teacher?->bio) }}</textarea>
                    @error('bio')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="back" href="{{ route('teachers.index') }}">← Annuler</a>
                <button type="submit" class="button">
                    {{ !empty($editing) ? 'Enregistrer les modifications' : 'Publier ma fiche' }}
                </button>
            </div>
        </form>
    </div>
@endsection
