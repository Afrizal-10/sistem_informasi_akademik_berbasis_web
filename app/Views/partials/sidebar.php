<?php
$role = session()->get('role');

// Mapping role ke URL dashboard
$dashboardUrls = [
    'super_admin' => '/dashboard/super-admin',
    'admin'       => '/dashboard/admin',
    'dosen'       => '/dashboard/dosen',
    'mahasiswa'   => '/dashboard/mahasiswa',
];

// Default jika role tidak dikenali
$dashboardUrl = $dashboardUrls[$role] ?? '/login';
?>

<aside class="w-64 bg-white shadow-lg p-5">
    <h1 class="text-xl font-bold mb-6 text-indigo-600">
        LMS UAS
    </h1>

    <ul class="space-y-3 text-sm">

        <!-- DASHBOARD -->
        <li>
            <a href="<?= $dashboardUrl ?>"
               class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                <i data-lucide="layout-dashboard"></i>
                Dashboard
            </a>
        </li>

        <!-- ================= SUPER ADMIN & ADMIN ================= -->
        <?php if (in_array($role, ['super_admin', 'admin'])): ?>

            <li class="pt-3 text-gray-400 uppercase text-xs">
                Manajemen User
            </li>

            <?php if ($role === 'super_admin'): ?>
            <li>
                <a href="/users/admin"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="shield"></i>
                    Admin
                </a>
            </li>
            <?php endif; ?>

            <li>
                <a href="/users/dosen"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="user-cog"></i>
                    Dosen
                </a>
            </li>

            <li>
                <a href="/users/mahasiswa"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="users"></i>
                    Mahasiswa
                </a>
            </li>

            <li class="pt-3 text-gray-400 uppercase text-xs">
                Akademik
            </li>

            <li>
                <a href="/akademik/mata-kuliah"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="book-open"></i>
                    Mata Kuliah
                </a>
            </li>

            <li>
                <a href="/akademik/kelas"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="layers"></i>
                    Kelas
                </a>
            </li>

            <!-- Menu Galeri hanya untuk Admin/Super Admin bisa CRUD -->
            <li>
                <a href="/akademik/galeri"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="image"></i>
                    Galeri
                </a>
            </li>

        <?php endif; ?>

        <!-- ================= DOSEN ================= -->
        <?php if ($role === 'dosen'): ?>
            <li class="pt-3 text-gray-400 uppercase text-xs">
                Akademik
            </li>

            <li>
                <a href="/dosen/mata-kuliah"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="book-open"></i>
                    Mata Kuliah 
                </a>
            </li>

            <li>
                <a href="/dosen/tugas"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="clipboard-list"></i>
                    Tugas
                </a>
            </li>
            <li>
                <a href="/dosen/pengumpulan"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="clipboard"></i>
                    Pengumpulan Tugas
                </a>
            </li>
        <?php endif; ?>

        <!-- ================= MAHASISWA ================= -->
        <?php if ($role === 'mahasiswa'): ?>
            <li class="pt-3 text-gray-400 uppercase text-xs">
                Perkuliahan
            </li>

            <li>
                <a href="/mahasiswa/kelas"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="book"></i>
                    Kelas 
                </a>
            </li>

            <!-- Mahasiswa hanya lihat Galeri -->
            <li>
                <a href="/mahasiswa/galeri"
                   class="flex items-center gap-3 p-2 rounded hover:bg-indigo-50">
                    <i data-lucide="image"></i>
                    Galeri
                </a>
            </li>
        <?php endif; ?>

        <!-- LOGOUT -->
        <li class="pt-6">
            <a href="/logout"
               class="flex items-center gap-3 p-2 rounded
                      text-red-600 hover:bg-red-50">
                <i data-lucide="log-out"></i>
                Logout
            </a>
        </li>

    </ul>
</aside>
