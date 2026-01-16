<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i data-lucide="graduation-cap" class="w-6 h-6 text-indigo-600"></i>
            Data Dosen
        </h1>
        <p class="text-sm text-gray-500">Manajemen akun dosen</p>
    </div>

    <button onclick="openAddDosenModal()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white items-center px-4 py-2 rounded-xl flex gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Dosen
    </button>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
        <tr>
            <th class="px-6 py-4 text-left">Nama</th>
            <th class="px-6 py-4 text-left">Email</th>
            <th class="px-6 py-4 text-left">NIDN</th>
            <th class="px-6 py-4 text-center">Aksi</th>
        </tr>
    </thead>
    <tbody class="divide-y">
        <?php foreach ($dosens as $dosen): ?>
        <tr class="hover:bg-gray-50">

            <!-- NAMA -->
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full
                               bg-emerald-100 text-emerald-700
                               flex items-center justify-center
                               font-bold text-sm">
                        <?= strtoupper(substr($dosen['nama'], 0, 1)) ?>
                    </div>

                    <div>
                        <p class="font-semibold text-gray-800">
                            <?= esc($dosen['nama']) ?>
                        </p>
                        <p class="text-xs text-gray-500">Dosen</p>
                    </div>
                </div>
            </td>

            <!-- EMAIL -->
            <td class="px-6 py-4"><?= esc($dosen['email']) ?></td>

            <!-- NIDN -->
            <td class="px-6 py-4"><?= esc($dosen['nidn']) ?></td>

            <!-- AKSI -->
            <td class="px-6 py-4 text-center">
                <div class="flex justify-center gap-2">

                    <!-- EDIT -->
                    <button
                        onclick="openEditDosenModal(
                            <?= $dosen['id'] ?>,
                            '<?= esc($dosen['nama']) ?>',
                            '<?= esc($dosen['email']) ?>',
                            '<?= esc($dosen['nidn']) ?>'
                        )"
                        class="p-2 text-indigo-600 hover:bg-indigo-50 rounded">
                        <i data-lucide="edit" class="w-4 h-4"></i>
                    </button>

                    <!-- DELETE -->
                    <form action="<?= base_url('/users/dosen/delete/' . $dosen['id']) ?>"
                          method="post"
                          onsubmit="return confirm('Yakin hapus dosen ini?')">
                        <?= csrf_field() ?>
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

<?= $this->include('components/modal_add_dosen') ?>
<?= $this->include('components/modal_edit_dosen') ?>

<script>
function openAddDosenModal() {
    document.getElementById('modalAddDosen').classList.remove('hidden');
}
function closeAddDosenModal() {
    document.getElementById('modalAddDosen').classList.add('hidden');
}

function openEditDosenModal(id, nama, email, nidn) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_nidn').value = nidn;
    document.getElementById('modalEditDosen').classList.remove('hidden');
}
function closeEditDosenModal() {
    document.getElementById('modalEditDosen').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>
