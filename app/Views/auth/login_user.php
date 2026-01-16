<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-center min-h-screen bg-gray-50 px-4">
    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden max-w-4xl w-full grid grid-cols-1 md:grid-cols-2">

        <!-- LEFT SIDE INFO -->
        <div class="hidden md:flex flex-col justify-center items-center bg-gradient-to-br from-emerald-500 to-teal-600 text-white p-10">
            <h1 class="text-3xl font-bold mb-4">Sistem Akademik</h1>
            <p class="text-center opacity-90">
                Masuk sebagai <span class="font-semibold">Dosen / Mahasiswa</span> untuk mengakses kelas dan tugas.
            </p>
        </div>

        <!-- RIGHT SIDE FORM -->
        <div class="p-8 md:p-10">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Login User</h2>
            <p class="text-gray-500 mb-6">Gunakan NIDN atau NPM dan password Anda</p>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="mb-4 p-3 rounded-xl bg-red-100 text-red-700 text-sm">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/login/user') ?>" method="post" class="space-y-5">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Identitas</label>
                    <input type="text" name="username" placeholder="NPM / NIDN" required
                           class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required
                           class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <button type="submit"
                        class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-3 rounded-xl transition duration-200">
                    Login
                </button>
            </form>

            <p class="text-center text-sm text-gray-400 mt-6">
                © <?= date('Y') ?> Sistem Akademik
            </p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
