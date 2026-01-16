<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
        <span class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
            <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
        </span>
        Dashboard Admin
    </h2>
    <p class="text-gray-500 mt-1">
        Ringkasan data utama untuk pengelolaan sistem akademik.
    </p>
</div>

<!-- STAT CARDS -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- MAHASISWA -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="p-3 rounded-xl bg-indigo-100 text-indigo-600">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Mahasiswa</p>
                <p class="text-3xl font-bold text-gray-800">
                    <?= $total_mahasiswa ?>
                </p>
            </div>
        </div>
    </div>

    <!-- DOSEN -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="p-3 rounded-xl bg-blue-100 text-blue-600">
                <i data-lucide="user-cog" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Dosen</p>
                <p class="text-3xl font-bold text-gray-800">
                    <?= $total_dosen ?>
                </p>
            </div>
        </div>
    </div>

    <!-- MATA KULIAH -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="p-3 rounded-xl bg-emerald-100 text-emerald-600">
                <i data-lucide="book-open" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Mata Kuliah</p>
                <p class="text-3xl font-bold text-gray-800">
                    <?= $total_mata_kuliah ?>
                </p>
            </div>
        </div>
    </div>

    <!-- KELAS -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border hover:shadow-md transition">
        <div class="flex items-center gap-4">
            <div class="p-3 rounded-xl bg-purple-100 text-purple-600">
                <i data-lucide="layers" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Kelas</p>
                <p class="text-3xl font-bold text-gray-800">
                    <?= $total_kelas ?>
                </p>
            </div>
        </div>
    </div>

</div>

<!-- INFO / RINGKASAN -->
<div class="bg-white rounded-2xl shadow-sm border p-6">
    <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
        <i data-lucide="info" class="w-5 h-5 text-indigo-600"></i>
        Ringkasan Pengelolaan
    </h3>
    <p class="text-sm text-gray-600 mb-4">
        Melalui dashboard ini, Anda dapat memantau dan mengelola data akademik secara terpusat.
    </p>
    <ul class="text-sm text-gray-600 space-y-2">
        <li>• Manajemen data mahasiswa dan dosen</li>
        <li>• Pengaturan mata kuliah dan kelas</li>
        <li>• Menjaga struktur akademik tetap tertata dan konsisten</li>
    </ul>
</div>

<?= $this->endSection() ?>
