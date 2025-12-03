<?php
require_once 'koneksi.php';
require_once 'flash.php';



// Ambil semua data santri
$sql = "SELECT id, nama, kelas, foto_url FROM santri ORDER BY id DESC";
$result = mysqli_query($koneksi, $sql);
if (!$result) {
    die('Query gagal: ' . mysqli_error($koneksi));
}

$santriData = [];
while ($row = mysqli_fetch_assoc($result)) {
    $santriData[] = $row;
}

$flashes = get_flashes();
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SantriCare - Data Santri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sidebar: '#1F2937',
                        accentGreen: '#00695C',
                        accentOrange: '#FB8C00',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-sidebar text-white flex flex-col">
        <div class="px-6 py-6 border-b border-gray-700">
            <h1 class="text-2xl font-bold tracking-wide">SantriCare</h1>
            <p class="text-sm text-gray-300 mt-1">Monitoring Pelanggaran Santri</p>
        </div>
        <nav class="flex-1 px-4 py-4 space-y-2 text-sm">
            <a href="index.php" class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 transition text-gray-200">
                <span class="material-icons-outlined mr-2 text-sm">dashboard</span>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="santri.php" class="flex items-center px-3 py-2 rounded-md bg-accentGreen hover:bg-emerald-700 transition">
                <span class="material-icons-outlined mr-2 text-sm">group</span>
                <span>Data Santri</span>
            </a>
            <a href="jenis.php" class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 transition text-gray-200">
                <span class="material-icons-outlined mr-2 text-sm">warning</span>
                <span>Jenis Pelanggaran</span>
            </a>
            <a href="input_pelanggaran.php" class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 transition text-gray-200">
                <span class="material-icons-outlined mr-2 text-sm">edit</span>
                <span>Input Pelanggaran</span>
            </a>
            <a href="laporan.php" class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 transition text-gray-200">
                <span class="material-icons-outlined mr-2 text-sm">analytics</span>
                <span>Laporan</span>
            </a>
        </nav>
        <div class="px-6 py-4 border-t border-gray-700 text-xs text-gray-400">
            &copy; <?php echo date('Y'); ?> SantriCare.
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 space-y-6">
        <header class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">Data Santri</h2>
                <p class="text-sm text-gray-500">Kelola daftar santri</p>
            </div>
            <a href="santri_tambah.php" class="inline-flex items-center px-4 py-2 rounded-md bg-accentGreen text-white text-sm font-medium hover:bg-emerald-700 transition">
                <span class="material-icons-outlined mr-1 text-sm">add</span>
                Tambah Santri
            </a>
        </header>

        <?php if (!empty($flashes)): ?>
    <div class="space-y-2">
        <?php foreach ($flashes as $flash): ?>
            <?php
                $baseClass = 'border px-4 py-3 rounded-md text-sm';
                $type = $flash['type'] ?? 'info';
                if ($type === 'success') {
                    $class = $baseClass . ' bg-green-100 text-green-800 border-green-300';
                } elseif ($type === 'error') {
                    $class = $baseClass . ' bg-red-100 text-red-800 border-red-300';
                } elseif ($type === 'warning') {
                    $class = $baseClass . ' bg-yellow-100 text-yellow-800 border-yellow-300';
                } else {
                    $class = $baseClass . ' bg-blue-100 text-blue-800 border-blue-300';
                }
            ?>
            <div class="<?php echo $class; ?>">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

        <section class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Santri</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Kelas</th>
                            <th class="px-4 py-2 text-left">Foto</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($santriData) === 0): ?>
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                                    Belum ada data santri.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($santriData as $santri): ?>
                                <tr class="border-b last:border-0 hover:bg-gray-50">
                                    <td class="px-4 py-2 text-gray-600"><?php echo $santri['id']; ?></td>
                                    <td class="px-4 py-2 text-gray-800">
                                        <?php echo htmlspecialchars($santri['nama']); ?>
                                    </td>
                                    <td class="px-4 py-2 text-gray-700">
                                        <?php echo htmlspecialchars($santri['kelas']); ?>
                                    </td>
                                    <td class="px-4 py-2 text-gray-600">
                                        <?php echo htmlspecialchars($santri['foto_url']); ?>
                                    </td>
                                    <td class="px-4 py-2 text-center space-x-2">
                                        <a href="santri_tambah.php?id=<?php echo $santri['id']; ?>"
                                           class="inline-flex items-center px-3 py-1 rounded-md bg-blue-500 text-white text-xs hover:bg-blue-600">
                                            <span class="material-icons-outlined text-xs mr-1">edit</span>Edit
                                        </a>
                                        <form action="santri_proses.php" method="post" class="inline-block"
                                              onsubmit="return confirm('Yakin ingin menghapus santri ini?');">
                                            <input type="hidden" name="mode" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $santri['id']; ?>">
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1 rounded-md bg-red-500 text-white text-xs hover:bg-red-600">
                                                <span class="material-icons-outlined text-xs mr-1">delete</span>Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>