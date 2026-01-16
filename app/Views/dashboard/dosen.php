<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
        <span class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
        </span>
        Dashboard Dosen
    </h1>
    <p class="text-gray-500 mt-1 max-w-2xl">
        Pusat informasi aktivitas mengajar Anda, termasuk mata kuliah, kelas, dan tugas yang dikelola.
    </p>
</div>

<!-- STATISTIC CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

    <!-- MATA KULIAH -->
    <div class="bg-white rounded-2xl p-6 border shadow-sm hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-indigo-100 text-indigo-600 p-3 rounded-xl">
                <i data-lucide="book-open" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Mata Kuliah Diampu</p>
                <p class="text-3xl font-bold text-gray-800">
                    <?= $total_mata_kuliah ?>
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Jumlah mata kuliah yang saat ini Anda ajarkan
                </p>
            </div>
        </div>
    </div>

    <!-- TOTAL TUGAS -->
    <div class="bg-white rounded-2xl p-6 border shadow-sm hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-emerald-100 text-emerald-600 p-3 rounded-xl">
                <i data-lucide="clipboard-list" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Tugas</p>
                <p class="text-3xl font-bold text-gray-800">
                    <?= $total_tugas ?>
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Tugas yang telah Anda buat untuk mahasiswa
                </p>
            </div>
        </div>
    </div>

    <!-- TOTAL KELAS -->
    <div class="bg-white rounded-2xl p-6 border shadow-sm hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="bg-purple-100 text-purple-600 p-3 rounded-xl">
                <i data-lucide="layout-grid" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Kelas Aktif</p>
                <p class="text-3xl font-bold text-gray-800">
                    <?= $total_kelas ?>
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Total kelas yang sedang berjalan
                </p>
            </div>
        </div>
    </div>

</div>

<!-- TABLE SECTION -->
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

    <!-- TABLE HEADER -->
    <div class="flex items-center justify-between p-6 border-b">
        <div>
            <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                <i data-lucide="list" class="w-5 h-5 text-indigo-600"></i>
                Daftar Mata Kuliah Diampu
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Berikut adalah mata kuliah dan kelas yang menjadi tanggung jawab Anda.
            </p>
        </div>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-6 py-4 text-left">Mata Kuliah</th>
                    <th class="px-6 py-4 text-left">SKS</th>
                    <th class="px-6 py-4 text-left">Kelas</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($mata_kuliah as $mk): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">
                            <?= esc($mk['nama_mk']) ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs bg-indigo-100 text-indigo-600">
                                <?= esc($mk['sks']) ?> SKS
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <?= esc($mk['nama_kelas']) ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection() ?>
