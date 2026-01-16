<div id="modalAddKelas"
     class="fixed inset-0 hidden bg-black/60 backdrop-blur-sm
            z-50 flex items-center justify-center">

    <div class="bg-white rounded-2xl w-full max-w-md
                p-6 shadow-2xl animate-fadeIn">

        <!-- Header -->
        <div class="flex items-center gap-3 mb-6 pb-4 border-b">
            <div class="bg-indigo-100 text-indigo-600 p-3 rounded-xl">
                <i data-lucide="layout-grid" class="w-5 h-5"></i>
            </div>
            <div>
                <h2 class="font-bold text-lg text-gray-800">
                    Tambah Kelas
                </h2>
                <p class="text-sm text-gray-500">
                    Tambahkan data kelas baru
                </p>
            </div>
        </div>

        <form action="<?= base_url('akademik/kelas/store') ?>"
              method="post"
              class="space-y-4">

            <!-- Nama Kelas -->
            <div>
                <label class="text-sm font-medium text-gray-600 block mb-1">
                    Nama Kelas
                </label>
                <div class="relative">
                    <i data-lucide="layers"
                       class="w-4 h-4 absolute left-3 top-1/2
                              -translate-y-1/2 text-gray-400"></i>

                    <input type="text"
                           name="nama_kelas"
                           required
                           placeholder="Contoh: 3A"
                           class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                                  focus:ring-2 focus:ring-indigo-500
                                  focus:border-indigo-500 outline-none
                                  transition">
                </div>
            </div>

            <!-- Action -->
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button"
                        onclick="closeAddKelasModal()"
                        class="px-4 py-2 rounded-xl border
                               text-gray-600 hover:bg-gray-100
                               flex items-center gap-2 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    Batal
                </button>

                <button type="submit"
                        class="bg-indigo-600 text-white
                               px-6 py-2 rounded-xl
                               hover:bg-indigo-700 transition
                               flex items-center gap-2 shadow">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>
