<?php
require_once 'koneksi.php';

// Query untuk mengambil total poin per santri
$sql = "
    SELECT 
        s.id,
        s.nama,
        s.kelas,
        s.foto_url,
        IFNULL(SUM(jp.poin), 0) AS total_poin
    FROM santri s
    LEFT JOIN data_pelanggaran dp ON dp.santri_id = s.id
    LEFT JOIN jenis_pelanggaran jp ON jp.id = dp.jenis_pelanggaran_id
    GROUP BY s.id, s.nama, s.kelas, s.foto_url
    ORDER BY total_poin DESC
";

$result = mysqli_query($koneksi, $sql);

if (!$result) {
    die('Query gagal: ' . mysqli_error($koneksi));
}

$santriData = [];
while ($row = mysqli_fetch_assoc($result)) {
    $santriData[] = $row;
}

// --- Data untuk Chart: jumlah pelanggaran per bulan 12 bulan terakhir ---
$chartSql = "
    SELECT 
        DATE_FORMAT(tanggal, '%Y-%m') AS ym,
        COUNT(*) AS total
    FROM data_pelanggaran
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
    GROUP BY ym
    ORDER BY ym
";

$chartResult = mysqli_query($koneksi, $chartSql);
if (!$chartResult) {
    die('Query chart gagal: ' . mysqli_error($koneksi));
}

$perMonth = [];
while ($row = mysqli_fetch_assoc($chartResult)) {
    $perMonth[$row['ym']] = (int)$row['total'];
}

// Susun label bulan (Jan–Des) dan data untuk 12 bulan terakhir (termasuk bulan ini)
$bulanIndo = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
];

$chartLabels = [];
$chartData = [];

for ($i = 11; $i >= 0; $i--) {
    $timestamp = strtotime("-$i months");
    $ym = date('Y-m', $timestamp);
    $monthIndex = (int) date('n', $timestamp);

    $chartLabels[] = $bulanIndo[$monthIndex];
    $chartData[] = isset($perMonth[$ym]) ? $perMonth[$ym] : 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SantriCare - Dashboard Pelanggaran</title>
    <!-- Tailwind CSS via CDN (Play CDN) -->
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
    <!-- (Opsional) Material Icons, jika ingin ikon tampil -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <!-- Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-sidebar text-white flex flex-col">
        <div class="px-6 py-6 border-b border-gray-700">
            <h1 class="text-2xl font-bold tracking-wide">SantriCare</h1>
            <p class="text-sm text-gray-300 mt-1">Monitoring Pelanggaran Santri</p>
        </div>
        <nav class="flex-1 px-4 py-4 space-y-2 text-sm">
            <a href="index.php" class="flex items-center px-3 py-2 rounded-md bg-accentGreen hover:bg-emerald-700 transition">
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
                <h2 class="text-2xl font-semibold text-gray-800">Dashboard Pelanggaran</h2>
                <p class="text-sm text-gray-500">Rekap poin pelanggaran per santri</p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-accentGreen text-white text-xs font-medium">Status Aktif</span>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-accentOrange text-white text-xs font-medium">
                    Tahun Ajaran <?php echo date('Y'); ?>
                </span>
            </div>
        </header>

        <!-- Top Pelanggar + Ringkasan -->
        <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Pelanggar</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="px-4 py-2 text-left">#</th>
                                <th class="px-4 py-2 text-left">Santri</th>
                                <th class="px-4 py-2 text-left">Kelas</th>
                                <th class="px-4 py-2 text-center">Total Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($santriData) === 0): ?>
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada data pelanggaran.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>
                                <?php foreach ($santriData as $santri): ?>
                                    <?php 
                                        $total_poin = (int)$santri['total_poin'];
                                        if ($total_poin > 50) {
                                            $poinClass = 'text-red-600 font-bold';
                                        } else {
                                            $poinClass = 'text-green-600';
                                        }
                                    ?>
                                    <tr class="border-b last:border-0 hover:bg-gray-50">
                                        <td class="px-4 py-2 text-gray-600"><?php echo $no++; ?></td>
                                        <td class="px-4 py-2 flex items-center space-x-3">
                                            <?php if (!empty($santri['foto_url'])): ?>
                                                <img src="<?php echo htmlspecialchars($santri['foto_url']); ?>" 
                                                     alt="Foto <?php echo htmlspecialchars($santri['nama']); ?>" 
                                                     class="w-8 h-8 rounded-full object-cover">
                                            <?php else: ?>
                                                <div class="w-8 h-8 rounded-full bg-accentGreen text-white flex items-center justify-center text-xs font-semibold">
                                                    <?php echo strtoupper(substr($santri['nama'], 0, 2)); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="text-sm font-medium text-gray-800">
                                                    <?php echo htmlspecialchars($santri['nama']); ?>
                                                </div>
                                                <div class="text-xs text-gray-500">ID: <?php echo $santri['id']; ?></div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-gray-700">
                                            <?php echo htmlspecialchars($santri['kelas']); ?>
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <span class="<?php echo $poinClass; ?>"><?php echo $total_poin; ?> poin</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 flex flex-col space-y-4">
                <h3 class="text-lg font-semibold text-gray-800">Ringkasan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Total Santri</span>
                        <span class="font-semibold text-gray-800"><?php echo count($santriData); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Batas Poin Aman</span>
                        <span class="font-semibold text-green-600">&le; 50 poin</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Indikator Bahaya</span>
                        <span class="font-semibold text-red-600">&gt; 50 poin</span>
                    </div>
                </div>
                <div class="mt-4 p-3 rounded-md bg-accentOrange/10 text-xs text-gray-700 border border-accentOrange/40">
                    <p class="font-semibold text-accentOrange mb-1">Catatan:</p>
                    <p>Santri dengan total poin &gt; 50 ditandai dengan teks merah tebal sebagai prioritas pembinaan.</p>
                </div>
            </div>
        </section>

        <!-- Grafik Analisis Pelanggaran per Bulan (Chart.js) -->
        <section class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Grafik Pelanggaran 12 Bulan Terakhir</h3>
            <p class="text-xs text-gray-500 mb-2">
                Menampilkan jumlah kasus pelanggaran per bulan dalam 12 bulan terakhir.
            </p>
            <div class="w-full h-72">
                <canvas id="pelanggaranChart"></canvas>
            </div>
        </section>
    </main>

    <script>
        const pelanggaranLabels = <?php echo json_encode($chartLabels); ?>;
        const pelanggaranData = <?php echo json_encode($chartData); ?>;

        const ctx = document.getElementById('pelanggaranChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: pelanggaranLabels,
                datasets: [{
                    label: 'Jumlah Kasus Pelanggaran',
                    data: pelanggaranData,
                    backgroundColor: 'rgba(0, 105, 92, 0.6)',
                    borderColor: 'rgba(0, 105, 92, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>