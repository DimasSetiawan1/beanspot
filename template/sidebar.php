<!-- ===========================
     SIDEBAR BEANSPOT
=========================== -->

<div id="sidebar">
    <div class="sidebar-header">
        <button id="toggleSidebar">☰</button>
        <h3>☕ BEANSPOT</h3>
        <small>Inventory System</small>
    </div>

    <ul class="menu">
        <li><a href="/beanspot/dashboard.php">🏠 Dashboard</a></li>
        <li><a href="/beanspot/admin/bahan_baku/data_bahan_baku.php">📦 Data Bahan Baku</a></li>
        <li><a href="/beanspot/admin/transaksi_pemakaian/data_pemakaian.php">📋 Data Pemakaian</a></li>
        <li><a href="/beanspot/admin/transaksi_pemesanan/data_pemesanan.php">🛒 Pengajuan Pemesanan</a></li>

        <?php if (isset($_SESSION['level']) && $_SESSION['level'] === 'cos') { ?>
            <?php
            $notifikasi_pemesanan = 0;
            if (isset($koneksi)) {
                $hasil_notifikasi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi_pemesanan WHERE status = 'Menunggu'");
                if ($hasil_notifikasi) {
                    $data_notifikasi = mysqli_fetch_assoc($hasil_notifikasi);
                    $notifikasi_pemesanan = (int) $data_notifikasi['total'];
                }
            }
            ?>

            <li>
                <a href="/beanspot/admin/transaksi_pemesanan/persetujuan_pemesanan.php">
                    🔔 Persetujuan Kasir
                    <?php if ($notifikasi_pemesanan > 0) { ?>
                        <span class="badge-notifikasi"><?= $notifikasi_pemesanan; ?></span>
                    <?php } ?>
                </a>
            </li>

            <li class="menu-divider"></li>
            <li><a href="/beanspot/admin/user/data_user.php">👥 Manajemen User</a></li>
            <li><a href="/beanspot/admin/laporan/index.php">🖨️ Laporan</a></li>
        <?php } ?>

        <li><a href="/beanspot/logout.php">🚪 Logout</a></li>
    </ul>
</div>

<style>
body { margin:0; padding:0; background:#F5F1EA; font-family:Arial, Helvetica, sans-serif; }
#sidebar { width:250px; height:100vh; position:fixed; left:0; top:0; background:linear-gradient(180deg,#6F4E37,#4A2818); transition:.3s; overflow-y:auto; overflow-x:hidden; z-index:999; box-shadow:4px 0 10px rgba(0,0,0,.15); }
#sidebar.hide { left:-250px; }
.sidebar-header { text-align:center; padding:20px; color:white; border-bottom:1px solid rgba(255,255,255,.2); }
.sidebar-header h3 { margin-top:15px; margin-bottom:5px; font-weight:700; }
.sidebar-header small { color:#F5E6D3; }
#toggleSidebar { background:white; color:#6F4E37; border:none; width:42px; height:42px; border-radius:10px; cursor:pointer; font-size:20px; transition:.3s; }
#toggleSidebar:hover { background:#F5E6D3; }
.menu { list-style:none; margin:0; padding:15px 0; }
.menu li { margin-bottom:5px; }
.menu li a { display:block; color:white; text-decoration:none; padding:14px 22px; transition:.3s; font-size:15px; }
.menu li a:hover { background:#8B5E3C; padding-left:28px; }
.menu-divider { height:1px; margin:18px 20px; background:rgba(255,255,255,.22); }
.badge-notifikasi { background:#dc3545; color:white; border-radius:12px; padding:2px 7px; font-size:12px; margin-left:5px; }
.content { margin-left:250px; padding:25px; transition:.3s; }
.content.full { margin-left:0; }
#sidebar::-webkit-scrollbar { width:6px; }
#sidebar::-webkit-scrollbar-thumb { background:rgba(255,255,255,.3); border-radius:10px; }
</style>

<script>
const sidebar = document.getElementById("sidebar");
const content = document.querySelector(".content");
const toggleSidebar = document.getElementById("toggleSidebar");

toggleSidebar.onclick = function () {
    sidebar.classList.toggle("hide");
    if (content) {
        content.classList.toggle("full");
    }
};
</script>
