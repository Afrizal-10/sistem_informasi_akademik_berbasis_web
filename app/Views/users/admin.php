<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- HEADER -->
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold flex items-center gap-2 text-gray-800">
            <i data-lucide="shield-check" class="w-6 h-6 text-indigo-600"></i>
            Data Admin
        </h1>
        <p class="text-sm text-gray-500">
            Manajemen akun admin sistem
        </p>
    </div>

    <button onclick="openAddAdminModal()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white
               px-5 py-2.5 rounded-xl flex items-center gap-2 shadow">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        Tambah Admin
    </button>
</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-6 py-4 text-left">Nama</th>
                <th class="px-6 py-4 text-left">Email</th>
                <th class="px-6 py-4 text-left">Role</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
        <?php foreach ($admins as $admin): ?>
            <tr class="hover:bg-gray-50">

                <!-- NAMA -->
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full
                                   bg-indigo-100 text-indigo-700
                                   flex items-center justify-center
                                   font-bold text-sm">
                            <?= strtoupper(substr($admin['nama'], 0, 1)) ?>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">
                                <?= esc($admin['nama']) ?>
                            </p>
                            <p class="text-xs text-gray-500">Admin</p>
                        </div>
                    </div>
                </td>

                <!-- EMAIL -->
                <td class="px-6 py-4 text-gray-600">
                    <?= esc($admin['email']) ?>
                </td>

                <!-- ROLE -->
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                 bg-blue-100 text-blue-700">
                        admin
                    </span>
                </td>

                <!-- AKSI -->
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">

                        <!-- EDIT -->
                        <button
                            onclick="openEditAdminModal(
                                <?= $admin['id'] ?>,
                                '<?= esc($admin['nama']) ?>',
                                '<?= esc($admin['email']) ?>'
                            )"
                            class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                        </button>

                        <!-- DELETE -->
                        <form action="<?= base_url('/users/admin/delete/' . $admin['id']) ?>"
                              method="post"
                              onsubmit="return confirm('Yakin hapus admin ini?')">
                            <button
                                class="p-2 rounded-lg text-red-600 hover:bg-red-50">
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
<?= $this->include('components/modal_add_admin') ?>
<?= $this->include('components/modal_edit_admin') ?>

<!-- SCRIPT -->
<script>
function openAddAdminModal() {
    document.getElementById('modalAddAdmin').classList.remove('hidden');
}
function closeAddAdminModal() {
    document.getElementById('modalAddAdmin').classList.add('hidden');
}

function openEditAdminModal(id, nama, email) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_email').value = email;
    document.getElementById('modalEditAdmin').classList.remove('hidden');
}
function closeEditAdminModal() {
    document.getElementById('modalEditAdmin').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>
