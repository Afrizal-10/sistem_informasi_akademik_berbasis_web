<div id="modalAddMataKuliah"
     class="fixed inset-0 hidden bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center">

    <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-xl animate-fadeIn">

        <!-- HEADER -->
        <div class="flex items-center gap-3 mb-6">
            <div class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
                <i data-lucide="book-plus" class="w-5 h-5"></i>
            </div>
            <h2 class="font-bold text-lg text-gray-800">Tambah Mata Kuliah</h2>
        </div>

        <!-- FORM -->
        <form action="<?= base_url('akademik/mata-kuliah/store') ?>" method="post" class="space-y-4">

            <!-- Nama MK -->
            <div class="relative">
                <i data-lucide="book-open"
                   class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="nama_mk" required
                       placeholder="Nama Mata Kuliah"
                       class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <!-- SKS -->
            <div class="relative">
                <i data-lucide="hash"
                   class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="number" name="sks" min="1" max="6" required
                       placeholder="Jumlah SKS"
                       class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <!-- DOSEN -->
            <div class="relative">
                <i data-lucide="user"
                   class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select name="dosen_id" required
                        class="w-full pl-10 pr-4 py-2.5 border rounded-xl bg-white
                               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    <option value="">Pilih Dosen</option>
                    <?php foreach ($dosens as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= esc($d['nama']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <!-- KELAS -->
            <div class="relative">
                <i data-lucide="layout-grid"
                   class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select name="kelas_id" required
                        class="w-full pl-10 pr-4 py-2.5 border rounded-xl bg-white
                               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    <option value="">Pilih Kelas</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= $k['id'] ?>"><?= esc($k['nama_kelas']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <!-- HARI -->
            <div class="relative">
                <i data-lucide="calendar"
                   class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="hari" required
                       placeholder="Hari (contoh: Senin)"
                       class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <!-- JAM -->
            <div class="grid grid-cols-2 gap-4">
                <div class="relative">
                    <i data-lucide="clock"
                       class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="time" name="jam_mulai" required
                           class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>

                <div class="relative">
                    <i data-lucide="clock"
                       class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="time" name="jam_selesai" required
                           class="w-full pl-10 pr-4 py-2.5 border rounded-xl
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                </div>
            </div>

            <!-- ACTION -->
            <div class="flex justify-end gap-3 pt-6">
                <button type="button"
                        onclick="closeAddMataKuliahModal()"
                        class="px-4 py-2 rounded-xl border text-gray-600
                               hover:bg-gray-100 flex items-center gap-2">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    Batal
                </button>

                <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-xl
                               hover:bg-indigo-700 transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>
