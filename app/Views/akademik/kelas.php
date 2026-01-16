<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <i data-lucide="layout-grid" class="w-6 h-6 text-indigo-600"></i>
            Data Kelas
        </h1>
        <p class="text-sm text-gray-500">Manajemen data kelas</p>
    </div>

    <button onclick="openAddKelasModal()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white
               px-4 py-2 rounded-xl
               flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Kelas
    </button>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-6 py-4 text-left">Nama Kelas</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php foreach ($kelas as $k): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium">
                    <?= esc($k['nama_kelas']) ?>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">

                        <!-- EDIT -->
                        <button
                            onclick="openEditKelasModal(
                                <?= $k['id'] ?>,
                                '<?= esc($k['nama_kelas']) ?>'
                            )"
                            class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                        </button>

                        <!-- DELETE -->
                        <form action="<?= base_url('akademik/kelas/delete/' . $k['id']) ?>"
                              method="post"
                              onsubmit="return confirm('Yakin hapus kelas ini?')">
                            <button
                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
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

<!-- MODAL ADD -->
<?= $this->include('components/modal_add_kelas') ?>

<!-- MODAL EDIT -->
<?= $this->include('components/modal_edit_kelas') ?>

<!-- SCRIPT -->
<script>
function openAddKelasModal() {
    document.getElementById('modalAddKelas').classList.remove('hidden');
}
function closeAddKelasModal() {
    document.getElementById('modalAddKelas').classList.add('hidden');
}

function openEditKelasModal(id, nama_kelas) {
    document.getElementById('edit_kelas_id').value = id;
    document.getElementById('edit_nama_kelas').value = nama_kelas;

    document.getElementById('modalEditKelas').classList.remove('hidden');

    // auto focus
    setTimeout(() => {
        document.getElementById('edit_nama_kelas').focus();
    }, 100);
}

function closeEditKelasModal() {
    document.getElementById('modalEditKelas').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>
