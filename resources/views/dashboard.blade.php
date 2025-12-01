@extends('layouts.app')

@section('content')
<div class="container mt-5 d-flex flex-column align-items-center">
    <h2 class="mb-5 text-center" style="font-size: 2.5rem; color: #0d6efd;">Liste des utilisateurs</h2>

    <div class="mb-4">
        <a href="{{ route('dashboard.create') }}" class="btn btn-success shadow-sm fw-bold">
            Ajouter un utilisateur
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm text-center fw-bold">{{ session('success') }}</div>
    @endif

    <div class="row g-4 justify-content-center w-100">
        @foreach($users as $user)
            <div class="col-md-4 d-flex justify-content-center">
                <div class="card h-100 shadow" style="border-radius: 15px; 
                     background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
                     transition: transform 0.3s; width: 100%;">
                    <div class="card-body d-flex flex-column">
                        <!-- Username -->
                        <h5 class="card-title text-white text-center" style="font-size: 1.5rem;">
                            {{ $user->username }}
                        </h5>

                        <!-- Actions -->
                        <div class="mt-auto d-flex justify-content-between gap-2">
                            <a href="{{ route('dashboard.edit', $user->id) }}" 
                               class="btn btn-success fw-bold w-50">
                                Modifier
                            </a>
                            <form action="{{ route('dashboard.destroy', $user->id) }}" method="POST" class="w-50">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger fw-bold w-100"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<!-- Styles supplémentaires -->
<style>
body {
    background: linear-gradient(135deg, #e0f7fa, #d0f0f7);
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.3);
}

.btn {
    transition: all 0.2s;
}

.btn:hover {
    transform: scale(1.05);
}
</style>
@endsection
