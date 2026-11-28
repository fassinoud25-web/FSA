@php($estModification = $epreuve->exists)

@if ($associations->isEmpty())
    <div class="alert alert-warning">
        Créez d'abord une matière et associez-la à une filière avant d'ajouter une épreuve.
    </div>
@endif

<form method="POST" action="{{ $estModification ? route('admin.epreuves.update', $epreuve) : route('admin.epreuves.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if ($estModification)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="filiere_matiere_id" class="form-label">Filière et matière</label>
        <select id="filiere_matiere_id" name="filiere_matiere_id" required
                class="form-select @error('filiere_matiere_id') is-invalid @enderror"
                @disabled($associations->isEmpty())>
            <option value="">— Choisir —</option>
            @foreach ($associations as $association)
                <option value="{{ $association->id }}"
                        @selected((string) old('filiere_matiere_id', $epreuve->filiere_matiere_id) === (string) $association->id)>
                    {{ $association->filiere->nom }} — {{ $association->matiere->nom }} ({{ $association->matiere->code }})
                </option>
            @endforeach
        </select>
        @error('filiere_matiere_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="titre" class="form-label">Titre de l'épreuve</label>
        <input type="text" id="titre" name="titre" required autofocus
               value="{{ old('titre', $epreuve->titre) }}"
               class="form-control @error('titre') is-invalid @enderror">
        @error('titre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="annee" class="form-label">Année</label>
        <input type="number" id="annee" name="annee" required min="1900" max="{{ now()->year + 1 }}"
               value="{{ old('annee', $epreuve->annee) }}"
               class="form-control @error('annee') is-invalid @enderror">
        @error('annee')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="niveau" class="form-label">Niveau</label>
        <select id="niveau" name="niveau" required
                class="form-select @error('niveau') is-invalid @enderror">
            @foreach ($niveaux as $valeur => $libelle)
                <option value="{{ $valeur }}"
                        @selected(old('niveau', $epreuve->niveau?->value) === $valeur)>
                    {{ $libelle }}
                </option>
            @endforeach
        </select>
        @error('niveau')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="fichier" class="form-label">Fichier PDF</label>
        <input type="file" id="fichier" name="fichier" accept="application/pdf,.pdf"
               class="form-control @error('fichier') is-invalid @enderror"
               @if (! $estModification) required @endif>
        <div class="form-text">Taille maximale : 20 Mo. Laissez vide pour conserver le fichier actuel.</div>
        @error('fichier')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($estModification)
            <p class="small text-body-secondary mt-2 mb-0">
                Fichier actuel :
                <a href="{{ route('epreuves.download', $epreuve) }}">{{ $epreuve->nom_original }}</a>
            </p>
        @endif
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" @disabled($associations->isEmpty())>
            {{ $estModification ? 'Enregistrer' : 'Ajouter l’épreuve' }}
        </button>
        <a href="{{ route('admin.epreuves.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>
