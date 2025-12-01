@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-5 text-center" style="color: #0d6efd;">Liste des Formations</h1>

    <div class="row g-4">
        @forelse($formations as $formation)
            <div class="col-md-4">
                <div class="card h-100 shadow" 
                     style="border-radius: 15px; background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); transition: transform 0.3s;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-white">{{ $formation->titre_formation ?? 'Pas de titre' }}</h5>
                        <p class="card-text text-white"><strong>Username:</strong> {{ $formation->username ?? 'Inconnu' }}</p>

                        @if($formation->contenu_formation)
                            <a href="{{ asset('storage/formations/' . $formation->contenu_formation) }}" 
                               target="_blank" 
                               class="btn btn-light mt-auto w-100 fw-bold">
                                📄 Voir PDF
                            </a>
                        @else
                            <span class="text-light mt-auto">Aucun PDF disponible</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-danger">Aucune formation disponible pour le moment.</p>
        @endforelse
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.3);
}
body {
    background: #e0f7fa;
}
</style>
@endsection
