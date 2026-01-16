<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-8">
    <h1 class="text-2xl font-bold flex items-center gap-2">
        <i data-lucide="home" class="w-6 h-6 text-indigo-600"></i>
        Dashboard Mahasiswa
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Selamat datang, <span class="font-medium"><?= session()->get('username') ?? 'Mahasiswa' ?></span> 👋
    </p>
</div>

<!-- INTRO CARD -->
<div class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white rounded-2xl p-6 mb-8 shadow">
    <div class="flex items-start gap-4">
        <div class="bg-white/20 p-3 rounded-xl">
            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
        </div>
        <div>
            <h2 class="text-lg font-semibold mb-1">Mata Kuliah Aktif</h2>
            <p class="text-sm text-indigo-100 leading-relaxed">
                Berikut adalah daftar mata kuliah yang tersedia untuk Anda ambil.
                Pastikan memilih mata kuliah sesuai kelas dan jadwal yang telah ditentukan.
            </p>
        </div>
    </div>
</div>

<!-- LIST MATA KULIAH -->
<?php if (!empty($mata_kuliah)): ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($mata_kuliah as $mk): ?>
        <?= view('components/cardMataKuliah', ['mk' => $mk]) ?>
    <?php endforeach; ?>
</div>
<?php else: ?>
    <div class="bg-white rounded-2xl p-6 shadow text-center text-gray-500">
        <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2"></i>
        Belum ada mata kuliah yang tersedia.
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
