<!-- MODAL ADD DOSEN -->
<div id="modalAddDosen"
     class="fixed inset-0 hidden bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center px-4">

    <div class="bg-white rounded-2xl w-full max-w-md shadow-xl border">
        <!-- HEADER -->
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h2 class="font-semibold text-lg flex items-center gap-2">
                <i data-lucide="user-plus" class="w-5 h-5 text-indigo-600"></i>
                Tambah Dosen
            </h2>
            <button onclick="closeAddDosenModal()"
                    class="p-2 rounded-lg hover:bg-gray-100">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- FORM -->
        <form action="<?= base_url('/users/dosen/store') ?>"
              method="post"
              class="px-6 py-5 space-y-4">

            <?= csrf_field() ?>

            <div>
                <label class="text-sm text-gray-600">Nama Dosen</label>
                <input type="text"
                       name="nama"
                       placeholder="Masukkan nama dosen"
                       class="w-full mt-1 px-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="text-sm text-gray-600">Email</label>
                <input type="email"
                       name="email"
                       placeholder="email@contoh.com"
                       class="w-full mt-1 px-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="text-sm text-gray-600">NIDN</label>
                <input type="text"
                       name="nidn"
                       placeholder="Nomor Induk Dosen Nasional"
                       class="w-full mt-1 px-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="text-sm text-gray-600">Password</label>
                <input type="password"
                       name="password"
                       placeholder="••••••••"
                       class="w-full mt-1 px-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                       required>
            </div>

            <!-- ACTION -->
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button"
                        onclick="closeAddDosenModal()"
                        class="px-4 py-2 rounded-xl border hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white
                               px-5 py-2 rounded-xl flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
