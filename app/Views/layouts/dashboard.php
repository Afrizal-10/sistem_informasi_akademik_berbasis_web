<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Dashboard') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <?= $this->include('partials/sidebar') ?>

    <!-- CONTENT -->
    <main class="flex-1 p-6">
        <?= $this->renderSection('content') ?>
    </main>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
