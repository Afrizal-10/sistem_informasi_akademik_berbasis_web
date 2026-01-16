<div id="modalEditGaleri" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-2xl w-96 p-6 relative">
        <h2 class="text-lg font-bold mb-4">Edit Foto Galeri</h2>
        <form id="formEditGaleri" method="post" enctype="multipart/form-data">
            <input type="hidden" name="edit_galeri_id" id="edit_galeri_id">

            <!-- Mahasiswa -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Mahasiswa</label>
                <select name="mahasiswa_id" id="edit_mahasiswa_id" required class="w-full border rounded px-3 py-2 text-sm">
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php foreach ($mahasiswa as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= esc($m['nama']) ?> (<?= esc($m['npm']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Judul -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Judul</label>
                <input type="text" name="judul" id="edit_judul" class="w-full border rounded px-3 py-2 text-sm" placeholder="Judul foto" required>
            </div>

            <!-- Foto -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Foto (kosongkan jika tidak ingin diganti)</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-sm">
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeEditGaleriModal()" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">Simpan</button>
            </div>
        </form>

        <!-- Close button -->
        <button onclick="closeEditGaleriModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">&times;</button>
    </div>
</div>
