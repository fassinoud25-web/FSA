@php($estModification = $matiere->exists)

<form method="POST" action="{{ $estModification ? route('admin.matieres.update', $matiere) : route('admin.matieres.store') }}">
    @csrf
    @if ($estModification)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="nom" class="form-label">Nom de la matière</label>
        <input type="text" id="nom" name="nom" required autofocus
               value="{{ old('nom', $matiere->nom) }}"
               class="form-control @error('nom') is-invalid @enderror">
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="code" class="form-label">Code</label>
        <input type="text" id="code" name="code" required
               value="{{ old('code', $matiere->code) }}"
               class="form-control @error('code') is-invalid @enderror"
               aria-describedby="code-help">
        <div id="code-help" class="form-text">Lettres majuscules, chiffres et tirets uniquement.</div>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description (facultative)</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $matiere->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <fieldset class="mb-3">
        <legend class="form-label fs-6">Filières concernées</legend>
        @forelse ($filieres as $id => $nom)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="filieres[]" value="{{ $id }}"
                       id="filiere-{{ $id }}"
                       @checked(in_array((string) $id, $selectedFilieres, true))>
                <label class="form-check-label" for="filiere-{{ $id }}">{{ $nom }}</label>
            </div>
        @empty
            <p class="text-body-secondary small">Créez d'abord une filière pour l'associer à cette matière.</p>
        @endforelse
        @error('filieres')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
        @error('filieres.*')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </fieldset>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $estModification ? 'Enregistrer' : 'Créer la matière' }}</button>
        <a href="{{ route('admin.matieres.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>
