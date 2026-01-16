<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i data-lucide="users" class="w-6 h-6 text-indigo-600"></i>
            Data Mahasiswa
        </h1>
        <p class="text-sm text-gray-500">Manajemen akun mahasiswa</p>
    </div>

    <button onclick="openAddMahasiswaModal()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 items-center rounded-xl flex gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Mahasiswa
    </button>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
        <tr>
            <th class="px-6 py-4 text-left">Nama</th>
            <th class="px-6 py-4 text-left">Email</th>
            <th class="px-6 py-4 text-left">NPM</th>
            <th class="px-6 py-4 text-left">Prodi</th>
            <th class="px-6 py-4 text-center">Angkatan</th>
            <th class="px-6 py-4 text-center">Aksi</th>
        </tr>
    </thead>

    <tbody class="divide-y">
        <?php foreach ($mahasiswas as $mhs): ?>
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 font-semibold"><?= esc($mhs['nama']) ?></td>
            <td class="px-6 py-4"><?= esc($mhs['email']) ?></td>
            <td class="px-6 py-4"><?= esc($mhs['npm']) ?></td>
            <td class="px-6 py-4"><?= esc($mhs['prodi']) ?></td>
            <td class="px-6 py-4 text-center"><?= esc($mhs['angkatan']) ?></td>

            <td class="px-6 py-4 text-center">
                <div class="flex justify-center gap-2">

                    <!-- EDIT -->
                    <button
                        onclick="openEditMahasiswaModal(
                            <?= $mhs['id'] ?>,
                            '<?= esc($mhs['nama']) ?>',
                            '<?= esc($mhs['email']) ?>',
                            '<?= esc($mhs['npm']) ?>',
                            '<?= esc($mhs['prodi']) ?>',
                            '<?= esc($mhs['angkatan']) ?>'
                        )"
                        class="p-2 text-indigo-600 hover:bg-indigo-50 rounded">
                        <i data-lucide="edit" class="w-4 h-4"></i>
                    </button>

                    <!-- DELETE -->
                    <form action="<?= base_url('/users/mahasiswa/delete/'.$mhs['id']) ?>"
                          method="post"
                          onsubmit="return confirm('Yakin hapus mahasiswa ini?')">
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

<!-- MODAL -->
<?= $this->include('components/modal_add_mahasiswa') ?>
<?= $this->include('components/modal_edit_mahasiswa') ?>

<!-- SCRIPT -->
<script>
function openAddMahasiswaModal() {
    document.getElementById('modalAddMahasiswa').classList.remove('hidden');
}
function closeAddMahasiswaModal() {
    document.getElementById('modalAddMahasiswa').classList.add('hidden');
}

function openEditMahasiswaModal(id, nama, email, npm, prodi, angkatan) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_npm').value = npm;
    document.getElementById('edit_prodi').value = prodi;
    document.getElementById('edit_angkatan').value = angkatan;
    document.getElementById('modalEditMahasiswa').classList.remove('hidden');
}
function closeEditMahasiswaModal() {
    document.getElementById('modalEditMahasiswa').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>
