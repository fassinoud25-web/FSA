@extends('layouts.app')

@section('title', $matiere->nom.' — '.$filiere->nom.' — '.config('app.name'))

@section('content')
    <nav aria-label="Fil d'Ariane" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home', $niveau ? ['niveau' => $niveau->value] : []) }}">Accueil</a></li>
            @if ($niveau)
                <li class="breadcrumb-item">
                    <a href="{{ route('home', ['niveau' => $niveau->value]) }}">{{ $niveau->libelle() }}</a>
                </li>
            @endif
            <li class="breadcrumb-item">
                <a href="{{ route('filieres.show', $niveau ? ['filiere' => $filiere, 'niveau' => $niveau->value] : $filiere) }}">{{ $filiere->nom }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $matiere->nom }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">
                {{ $matiere->nom }}
                @if ($niveau)
                    <span class="badge text-bg-secondary align-middle ms-2">{{ $niveau->value }}</span>
                @endif
            </h1>
            <p class="text-body-secondary small mb-0">{{ $filiere->nom }} · Code {{ $matiere->code }}</p>
        </div>
        <span class="badge text-bg-secondary">
            {{ $epreuvesCount }} épreuve{{ $epreuvesCount > 1 ? 's' : '' }}
        </span>
    </div>

    <div class="mb-4">
        <label for="recherche" class="form-label fw-semibold">Rechercher une épreuve</label>
        <input type="search" id="recherche" class="form-control" autocomplete="off"
               placeholder="Titre ou année, par exemple « mathématiques 2023 »…">
        <p id="resultats" class="small text-body-secondary mt-2 mb-0">
            {{ $epreuvesCount }} épreuve{{ $epreuvesCount > 1 ? 's' : '' }} disponible{{ $epreuvesCount > 1 ? 's' : '' }}
        </p>
    </div>

    @if ($epreuvesCount === 0)
        <div class="alert alert-info" role="status">
            @if ($niveau)
                Aucune épreuve {{ $niveau->value }} n'est encore disponible pour cette matière.
            @else
                Aucune épreuve n'est encore disponible pour cette matière.
            @endif
        </div>
    @endif

    <div id="aucun-resultat" class="alert alert-info d-none" role="status">Aucune épreuve ne correspond à votre recherche.</div>

    @foreach ($epreuvesParAnnee as $annee => $epreuves)
        <section class="mb-4" data-annee="{{ $annee }}">
            <h2 class="h5 border-bottom pb-2 mb-3">{{ $annee }}</h2>
            <div class="row row-cols-1 row-cols-md-2 g-3">
                @foreach ($epreuves as $epreuve)
                    <div class="col epreuve-item"
                         data-search="{{ $epreuve->titre }} {{ $epreuve->annee }} {{ $epreuve->niveau->value }}">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 card-title">
                                    {{ $epreuve->titre }}
                                    <span class="badge text-bg-light border ms-1">{{ $epreuve->niveau->value }}</span>
                                </h3>
                                <p class="card-text small text-body-secondary mb-3">
                                    PDF · {{ $epreuve->nom_original }}
                                </p>
                                <a href="{{ route('epreuves.download', $epreuve) }}"
                                   class="btn btn-sm btn-primary mt-auto align-self-start">
                                    Télécharger le PDF
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const champ = document.getElementById('recherche');
                const compteur = document.getElementById('resultats');
                const vide = document.getElementById('aucun-resultat');
                const elements = Array.from(document.querySelectorAll('.epreuve-item'));
                const sections = Array.from(document.querySelectorAll('section[data-annee]'));
                const total = elements.length;

                const normaliser = (texte) => texte
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase();

                const mettreAJour = () => {
                    const terme = normaliser(champ.value.trim());
                    let visibles = 0;

                    elements.forEach((element) => {
                        const correspond = !terme || normaliser(element.dataset.search || '').includes(terme);
                        element.hidden = !correspond;

                        if (correspond) {
                            visibles++;
                        }
                    });

                    sections.forEach((section) => {
                        const restes = Array.from(section.querySelectorAll('.epreuve-item'))
                            .filter((element) => !element.hidden).length;
                        section.hidden = restes === 0;
                    });

                    compteur.textContent = visibles + ' épreuve(s) affichée(s) sur ' + total;
                    vide.classList.toggle('d-none', visibles !== 0);
                };

                champ.addEventListener('input', mettreAJour);
                mettreAJour();
            });
        </script>
    @endpush
@endsection
