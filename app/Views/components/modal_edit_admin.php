<div id="modalEditAdmin"
     class="fixed inset-0 hidden bg-black/60 z-50 flex items-center justify-center">

    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl animate-fadeIn">

        <!-- Header -->
        <div class="flex items-center gap-2 mb-5">
            <div class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
                <i data-lucide="user-cog" class="w-5 h-5"></i>
            </div>
            <h2 class="font-bold text-lg text-gray-800">Edit Admin</h2>
        </div>

        <form action="<?= base_url('/users/admin/update') ?>" method="post" class="space-y-4">

            <!-- Hidden ID -->
            <input type="hidden" name="id" id="edit_id">

            <!-- Nama -->
            <div class="relative">
                <i data-lucide="user"
                   class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input name="nama" id="edit_nama" required
                       placeholder="Nama lengkap"
                       class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                              outline-none">
            </div>

            <!-- Email -->
            <div class="relative">
                <i data-lucide="mail"
                   class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input name="email" id="edit_email" type="email" required
                       placeholder="Email"
                       class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                              outline-none">
            </div>

            <!-- Action -->
            <div class="flex justify-end gap-3 pt-4">
                <button type="button"
                        onclick="closeEditAdminModal()"
                        class="px-4 py-2 rounded-xl border
                               text-gray-600 hover:bg-gray-100
                               flex items-center gap-2">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    Batal
                </button>

                <button
                        class="bg-indigo-600 text-white px-5 py-2 rounded-xl
                               hover:bg-indigo-700 transition
                               flex items-center gap-2">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    Update
                </button>
            </div>

        </form>
    </div>
</div>
