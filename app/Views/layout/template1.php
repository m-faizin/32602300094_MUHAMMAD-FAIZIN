<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Halaman') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/tugasmod3.css') ?>">
</head>
<body>
<header class="text-white p-4 shadow-sm">
    <div class="container">
        <h1 class="text-center fs-2 fw-bold">My Profile</h1>
    </div>
</header>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Faizin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/profil">Profil</a></li>
                <li class="nav-item"><a class="nav-link" href="/skill">Skill</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-5">
    <?= $this->renderSection('content') ?>
</main>
<footer class="text-center p-3 mt-4">
    <p class="mb-0">&copy; <?= date('Y') ?> - Muhammad Faizin</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
