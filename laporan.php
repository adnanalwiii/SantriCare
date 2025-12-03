<?php
require_once 'koneksi.php';
require_once 'flash.php';

// Ambil list santri untuk dropdown
$sqlSantri = "SELECT id, nama, kelas FROM santri ORDER BY nama ASC";
$resSantri = mysqli_query($koneksi, $sqlSantri);
if (!$resSantri) {
    die('Query santri gagal: ' . mysqli_error($koneksi));
}
$santriList = [];
while ($row = mysqli_fetch_assoc($resSantri)) {
    $santriList[] = $row;
}

$selectedId = isset($_GET['santri_id']) ? (int) $_GET['santri_id'] : 0;
$riwayat = [];
$totalPoin = 0;

if ($selectedId > 0) {
    $sqlHistory = "
        SELECT 
            dp.id,
            dp.tanggal,
            s.nama AS nama_santri,
            s.kelas,
            jp.nama_pelanggaran,
            jp.poin
        FROM data_pelanggaran dp
        JOIN santri s ON s.id = dp.santri_id
        JOIN jenis_pelanggaran jp ON jp.id = dp.jenis_pelanggaran_id
        WHERE dp.santri_id = $selectedId
        ORDER BY dp.tanggal DESC, dp.id DESC
    ";
    $resHistory = mysqli_query($koneksi, $sqlHistory);
    if (!$resHistory) {
        die('Query riwayat gagal: ' . mysqli_error($koneksi));
    }
    while ($row = mysqli_fetch_assoc($resHistory)) {
        $riwayat[] = $row;
        $totalPoin += (int) $row['poin'];
    }
}

$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SantriCare - Laporan Pelanggaran</title>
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
            <a href="jenis.php" class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 transition text-gray-200">
                <span class="material-icons-outlined mr-2 text-sm">warning</span>
                <span>Jenis Pelanggaran</span>
            </a>
            <a href="input_pelanggaran.php" class="flex items-center px-3 py-2 rounded-md hover:bg-gray-700 transition text-gray-200">
                <span class="material-icons-outlined mr-2 text-sm">edit</span>
                <span>Input Pelanggaran</span>
            </a>
            <a href="laporan.php" class="flex items-center px-3 py-2 rounded-md bg-accentGreen hover:bg-emerald-700 transition">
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
                <h2 class="text-2xl font-semibold text-gray-800">Laporan Pelanggaran per Santri</h2>
                <p class="text-sm text-gray-500">Lihat riwayat pelanggaran berdasarkan santri</p>
            </div>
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

        <!-- Filter Santri -->
        <section class="bg-white rounded-lg shadow p-4">
            <form action="laporan.php" method="get" class="flex flex-col md:flex-row md:items-end md:space-x-4 space-y-3 md:space-y-0">
                <div class="flex-1">
                    <label for="santri_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Santri</label>
                    <select id="santri_id" name="santri_id"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                        <option value="0">-- Pilih Santri --</option>
                        <?php foreach ($santriList as $s): ?>
                            <option value="<?php echo $s['id']; ?>" <?php echo $selectedId === (int)$s['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s['nama'] . ' (' . $s['kelas'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-md bg-accentGreen text-white text-sm font-medium hover:bg-emerald-700 transition">
                        <span class="material-icons-outlined text-sm mr-1">search</span>
                        Tampilkan
                    </button>
                </div>
            </form>
        </section>

        <!-- Tabel Riwayat -->
        <?php if ($selectedId > 0): ?>
            <section class="bg-white rounded-lg shadow p-4 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Riwayat Pelanggaran</h3>
                        <p class="text-xs text-gray-500">
                            Menampilkan riwayat pelanggaran untuk santri terpilih.
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Total Poin Pelanggaran</p>
                        <p class="text-xl font-semibold <?php echo $totalPoin > 50 ? 'text-red-600' : 'text-green-600'; ?>">
                            <?php echo $totalPoin; ?> poin
                        </p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Pelanggaran</th>
                                <th class="px-4 py-2 text-left">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($riwayat) === 0): ?>
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                        Belum ada data pelanggaran untuk santri ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($riwayat as $row): ?>
                                    <tr class="border-b last:border-0 hover:bg-gray-50">
                                        <td class="px-4 py-2 text-gray-700">
                                            <?php echo htmlspecialchars($row['tanggal']); ?>
                                        </td>
                                        <td class="px-4 py-2 text-gray-800">
                                            <?php echo htmlspecialchars($row['nama_pelanggaran']); ?>
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            <?php echo (int)$row['poin']; ?> poin
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>