<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-3 text-gray-800">
            <span class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
                <i data-lucide="image" class="w-6 h-6"></i>
            </span>
            Galeri Dokumentasi
        </h1>
        <p class="text-sm text-gray-500 max-w-2xl mt-1">
            Kumpulan dokumentasi resmi yang dikelola dan dipublikasikan langsung oleh Super Admin 
            sebagai bagian dari arsip visual dan representasi institusi.
        </p>
    </div>
</div>

<!-- GALERI GRID -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

    <?php if (!empty($galeri)): ?>
        <?php foreach ($galeri as $g): ?>

            <div class="group bg-white rounded-2xl border shadow-sm
                        hover:shadow-lg transition overflow-hidden">

                <!-- IMAGE -->
                <div class="relative">
                    <img src="<?= base_url('uploads/galeri/'.$g['foto']) ?>" 
                         alt="<?= esc($g['judul']) ?>" 
                         class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">

                    <!-- BADGE -->
                    <span class="absolute top-3 left-3 
                                 bg-indigo-600 text-white text-xs px-3 py-1 rounded-full flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                        Official
                    </span>
                </div>

                <!-- CONTENT -->
                <div class="p-4">
                    <h3 class="text-md font-semibold text-gray-800 mb-1">
                        <?= esc($g['judul']) ?>
                    </h3>

                    <div class="text-sm text-gray-500 space-y-1 mt-2">
                        <p class="flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4 text-indigo-500"></i>
                            <?= esc($g['nama_mahasiswa']) ?>
                        </p>
                        <p class="flex items-center gap-2">
                            <i data-lucide="id-card" class="w-4 h-4 text-indigo-500"></i>
                            <?= esc($g['npm']) ?>
                        </p>
                        <p class="flex items-center gap-2">
                            <i data-lucide="calendar" class="w-4 h-4 text-indigo-500"></i>
                            Angkatan <?= esc($g['angkatan']) ?>
                        </p>
                    </div>
                </div>

            </div>

        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full text-center py-16">
            <i data-lucide="image-off" class="w-12 h-12 mx-auto text-gray-300 mb-4"></i>
            <p class="text-gray-500">
                Belum tersedia dokumentasi galeri saat ini.
            </p>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>
