<?php
require_once 'koneksi.php';
require_once 'flash.php';

$flashes = get_flashes();

// Ambil semua data jenis pelanggaran
$sql = "SELECT id, nama_pelanggaran, poin FROM jenis_pelanggaran ORDER BY id DESC";
$result = mysqli_query($koneksi, $sql);
if (!$result) {
    die('Query gagal: ' . mysqli_error($koneksi));
}

$jenisData = [];
while ($row = mysqli_fetch_assoc($result)) {
    $jenisData[] = $row;
}

// Notifikasi via query string (?status=...)
$status = isset($_GET['status']) ? $_GET['status'] : '';
$msg = '';
$alertClass = '';

if ($status === 'tambah_sukses') {
    $msg = 'Jenis pelanggaran berhasil ditambahkan.';
    $alertClass = 'bg-green-100 text-green-800 border-green-300';
} elseif ($status === 'edit_sukses') {
    $msg = 'Jenis pelanggaran berhasil diperbarui.';
    $alertClass = 'bg-blue-100 text-blue-800 border-blue-300';
} elseif ($status === 'hapus_sukses') {
    $msg = 'Jenis pelanggaran berhasil dihapus.';
    $alertClass = 'bg-red-100 text-red-800 border-red-300';
} elseif ($status === 'gagal') {
    $msg = 'Terjadi kesalahan. Silakan coba lagi.';
    $alertClass = 'bg-red-100 text-red-800 border-red-300';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SantriCare - Jenis Pelanggaran</title>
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
            <a href="santri.php" class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 transition text-gray-200">
                <span class="material-icons-outlined mr-2 text-sm">group</span>
                <span>Data Santri</span>
            </a>
            <a href="jenis.php" class="flex items-center px-3 py-2 rounded-md bg-accentGreen hover:bg-emerald-700 transition">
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
                <h2 class="text-2xl font-semibold text-gray-800">Jenis Pelanggaran</h2>
                <p class="text-sm text-gray-500">Kelola daftar jenis pelanggaran dan bobot poin</p>
            </div>
            <a href="jenis_tambah.php" class="inline-flex items-center px-4 py-2 rounded-md bg-accentGreen text-white text-sm font-medium hover:bg-emerald-700 transition">
                <span class="material-icons-outlined mr-1 text-sm">add</span>
                Tambah Jenis Pelanggaran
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

        <?php if ($msg): ?>
            <div class="border <?php echo $alertClass; ?> px-4 py-3 rounded-md text-sm">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <section class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Jenis Pelanggaran</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Nama Pelanggaran</th>
                            <th class="px-4 py-2 text-left">Poin</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($jenisData) === 0): ?>
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                                    Belum ada data jenis pelanggaran.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jenisData as $jenis): ?>
                                <tr class="border-b last:border-0 hover:bg-gray-50">
                                    <td class="px-4 py-2 text-gray-600"><?php echo $jenis['id']; ?></td>
                                    <td class="px-4 py-2 text-gray-800">
                                        <?php echo htmlspecialchars($jenis['nama_pelanggaran']); ?>
                                    </td>
                                    <td class="px-4 py-2 text-gray-700">
                                        <?php echo (int)$jenis['poin']; ?> poin
                                    </td>
                                    <td class="px-4 py-2 text-center space-x-2">
                                        <a href="jenis_tambah.php?id=<?php echo $jenis['id']; ?>"
                                           class="inline-flex items-center px-3 py-1 rounded-md bg-blue-500 text-white text-xs hover:bg-blue-600">
                                            <span class="material-icons-outlined text-xs mr-1">edit</span>Edit
                                        </a>
                                        <form action="jenis_proses.php" method="post" class="inline-block"
                                              onsubmit="return confirm('Yakin ingin menghapus jenis pelanggaran ini?');">
                                            <input type="hidden" name="mode" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $jenis['id']; ?>">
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