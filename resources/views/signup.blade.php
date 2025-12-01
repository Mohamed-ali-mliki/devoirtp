<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #eef2f7; }
        .container { max-width: 600px; margin-top: 50px; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        button:hover { transform: scale(1.05); }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">S'inscrire</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('signup.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Username:</label>
            <input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Titre de formation:</label>
            <input type="text" name="titre_formation" value="{{ old('titre_formation') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Contenu de formation (PDF):</label>
            <input type="file" name="contenu_formation" accept="application/pdf" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">S'inscrire</button>
    </form>
</div>
</body>
</html>
