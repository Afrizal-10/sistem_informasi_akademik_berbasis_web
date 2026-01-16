<?php
$colors = [
    'from-indigo-500 to-purple-500',
    'from-emerald-500 to-teal-500',
    'from-amber-500 to-orange-500',
    'from-pink-500 to-rose-500',
    'from-sky-500 to-cyan-500'
];

$mk = $mk ?? [];
$btnLabel = $btnLabel ?? 'Ambil Mata Kuliah';
$btnLink  = $btnLink ?? site_url('mahasiswa/mata-kuliah/ambil/' . ($mk['id'] ?? 0));

$bg = isset($mk['id']) ? $colors[$mk['id'] % count($colors)] : $colors[0];
?>

<div class="rounded-2xl shadow-lg overflow-hidden bg-gradient-to-br <?= $bg ?> text-white flex flex-col">
    <!-- HEADER -->
    <div class="p-5 flex items-center gap-3">
        <div class="bg-white/20 p-3 rounded-xl">
            <i data-lucide="book-open" class="w-6 h-6"></i>
        </div>
        <h3 class="font-bold text-lg leading-tight">
            <?= esc($mk['nama_mk'] ?? '-') ?>
        </h3>
    </div>

    <!-- BODY -->
    <div class="bg-white text-gray-700 p-5 flex-1 rounded-t-3xl">
        <a href="<?= esc($btnLink) ?>" 
           class="mt-auto px-4 py-2 bg-indigo-600 text-white rounded-xl text-center hover:bg-indigo-700 transition">
           <?= esc($btnLabel) ?>
        </a>
    </div>
</div>
