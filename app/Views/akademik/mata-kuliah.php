<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i data-lucide="book" class="w-6 h-6 text-indigo-600"></i>
            Data Mata Kuliah
        </h1>
        <p class="text-sm text-gray-500">Manajemen mata kuliah, dosen, dan kelas</p>
    </div>

    <button onclick="openAddMataKuliahModal()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Mata Kuliah
    </button>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-6 py-4 text-left">Mata Kuliah</th>
                <th class="px-6 py-4 text-left">SKS</th>
                <th class="px-6 py-4 text-left">Dosen</th>
                <th class="px-6 py-4 text-left">Kelas</th>
                <th class="px-6 py-4 text-left">Hari</th>
                <th class="px-6 py-4 text-left">Jam</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            <?php foreach ($mata_kuliah as $mk): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold"><?= esc($mk['nama_mk']) ?></td>
                    <td class="px-6 py-4"><?= esc($mk['sks']) ?></td>
                    <td class="px-6 py-4"><?= esc($mk['nama_dosen']) ?></td>
                    <td class="px-6 py-4"><?= esc($mk['nama_kelas']) ?></td>
                    <td class="px-6 py-4"><?= esc($mk['hari']) ?></td>
                    <td class="px-6 py-4">
                        <?= esc($mk['jam_mulai']) ?> - <?= esc($mk['jam_selesai']) ?>
                    </td>

                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <button
                                onclick="openEditMataKuliahModal(
                                    <?= $mk['id'] ?>,
                                    '<?= esc($mk['nama_mk']) ?>',
                                    <?= $mk['sks'] ?>,
                                    <?= $mk['dosen_id'] ?>,
                                    <?= $mk['kelas_id'] ?>,
                                    '<?= $mk['hari'] ?>',
                                    '<?= $mk['jam_mulai'] ?>',
                                    '<?= $mk['jam_selesai'] ?>'
                                )"
                                class="p-2 text-indigo-600 hover:bg-indigo-50 rounded">
                                <i data-lucide="edit" class="w-4 h-4"></i>
                            </button>

                            <!-- DELETE -->
                            <form action="<?= base_url('akademik/mata-kuliah/delete/'.$mk['id']) ?>" method="post"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                <button class="p-2 text-red-600 hover:bg-red-50 rounded">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<!-- MODALS -->
<?= $this->include('components/modal_add_mata_kuliah') ?>
<?= $this->include('components/modal_edit_mata_kuliah') ?>

<!-- JS MODAL -->
<script>
function openAddMataKuliahModal() {
    document.getElementById('modalAddMataKuliah').classList.remove('hidden');
}
function closeAddMataKuliahModal() {
    document.getElementById('modalAddMataKuliah').classList.add('hidden');
}

function openEditMataKuliahModal(id, nama, sks, dosen, kelas, hari, mulai, selesai) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama_mk').value = nama;
    document.getElementById('edit_sks').value = sks;
    document.getElementById('edit_dosen_id').value = dosen;
    document.getElementById('edit_kelas_id').value = kelas;
    document.getElementById('edit_hari').value = hari;
    document.getElementById('edit_jam_mulai').value = mulai;
    document.getElementById('edit_jam_selesai').value = selesai;

    document.getElementById('modalEditMataKuliah').classList.remove('hidden');
}
function closeEditMataKuliahModal() {
    document.getElementById('modalEditMataKuliah').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>
