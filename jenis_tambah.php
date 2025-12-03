<?php
require_once 'koneksi.php';
require_once 'flash.php';

$flashes = get_flashes();

// Cek apakah mode edit
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mode = $id > 0 ? 'edit' : 'tambah';

$nama_pelanggaran = '';
$poin = '';

// Jika edit, ambil data lama
if ($mode === 'edit') {
    $sql = "SELECT * FROM jenis_pelanggaran WHERE id = $id LIMIT 1";
    $result = mysqli_query($koneksi, $sql);
    if (!$result) {
        die('Query gagal: ' . mysqli_error($koneksi));
    }
    $data = mysqli_fetch_assoc($result);
    if (!$data) {
        die('Data jenis pelanggaran tidak ditemukan.');
    }
    $nama_pelanggaran = $data['nama_pelanggaran'];
    $poin = (int)$data['poin'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SantriCare - <?php echo $mode === 'edit' ? 'Edit' : 'Tambah'; ?> Jenis Pelanggaran</title>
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
                <h2 class="text-2xl font-semibold text-gray-800">
                    <?php echo $mode === 'edit' ? 'Edit Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran'; ?>
                </h2>
                <p class="text-sm text-gray-500">
                    <?php echo $mode === 'edit' ? 'Perbarui data jenis pelanggaran' : 'Tambah jenis pelanggaran baru'; ?>
                </p>
            </div>
            <a href="jenis.php" class="inline-flex items-center px-4 py-2 rounded-md bg-gray-200 text-gray-800 text-sm font-medium hover:bg-gray-300 transition">
                <span class="material-icons-outlined text-sm mr-1">arrow_back</span>
                Kembali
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

        <section class="bg-white rounded-lg shadow p-6 max-w-xl">
            <form action="jenis_proses.php" method="post" class="space-y-4">
                <input type="hidden" name="mode" value="<?php echo $mode === 'edit' ? 'edit' : 'create'; ?>">
                <?php if ($mode === 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                <?php endif; ?>

                <div>
                    <label for="nama_pelanggaran" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Pelanggaran
                    </label>
                    <input type="text" id="nama_pelanggaran" name="nama_pelanggaran" required
                           value="<?php echo htmlspecialchars($nama_pelanggaran); ?>"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                </div>

                <div>
                    <label for="poin" class="block text-sm font-medium text-gray-700 mb-1">
                        Poin (angka)
                    </label>
                    <input type="number" id="poin" name="poin" min="1" required
                           value="<?php echo htmlspecialchars($poin); ?>"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                    <p class="text-xs text-gray-500 mt-1">
                        Semakin besar poin, semakin berat tingkat pelanggarannya.
                    </p>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <a href="jenis.php"
                       class="inline-flex items-center px-4 py-2 rounded-md bg-gray-200 text-gray-800 text-sm font-medium hover:bg-gray-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-md bg-accentGreen text-white text-sm font-medium hover:bg-emerald-700 transition">
                        <span class="material-icons-outlined text-sm mr-1">
                            <?php echo $mode === 'edit' ? 'save' : 'add'; ?>
                        </span>
                        <?php echo $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan'; ?>
                    </button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>