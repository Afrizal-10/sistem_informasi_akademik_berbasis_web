<div id="modalAddAdmin"
     class="fixed inset-0 hidden bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center">

    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl animate-fadeIn">

        <!-- Header -->
        <div class="flex items-center gap-3 mb-6 pb-4 border-b">
            <div class="bg-indigo-100 text-indigo-600 p-3 rounded-xl">
                <i data-lucide="user-plus" class="w-5 h-5"></i>
            </div>
            <div>
                <h2 class="font-bold text-lg text-gray-800">Tambah Admin</h2>
                <p class="text-sm text-gray-500">Buat akun admin baru</p>
            </div>
        </div>

        <form action="<?= base_url('/users/admin/store') ?>" method="post" class="space-y-5">

            <!-- Nama -->
            <div>
                <label class="text-sm font-medium text-gray-600 block mb-1">
                    Nama Lengkap
                </label>
                <div class="relative">
                    <i data-lucide="user"
                       class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input name="nama" required
                           placeholder="Masukkan nama lengkap"
                           class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                                  focus:ring-2 focus:ring-indigo-500
                                  focus:border-indigo-500 outline-none">
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="text-sm font-medium text-gray-600 block mb-1">
                    Email
                </label>
                <div class="relative">
                    <i data-lucide="mail"
                       class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input name="email" type="email" required
                           placeholder="Masukkan email"
                           class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                                  focus:ring-2 focus:ring-indigo-500
                                  focus:border-indigo-500 outline-none">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label class="text-sm font-medium text-gray-600 block mb-1">
                    Password
                </label>
                <div class="relative">
                    <i data-lucide="lock"
                       class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input name="password" type="password" required
                           placeholder="Buat password"
                           class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                                  focus:ring-2 focus:ring-indigo-500
                                  focus:border-indigo-500 outline-none">
                </div>
            </div>

            <!-- Action -->
            <div class="flex justify-end gap-3 pt-5 border-t">
                <button type="button"
                        onclick="closeAddAdminModal()"
                        class="px-4 py-2 rounded-xl border
                               text-gray-600 hover:bg-gray-100
                               flex items-center gap-2 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    Batal
                </button>

                <button
                        class="bg-indigo-600 text-white px-6 py-2 rounded-xl
                               hover:bg-indigo-700 transition
                               flex items-center gap-2 shadow">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>
