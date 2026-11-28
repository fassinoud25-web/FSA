@php($estModification = $filiere->exists)

<form method="POST" action="{{ $estModification ? route('admin.filieres.update', $filiere) : route('admin.filieres.store') }}">
    @csrf
    @if ($estModification)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="nom" class="form-label">Nom de la filière</label>
        <input type="text" id="nom" name="nom" required autofocus
               value="{{ old('nom', $filiere->nom) }}"
               class="form-control @error('nom') is-invalid @enderror">
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="slug" class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" required
               value="{{ old('slug', $filiere->slug) }}"
               class="form-control @error('slug') is-invalid @enderror"
               aria-describedby="slug-help">
        <div id="slug-help" class="form-text">Lettres minuscules, chiffres et tirets uniquement.</div>
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description (facultative)</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $filiere->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $estModification ? 'Enregistrer' : 'Créer la filière' }}</button>
        <a href="{{ route('admin.filieres.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>
