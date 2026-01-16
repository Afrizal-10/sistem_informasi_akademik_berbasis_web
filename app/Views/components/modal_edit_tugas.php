<div id="modalEditTugas" class="fixed inset-0 hidden bg-black/60 z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl animate-fadeIn">

        <!-- Header -->
        <div class="flex items-center gap-3 mb-5">
            <div class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
                <i data-lucide="edit" class="w-5 h-5"></i>
            </div>
            <h2 class="font-bold text-lg text-gray-800">Edit Tugas</h2>
        </div>

        <form id="formEditTugas" action="" method="post" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="edit_id">

            <!-- Mata Kuliah -->
            <div class="relative">
                <i data-lucide="book" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <select name="mata_kuliah_id" id="edit_mata_kuliah_id" required class="w-full pl-10 pr-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    <option value="" disabled>Pilih Mata Kuliah</option>
                    <?php foreach ($mata_kuliah as $mk): ?>
                        <option value="<?= $mk['id'] ?>"><?= esc($mk['nama_mk']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <!-- Judul -->
            <div class="relative">
                <i data-lucide="file-text" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="judul" id="edit_judul" required placeholder="Judul Tugas" class="w-full pl-10 pr-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <!-- Deskripsi -->
            <div class="relative">
                <i data-lucide="align-left" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <textarea name="deskripsi" id="edit_deskripsi" placeholder="Deskripsi tugas" class="w-full pl-10 pr-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"></textarea>
            </div>

            <!-- Deadline -->
            <div class="relative">
                <i data-lucide="calendar" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="date" name="deadline" id="edit_deadline" required class="w-full pl-10 pr-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <!-- File -->
            <div class="relative">
                <i data-lucide="upload" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="file" name="file" class="w-full pl-10 pr-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <!-- Action -->
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeEditTugasModal()" class="px-4 py-2 rounded-xl border text-gray-600 hover:bg-gray-100 flex items-center gap-2">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </button>
                <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-xl hover:bg-indigo-700 transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
