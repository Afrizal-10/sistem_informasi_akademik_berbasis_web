<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- FLASH MESSAGE -->
<?php if(session()->getFlashdata('success')): ?>
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i data-lucide="file-text" class="w-6 h-6 text-indigo-600"></i>
            Kelola Tugas
        </h1>
        <p class="text-sm text-gray-500">Daftar tugas yang dibuat oleh dosen</p>
    </div>

    <button onclick="openAddTugasModal()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Tugas
    </button>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-indigo-50 text-xs uppercase text-indigo-700">
            <tr>
                <th class="px-6 py-4 text-left">Mata Kuliah</th>
                <th class="px-6 py-4 text-left">Judul Tugas</th>
                <th class="px-6 py-4 text-left">Deskripsi</th>
                <th class="px-6 py-4 text-left">Deadline</th>
                <th class="px-6 py-4 text-left">File</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php if(!empty($tugas)): ?>
                <?php foreach($tugas as $t): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium"><?= esc($t['nama_mk']) ?></td>
                        <td class="px-6 py-4"><?= esc($t['judul']) ?></td>
                        <td class="px-6 py-4"><?= esc($t['deskripsi']) ?></td>
                        <td class="px-6 py-4"><?= esc($t['deadline']) ?></td>
                        <td class="px-6 py-4">
                            <?php if(!empty($t['file'])): ?>
                                <a href="<?= base_url('uploads/tugas/' . $t['file']) ?>" target="_blank" class="text-indigo-600 hover:underline">
                                    Lihat / Unduh File
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <!-- EDIT -->
                                <button onclick="openEditTugasModal(
                                    <?= $t['id'] ?>,
                                    <?= $t['mata_kuliah_id'] ?>,
                                    '<?= esc($t['judul']) ?>',
                                    '<?= esc($t['deskripsi']) ?>',
                                    '<?= esc($t['deadline']) ?>'
                                )" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </button>

                                <!-- DELETE -->
                                <form action="<?= base_url('dosen/tugas/delete/' . $t['id']) ?>" method="post" onsubmit="return confirm('Yakin hapus tugas ini?')">
                                    <button class="p-2 text-red-600 hover:bg-red-50 rounded">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        Tidak ada tugas
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- MODAL -->
<?= $this->include('components/modal_add_tugas') ?>
<?= $this->include('components/modal_edit_tugas') ?>

<script>
function openAddTugasModal() {
    document.getElementById('modalAddTugas').classList.remove('hidden');
}
function closeAddTugasModal() {
    document.getElementById('modalAddTugas').classList.add('hidden');
}
function openEditTugasModal(id, mata_kuliah_id, judul, deskripsi, deadline) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_mata_kuliah_id').value = mata_kuliah_id;
    document.getElementById('edit_judul').value = judul;
    document.getElementById('edit_deskripsi').value = deskripsi;
    document.getElementById('edit_deadline').value = deadline;

    // SET ACTION FORM KE ROUTE UPDATE YANG BENAR
    document.getElementById('formEditTugas').action = '/dosen/tugas/update/' + id;

    document.getElementById('modalEditTugas').classList.remove('hidden');
}

function closeEditTugasModal() {
    document.getElementById('modalEditTugas').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>
