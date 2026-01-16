<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i data-lucide="book-open" class="w-6 h-6 text-indigo-600"></i>
            <?= esc($mata_kuliah['nama_mk'] ?? 'Mata Kuliah') ?>
        </h1>
        <p class="text-sm text-gray-500">
            Daftar tugas untuk mata kuliah ini
        </p>
    </div>
    <!-- Tombol Kembali -->
    <div>
        <a href="<?= site_url('/mahasiswa/kelas') ?>"
           class="inline-flex items-center gap-2 bg-gray-200 text-gray-700
                  px-3 py-1.5 rounded-lg hover:bg-gray-300 transition text-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali
        </a>
    </div>
</div>

<?php if (!empty($tugas)): ?>

<!-- TABLE CARD -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">

    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-6 py-4 text-left">Judul</th>
                <th class="px-6 py-4 text-left">Deskripsi</th>
                <th class="px-6 py-4 text-left">Deadline</th>
                <th class="px-6 py-4 text-center">File Tugas</th>
                <th class="px-6 py-4 text-center">Nilai</th>
                <th class="px-6 py-4 text-center">Catatan</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            <?php foreach ($tugas as $t): ?>
            <?php 
                $fileKumpul = $pengumpulan[$t['id']]['file_tugas'] ?? null;
                $nilai      = $pengumpulan[$t['id']]['nilai'] ?? 'Belum dinilai';
                $catatan    = $pengumpulan[$t['id']]['catatan'] ?? 'Tidak ada catatan';
            ?>
            <tr class="hover:bg-gray-50 transition">

                <!-- JUDUL -->
                <td class="px-6 py-4 font-semibold text-gray-800">
                    <?= esc($t['judul']) ?>
                </td>

                <!-- DESKRIPSI -->
                <td class="px-6 py-4 text-gray-600">
                    <?= esc($t['deskripsi'] ?? '-') ?>
                </td>

                <!-- DEADLINE -->
                <td class="px-6 py-4 text-gray-600">
                    <div class="flex items-center gap-2">
                        <i data-lucide="calendar" class="w-4 h-4 text-indigo-500"></i>
                        <?= esc($t['deadline']) ?>
                    </div>
                </td>

                <!-- FILE DOSEN -->
                <td class="px-6 py-4 text-center">
                    <?php if (!empty($t['file'])): ?>
                        <a href="<?= base_url('uploads/tugas/' . $t['file']) ?>"
                           target="_blank"
                           class="inline-flex items-center gap-2 px-3 py-1.5
                                  bg-indigo-100 text-indigo-700 rounded-lg
                                  hover:bg-indigo-200 transition">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            Download
                        </a>
                    <?php else: ?>
                        <span class="text-gray-400 italic">Tidak ada</span>
                    <?php endif; ?>
                </td>

                <!-- NILAI -->
                <td class="px-6 py-4 text-center">
                    <span class="text-gray-700 font-semibold"><?= esc($nilai) ?></span>
                </td>

                <!-- CATATAN -->
                <td class="px-6 py-4 text-center">
                    <span class="text-gray-600 italic"><?= esc($catatan) ?></span>
                </td>

                <!-- AKSI -->
                <td class="px-6 py-4 text-center">
                    <?php if ($fileKumpul): ?>

                        <!-- SUDAH DIKUMPULKAN -->
                        <span class="inline-flex items-center gap-2
                                     bg-green-100 text-green-700
                                     px-3 py-1.5 rounded-lg text-xs font-semibold">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            Selesai
                        </span>

                        <div class="mt-2">
                            <a href="<?= base_url('uploads/tugas/' . $fileKumpul) ?>"
                               target="_blank"
                               class="inline-flex items-center gap-2 text-indigo-600 hover:underline">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                File Saya
                            </a>
                        </div>

                    <?php else: ?>

                        <!-- UPLOAD -->
                        <form action="<?= site_url('mahasiswa/tugas/upload/' . $t['id']) ?>"
                              method="post"
                              enctype="multipart/form-data"
                              class="flex items-center justify-center gap-2">

                            <input type="file"
                                   name="file_tugas"
                                   required
                                   class="text-xs file:mr-2
                                          file:px-3 file:py-1
                                          file:border-0
                                          file:rounded-lg
                                          file:bg-gray-100
                                          file:text-gray-700">

                            <button type="submit"
                                    class="inline-flex items-center gap-2
                                           bg-indigo-600 text-white
                                           px-3 py-1.5 rounded-lg
                                           hover:bg-indigo-700 transition text-xs">
                                <i data-lucide="upload" class="w-4 h-4"></i>
                                Upload
                            </button>
                        </form>

                    <?php endif; ?>
                </td>

            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php else: ?>
<div class="bg-white rounded-xl shadow p-6 text-center text-gray-500">
    <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-3 text-gray-400"></i>
    Belum ada tugas untuk mata kuliah ini
</div>
<?php endif; ?>

<?= $this->endSection() ?>
