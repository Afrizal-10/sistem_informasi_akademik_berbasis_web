<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i data-lucide="image" class="w-6 h-6 text-indigo-600"></i>
            Galeri
        </h1>
        <p class="text-sm text-gray-500">Manajemen foto mahasiswa</p>
    </div>

    <?php if(in_array(session()->get('role'), ['super_admin','admin'])): ?>
    <button onclick="openAddGaleriModal()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white
               px-4 py-2 rounded-xl
               flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Foto
    </button>
    <?php endif; ?>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-6 py-4 text-left">Mahasiswa</th>
                <th class="px-6 py-4 text-left">Judul</th>
                <th class="px-6 py-4 text-center">Foto</th>
                <?php if(in_array(session()->get('role'), ['super_admin','admin'])): ?>
                <th class="px-6 py-4 text-center">Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php foreach ($galeri as $g): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium"><?= esc($g['nama_mahasiswa']) ?></td>
                <td class="px-6 py-4"><?= esc($g['judul']) ?></td>
                <td class="px-6 py-4 text-center">
                    <img src="<?= base_url('uploads/galeri/'.$g['foto']) ?>"
                         alt="<?= esc($g['judul']) ?>"
                         class="w-20 h-20 object-cover rounded mx-auto">
                </td>
                <?php if(in_array(session()->get('role'), ['super_admin','admin'])): ?>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <!-- EDIT -->
                        <button
                            onclick="openEditGaleriModal(
                                <?= $g['id'] ?>,
                                <?= $g['mahasiswa_id'] ?>,
                                '<?= esc($g['judul']) ?>'
                            )"
                            class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                        </button>

                        <!-- DELETE -->
                        <form action="<?= base_url('akademik/galeri/delete/' . $g['id']) ?>"
                              method="post"
                              onsubmit="return confirm('Yakin hapus foto ini?')">
                            <button class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<!-- MODAL ADD -->
<?= $this->include('components/modal_add_galeri') ?>

<!-- MODAL EDIT -->
<?= $this->include('components/modal_edit_galeri') ?>

<!-- SCRIPT -->
<script>
function openAddGaleriModal() {
    document.getElementById('modalAddGaleri').classList.remove('hidden');
}
function closeAddGaleriModal() {
    document.getElementById('modalAddGaleri').classList.add('hidden');
}

function openEditGaleriModal(id, mahasiswa_id, judul) {
    document.getElementById('edit_galeri_id').value = id;
    document.getElementById('edit_mahasiswa_id').value = mahasiswa_id;
    document.getElementById('edit_judul').value = judul;

    // Set form action sesuai route update
    document.getElementById('formEditGaleri').action = '/akademik/galeri/update/' + id;

    document.getElementById('modalEditGaleri').classList.remove('hidden');

    setTimeout(() => document.getElementById('edit_judul').focus(), 100);
}
function closeEditGaleriModal() {
    document.getElementById('modalEditGaleri').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>
