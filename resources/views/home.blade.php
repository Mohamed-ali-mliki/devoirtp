<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formation - Home</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>
<body class="bg-light">

<div class="container text-center mt-5">

    <h1 class="mb-3">Formation</h1>
    <p class="lead">Définition de formation : La formation est un processus d’apprentissage permettant d’acquérir des compétences et des connaissances.</p>

    <div class="d-flex justify-content-center gap-4 mt-4">

        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
            Login
        </a>

        <a href="{{ route('signup') }}" class="btn btn-success btn-lg">
            Sign Up
        </a>
        <a href="{{ route('formations') }}" class="btn btn-primary">
    Formation
</a>


    </div>

</div>

</body>
</html>
