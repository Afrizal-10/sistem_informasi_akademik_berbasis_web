<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold flex items-center gap-2">
        <i data-lucide="book" class="w-6 h-6 text-indigo-600"></i>
        Kelas Saya
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Halo, <span class="font-medium"><?= session()->get('nama') ?? 'Mahasiswa' ?></span> 👋  
        Berikut adalah daftar mata kuliah yang saat ini Anda ikuti beserta detail kelasnya.
    </p>
</div>

<?php if (!empty($mata_kuliah)): ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($mata_kuliah as $mk): ?>
        <?= view('components/cardMataKuliah', [
            'mk'       => $mk,
            'btnLabel' => 'Lihat Detail',
            'btnLink'  => site_url('mahasiswa/kelas-detail/' . $mk['id'])
        ]) ?>
    <?php endforeach ?>
</div>
<?php else: ?>
    <div class="bg-white p-6 rounded-xl shadow text-center text-gray-500">
        <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2"></i>
        Anda belum terdaftar pada mata kuliah manapun.
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
