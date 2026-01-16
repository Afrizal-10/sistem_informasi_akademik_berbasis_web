<div id="modalEditMahasiswa"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl p-6 relative">

        <!-- Close Button -->
        <button onclick="closeEditMahasiswaModal()"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <!-- Title -->
        <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
            <i data-lucide="user-cog" class="w-6 h-6 text-indigo-600"></i>
            Edit Mahasiswa
        </h2>

        <form action="<?= base_url('/users/mahasiswa/update') ?>" method="post" class="space-y-4">

            <!-- ID (hidden) -->
            <input type="hidden" name="id" id="edit_id">

            <!-- Nama -->
            <div class="relative">
                <i data-lucide="user"
                   class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="text" name="nama" id="edit_nama" required
                       placeholder="Nama Lengkap"
                       class="w-full pl-10 pr-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Email -->
            <div class="relative">
                <i data-lucide="mail"
                   class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="email" name="email" id="edit_email" required
                       placeholder="Email"
                       class="w-full pl-10 pr-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- NPM -->
            <div class="relative">
                <i data-lucide="id-card"
                   class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="text" name="npm" id="edit_npm" required
                       placeholder="NPM"
                       class="w-full pl-10 pr-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Program Studi -->
            <div class="relative">
                <i data-lucide="graduation-cap"
                   class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="text" name="prodi" id="edit_prodi" required
                       placeholder="Program Studi"
                       class="w-full pl-10 pr-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Angkatan -->
            <div class="relative">
                <i data-lucide="calendar"
                   class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="number" name="angkatan" id="edit_angkatan" required
                       placeholder="Angkatan"
                       class="w-full pl-10 pr-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Password (Optional) -->
            <div class="relative">
                <i data-lucide="lock"
                   class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="password" name="password"
                       placeholder="Password (kosongkan jika tidak diubah)"
                       class="w-full pl-10 pr-3 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4">
                <button type="button"
                        onclick="closeEditMahasiswaModal()"
                        class="px-4 py-2 rounded-xl border hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Update
                </button>
            </div>

        </form>
    </div>
</div>
