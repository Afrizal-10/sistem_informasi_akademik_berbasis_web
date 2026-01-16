<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
        <span class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
            <i data-lucide="shield-check" class="w-6 h-6"></i>
        </span>
        Dashboard Super Admin
    </h1>
    <p class="text-gray-500 mt-1 max-w-2xl">
        Halaman ini menyajikan ringkasan keseluruhan data akademik dan pengguna
        sebagai pusat pemantauan dan pengelolaan sistem.
    </p>
</div>

<!-- STAT CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">

    <!-- ADMIN -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-lg transition">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                <i data-lucide="user-cog" class="w-6 h-6"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500">Total Admin</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">
            <?= $total_admin ?>
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Pengelola sistem aktif
        </p>
    </div>

    <!-- DOSEN -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-lg transition">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-indigo-100 text-indigo-600 p-3 rounded-xl">
                <i data-lucide="graduation-cap" class="w-6 h-6"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500">Total Dosen</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">
            <?= $total_dosen ?>
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Tenaga pengajar terdaftar
        </p>
    </div>

    <!-- MAHASISWA -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-lg transition">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-emerald-100 text-emerald-600 p-3 rounded-xl">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500">Total Mahasiswa</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">
            <?= $total_mahasiswa ?>
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Mahasiswa aktif
        </p>
    </div>

    <!-- MATA KULIAH -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-lg transition">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-orange-100 text-orange-600 p-3 rounded-xl">
                <i data-lucide="book-open" class="w-6 h-6"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500">Total Mata Kuliah</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">
            <?= $total_mata_kuliah ?>
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Mata kuliah tersedia
        </p>
    </div>

    <!-- KELAS -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border hover:shadow-lg transition">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-purple-100 text-purple-600 p-3 rounded-xl">
                <i data-lucide="layout-grid" class="w-6 h-6"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500">Total Kelas</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">
            <?= $total_kelas ?>
        </p>
        <p class="text-xs text-gray-400 mt-1">
            Kelas aktif
        </p>
    </div>

</div>

<?= $this->endSection() ?>
