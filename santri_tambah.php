<?php
require_once 'koneksi.php';
require_once 'flash.php';

$flashes = get_flashes();

// Cek apakah mode edit
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mode = $id > 0 ? 'edit' : 'tambah';

$nama = '';
$kelas = '';
$foto_url = '';

// Jika edit, ambil data lama
if ($mode === 'edit') {
    $sql = "SELECT * FROM santri WHERE id = $id LIMIT 1";
    $result = mysqli_query($koneksi, $sql);
    if (!$result) {
        die('Query gagal: ' . mysqli_error($koneksi));
    }
    $data = mysqli_fetch_assoc($result);
    if (!$data) {
        die('Data santri tidak ditemukan.');
    }
    $nama = $data['nama'];
    $kelas = $data['kelas'];
    $foto_url = $data['foto_url']; // path file foto yang sudah tersimpan (boleh kosong)
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SantriCare - <?php echo $mode === 'edit' ? 'Edit' : 'Tambah'; ?> Santri</title>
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
                    <?php echo $mode === 'edit' ? 'Edit Santri' : 'Tambah Santri'; ?>
                </h2>
                <p class="text-sm text-gray-500">
                    <?php echo $mode === 'edit' ? 'Perbarui data santri' : 'Tambah data santri baru'; ?>
                </p>
            </div>
            <a href="santri.php" class="inline-flex items-center px-4 py-2 rounded-md bg-gray-200 text-gray-800 text-sm font-medium hover:bg-gray-300 transition">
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
            <!-- PENTING: enctype="multipart/form-data" untuk upload file -->
            <form action="santri_proses.php" method="post" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="mode" value="<?php echo $mode === 'edit' ? 'edit' : 'create'; ?>">
                <?php if ($mode === 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                <?php endif; ?>

                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Santri</label>
                    <input type="text" id="nama" name="nama" required
                           value="<?php echo htmlspecialchars($nama); ?>"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                </div>

                <div>
                    <label for="kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <input type="text" id="kelas" name="kelas" required
                           value="<?php echo htmlspecialchars($kelas); ?>"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-accentGreen focus:border-accentGreen text-sm px-3 py-2">
                </div>

                <div>
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Foto (opsional)</label>
                    <!-- INPUT FILE GANTI FOTO URL -->
                    <input type="file" id="foto" name="foto" accept="image/*"
                           class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-accentGreen file:text-white hover:file:bg-emerald-700">
                    <p class="text-xs text-gray-500 mt-1">
                        Format: JPG/PNG, maksimal 2MB.
                    </p>
                    <?php if ($mode === 'edit' && !empty($foto_url)): ?>
                        <p class="text-xs text-gray-500 mt-2">Foto saat ini:</p>
                        <img src="<?php echo htmlspecialchars($foto_url); ?>" alt="Foto santri"
                             class="mt-1 w-16 h-16 rounded-full object-cover border">
                        <p class="text-xs text-gray-400 mt-1">
                            Jika tidak memilih file baru, foto lama akan tetap digunakan.
                        </p>
                    <?php endif; ?>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <a href="santri.php"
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