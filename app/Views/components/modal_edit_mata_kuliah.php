<div id="modalEditMataKuliah"
     class="fixed inset-0 hidden bg-black/60 z-50 flex items-center justify-center">

    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl animate-fadeIn">

        <!-- Header -->
        <div class="flex items-center gap-3 mb-5">
            <div class="bg-indigo-100 text-indigo-600 p-2 rounded-xl">
                <i data-lucide="edit-3" class="w-5 h-5"></i>
            </div>
            <h2 class="font-bold text-lg text-gray-800">Edit Mata Kuliah</h2>
        </div>

        <form action="<?= base_url('akademik/mata-kuliah/update') ?>" method="post" class="space-y-4">

            <input type="hidden" name="id" id="edit_id">

            <!-- Nama MK -->
            <input type="text" name="nama_mk" id="edit_nama_mk" placeholder="Nama Mata Kuliah"
                   class="w-full px-4 py-2 border rounded-xl" required>

            <!-- SKS -->
            <input type="number" name="sks" id="edit_sks" placeholder="Jumlah SKS"
                   class="w-full px-4 py-2 border rounded-xl" required>

            <!-- Dosen -->
            <select name="dosen_id" id="edit_dosen_id" class="w-full px-4 py-2 border rounded-xl" required>
                <?php foreach ($dosens as $dosen): ?>
                    <option value="<?= $dosen['id'] ?>"><?= esc($dosen['nama']) ?></option>
                <?php endforeach ?>
            </select>

            <!-- Kelas -->
            <select name="kelas_id" id="edit_kelas_id" class="w-full px-4 py-2 border rounded-xl" required>
                <?php foreach ($kelas as $k): ?>
                    <option value="<?= $k['id'] ?>"><?= esc($k['nama_kelas']) ?></option>
                <?php endforeach ?>
            </select>

            <!-- Hari -->
            <input type="text" name="hari" id="edit_hari" placeholder="Hari" class="w-full px-4 py-2 border rounded-xl" required>

            <!-- Jam Mulai -->
            <input type="time" name="jam_mulai" id="edit_jam_mulai" class="w-full px-4 py-2 border rounded-xl" required>

            <!-- Jam Selesai -->
            <input type="time" name="jam_selesai" id="edit_jam_selesai" class="w-full px-4 py-2 border rounded-xl" required>

            <!-- Action -->
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeEditMataKuliahModal()"
                        class="px-4 py-2 border rounded-xl">Batal</button>

                <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-xl">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>
