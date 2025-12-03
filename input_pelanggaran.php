<?php
require_once 'koneksi.php';
require_once 'flash.php';

$flashes = get_flashes();

// Ambil list santri
$sqlSantri = "SELECT id, nama FROM santri ORDER BY nama ASC";
$resSantri = mysqli_query($koneksi, $sqlSantri);
if (!$resSantri) {
    die('Query santri gagal: ' . mysqli_error($koneksi));
}
$santriList = [];
while ($row = mysqli_fetch_assoc($resSantri)) {
    $santriList[] = $row;
}

// Ambil list jenis pelanggaran
$sqlJenis = "SELECT id, nama_pelanggaran, poin FROM jenis_pelanggaran ORDER BY nama_pelanggaran ASC";
$resJenis = mysqli_query($koneksi, $sqlJenis);
if (!$resJenis) {
    die('Query jenis pelanggaran gagal: ' . mysqli_error($koneksi));
}
$jenisList = [];
while ($row = mysqli_fetch_assoc($resJenis)) {
    $jenisList[] = $row;
}

// Proses submit form
$status = '';
$msg = '';
$alertClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $santri_id = isset($_POST['santri_id']) ? (int) $_POST['santri_id'] : 0;
    $jenis_id = isset($_POST['jenis_id']) ? (int) $_POST['jenis_id'] : 0;
    $tanggal = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';

    if ($santri_id <= 0 || $jenis_id <= 0 || $tanggal === '') {
        $status = 'gagal';
        $msg = 'Semua field wajib diisi.';
        $alertClass = 'bg-red-100 text-red-800 border-red-300';
    } else {
        $tanggal_safe = mysqli_real_escape_string($koneksi, $tanggal);
        $sqlInsert = "
            INSERT INTO data_pelanggaran (santri_id, jenis_pelanggaran_id, tanggal)
            VALUES ($santri_id, $jenis_id, '$tanggal_safe')
        ";
        $ok = mysqli_query($koneksi, $sqlInsert);
        if ($ok) {
            $status = 'sukses';
            $msg = 'Data pelanggaran berhasil disimpan.';
            $alertClass = 'bg-green-100 text-green-800 border-green-300';
        } else {
            $status = 'gagal';
            $msg = 'Gagal menyimpan data pelanggaran.';
            $alertClass = 'bg-red-100 text-red-800 border-red-300';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SantriCare - Input Pelanggaran</title>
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
            <a href="input_pelanggaran.php" class="flex items-center px-3 py-2 rounded-md bg-accentGreen hover:bg-emerald-700 transition">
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
                <h2 class="text-2xl font-semibold text-gray-800">Input Pelanggaran</h2>
                <p class="text-sm text-gray-500">Catat pelanggaran baru untuk santri</p>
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

        <?php if ($status): ?>
            <div class="border <?php echo $alertClass; ?> px-4 py-3 rounded-md text-sm">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <section class="bg-white rounded-lg shadow p-6 max-w-xl">
            <form action="input_pelanggaran.php" method="post" class="space-y-4">
                <div>
                    <label for="santri_id" class="block text-sm font-medium text-gray-700 mb-1">Nama Santri</label>
                    <select id="santri_id" name="santri_id" required
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                        <option value="">-- Pilih Santri --</option>
                        <?php foreach ($santriList as $s): ?>
                            <option value="<?php echo $s['id']; ?>">
                                <?php echo htmlspecialchars($s['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="jenis_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis Pelanggaran</label>
                    <select id="jenis_id" name="jenis_id" required
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                        <option value="">-- Pilih Jenis Pelanggaran --</option>
                        <?php foreach ($jenisList as $j): ?>
                            <option value="<?php echo $j['id']; ?>">
                                <?php echo htmlspecialchars($j['nama_pelanggaran']); ?> (<?php echo $j['poin']; ?> poin)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelanggaran</label>
                    <input type="date" id="tanggal" name="tanggal" required
                           value="<?php echo isset($_POST['tanggal']) ? htmlspecialchars($_POST['tanggal']) : date('Y-m-d'); ?>"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="reset"
                            class="inline-flex items-center px-4 py-2 rounded-md bg-gray-200 text-gray-800 text-sm font-medium hover:bg-gray-300 transition">
                        Reset
                    </button>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-md bg-accentGreen text-white text-sm font-medium hover:bg-emerald-700 transition">
                        <span class="material-icons-outlined text-sm mr-1">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>