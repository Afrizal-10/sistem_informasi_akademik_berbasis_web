<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold flex items-center gap-2">
        <i data-lucide="clipboard-list" class="w-6 h-6 text-indigo-600"></i>
        Pengumpulan Tugas Mahasiswa
    </h1>
    <span class="text-sm text-gray-500">
        Total: <?= count($pengumpulan ?? []) ?> Pengumpulan
    </span>
</div>

<?php if (!empty($pengumpulan)): ?>
<div class="overflow-x-auto bg-white rounded-2xl shadow">
<table class="w-full text-sm text-left">
    <thead class="bg-indigo-50 text-indigo-700">
        <tr>
            <th class="px-4 py-3">Nama Mahasiswa</th>
            <th class="px-4 py-3">NPM</th>
            <th class="px-4 py-3">Tugas</th>
            <th class="px-4 py-3">File</th>
            <th class="px-4 py-3 text-center">Nilai</th>
            <th class="px-4 py-3">Catatan</th>
            <th class="px-4 py-3 text-center">Aksi</th>
        </tr>
    </thead>

    <tbody class="divide-y">
        <?php foreach ($pengumpulan as $p): ?>
        <tr class="hover:bg-gray-50 transition">
            <!-- NAMA -->
            <td class="px-4 py-3 font-semibold">
                <?= esc($p['nama']) ?>
            </td>

            <!-- NPM -->
            <td class="px-4 py-3 text-gray-600">
                <div class="flex items-center gap-1">
                    <i data-lucide="id-card" class="w-4 h-4 text-indigo-500"></i>
                    <?= esc($p['npm']) ?>
                </div>
            </td>

            <!-- TUGAS -->
            <td class="px-4 py-3">
                <div class="flex items-center gap-2">
                    <i data-lucide="file-text" class="w-4 h-4 text-indigo-500"></i>
                    <?= esc($p['tugas_judul']) ?>
                </div>
            </td>

            <!-- FILE -->
            <td class="px-4 py-3">
                <?php if ($p['file_tugas']): ?>
                    <a href="<?= base_url('uploads/pengumpulan/' . $p['file_tugas']) ?>"
                       target="_blank"
                       class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        Download
                    </a>
                <?php else: ?>
                    <span class="text-gray-400 italic">Tidak ada file</span>
                <?php endif; ?>
            </td>

            <form action="<?= site_url('dosen/pengumpulan/nilai/' . $p['id']) ?>" method="post">
                <!-- NILAI -->
                <td class="px-4 py-3 text-center">
                    <input type="number"
                           name="nilai"
                           value="<?= esc($p['nilai']) ?>"
                           class="w-20 text-center border rounded-lg px-2 py-1 focus:ring-2 focus:ring-indigo-400">
                </td>

                <!-- CATATAN -->
                <td class="px-4 py-3">
                    <input type="text"
                           name="catatan"
                           value="<?= esc($p['catatan']) ?>"
                           placeholder="Catatan dosen..."
                           class="w-full border rounded-lg px-3 py-1 focus:ring-2 focus:ring-indigo-400">
                </td>

                <!-- AKSI -->
                <td class="px-4 py-3 text-center">
                    <div class="flex justify-center gap-2">
                        <button type="submit"
                                class="inline-flex items-center gap-1 px-3 py-1 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            Simpan
                        </button>

                        <?php if ($p['nilai'] || $p['catatan']): ?>
                        <a href="<?= site_url('dosen/pengumpulan/delete/' . $p['id']) ?>"
                           onclick="return confirm('Yakin ingin menghapus pengumpulan ini?');"
                           class="inline-flex items-center gap-1 px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                            Hapus
                        </a>
                        <?php endif; ?>
                    </div>
                </td>
            </form>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php else: ?>
<div class="bg-white p-6 rounded-xl shadow text-center text-gray-500">
    <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2"></i>
    Belum ada pengumpulan tugas.
</div>
<?php endif; ?>

<?= $this->endSection() ?>
