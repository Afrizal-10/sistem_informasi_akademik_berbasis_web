<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
        <span class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
            <i data-lucide="book-open" class="w-6 h-6"></i>
        </span>
        Mata Kuliah 
    </h1>
    <p class="text-gray-500 mt-1">
        Berikut daftar mata kuliah yang Anda ampu beserta kelas dan jadwalnya
    </p>
</div>

<!-- TABLE SECTION -->
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

    <!-- TABLE HEADER -->
    <div class="flex items-center justify-between p-6 border-b">
        <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
            <i data-lucide="list" class="w-5 h-5 text-indigo-600"></i>
            Daftar Mata Kuliah
        </h3>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-indigo-50 text-xs uppercase text-indigo-700">
                <tr>
                    <th class="px-6 py-4 text-left">Mata Kuliah</th>
                    <th class="px-6 py-4 text-left">SKS</th>
                    <th class="px-6 py-4 text-left">Kelas</th>
                    <th class="px-6 py-4 text-left">Hari</th>
                    <th class="px-6 py-4 text-left">Jam</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php if (!empty($mata_kuliah)): ?>
                    <?php foreach ($mata_kuliah as $mk): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-800"><?= esc($mk['nama_mk']) ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs bg-indigo-100 text-indigo-600">
                                    <?= esc($mk['sks']) ?> SKS
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600"><?= esc($mk['nama_kelas']) ?></td>
                            <td class="px-6 py-4 text-gray-600"><?= esc($mk['hari'] ?? '-') ?></td>
                            <td class="px-6 py-4 text-gray-600">
                                <?= isset($mk['jam_mulai'], $mk['jam_selesai']) 
                                    ? esc($mk['jam_mulai'] . ' - ' . $mk['jam_selesai']) 
                                    : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada mata kuliah yang Anda ampu
                        </td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
