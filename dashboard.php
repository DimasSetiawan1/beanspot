<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

$bahan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM bahan_baku"));
$pemakaian = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transaksi_pemakaian"));
$user = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user"));
$stok_min = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM bahan_baku WHERE stok <= stok_minimum"));
$is_cos = isset($_SESSION['level']) && $_SESSION['level'] === 'cos';

include "template/header.php";
?>

<style>
.navbar-custom { margin-bottom:25px; padding:18px 25px; border-radius:16px; background:#fffdfa; box-shadow:0 5px 18px rgba(91,55,33,.08); }
.navbar-custom h3, .navbar-custom h5 { color:#56301d; font-weight:700; }
.stat-card { position:relative; min-height:165px; overflow:hidden; padding:24px; border:1px solid #f0e4d7; border-radius:22px; background:#fffdfa; box-shadow:0 8px 22px rgba(91,55,33,.08); }
.stat-icon { display:inline-flex; align-items:center; justify-content:center; width:52px; height:52px; margin-bottom:12px; border-radius:50%; background:#f7eadb; font-size:25px; }
.stat-card h6 { margin:0; color:#4d2d1d; font-size:16px; font-weight:600; }
.stat-card h2 { margin:8px 0 0; color:#63341d; font-size:35px; font-weight:700; }
.stat-bean { position:absolute; right:18px; bottom:10px; opacity:.65; font-size:32px; transform:rotate(-25deg); }
.welcome-card { position:relative; min-height:410px; overflow:hidden; padding:55px 46px; border:1px solid #eedccb; border-radius:24px; background:linear-gradient(130deg,#fffaf2,#fff0dc); box-shadow:0 8px 22px rgba(91,55,33,.08); }
.welcome-card::before { content:""; position:absolute; width:380px; height:170px; top:-70px; left:-55px; border-radius:50%; background:#f2cba8; opacity:.55; transform:rotate(-18deg); }
.welcome-card::after { content:""; position:absolute; width:450px; height:220px; right:-160px; bottom:-115px; border-radius:50%; background:#d99a68; opacity:.45; transform:rotate(-22deg); }
.coffee-illustration { position:absolute; z-index:2; bottom:33px; left:35px; font-size:155px; line-height:1; filter:drop-shadow(0 14px 10px rgba(93,49,23,.18)); }
.welcome-content { position:relative; z-index:3; max-width:500px; margin-left:auto; }
.welcome-content h1 { margin:0 0 18px; color:#63341d; font-size:34px; font-weight:700; line-height:1.3; }
.welcome-content p { margin-bottom:24px; color:#8a6247; font-size:20px; line-height:1.45; }
.date-time { display:inline-block; padding:10px 15px; border-radius:10px; background:rgba(111,78,55,.10); color:#714329; font-size:14px; }
.menu-system { overflow:hidden; border:1px solid #efdfd0; border-radius:24px; background:#fffdfa; box-shadow:0 8px 22px rgba(91,55,33,.08); }
.menu-system-header { display:flex; align-items:center; justify-content:space-between; padding:19px 25px; color:white; background:linear-gradient(110deg,#6f3f24,#8a5a38); }
.menu-system-header h4 { margin:0; font-size:22px; font-weight:700; }
.toggle-system-menu { border:0; border-radius:8px; width:34px; height:32px; padding:0; color:#6f3f24; background:#fff7ee; cursor:pointer; font-size:18px; font-weight:700; }
.toggle-system-menu:hover { background:#f4ddca; }
.system-menu-list { padding:15px 25px 18px; }
.system-menu-list.hidden { display:none; }
.system-menu-list a { display:flex; align-items:center; justify-content:space-between; padding:13px 0; color:#3e2418; text-decoration:none; font-size:16px; font-weight:600; border-bottom:1px solid #f1e4d8; transition:.2s; }
.system-menu-list a:last-child { border-bottom:0; }
.system-menu-list a:hover { padding-left:6px; color:#a15b31; }
.menu-left { display:flex; align-items:center; gap:12px; }
.menu-icon { display:inline-flex; align-items:center; justify-content:center; width:39px; height:39px; border-radius:11px; background:#f6e9da; font-size:19px; }
.calculation-link { color:#9a7257 !important; }
.calculation-link .menu-icon { background:#f3e8dd; }
.calculation-tag { padding:3px 8px; border-radius:12px; background:#f2e1d1; color:#8c5b3b; font-size:10px; font-weight:700; }
@media (max-width:991px) { .welcome-card { margin-bottom:25px; } .welcome-content { max-width:60%; } }
@media (max-width:576px) { .navbar-custom { padding:15px; } .welcome-card { min-height:350px; padding:40px 25px; } .welcome-content { max-width:100%; } .welcome-content h1 { font-size:27px; } .welcome-content p { font-size:17px; } .coffee-illustration { right:15px; bottom:10px; left:auto; opacity:.35; font-size:110px; } }
</style>

<div class="wrapper">
    <?php include "template/sidebar.php"; ?>

    <div class="content">
        <div class="navbar-custom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="mb-0">☕ Dashboard Beanspot</h3>
                    <small class="text-secondary">Sistem Persediaan Bahan Baku Kopi Beanspot</small>
                </div>
                <div class="col-md-6 text-end">
                    <h5 class="mb-0"><?= $_SESSION['nama']; ?></h5>
                    <small class="text-secondary"><?= strtoupper($_SESSION['level']); ?></small>
                </div>
            </div>
        </div>

        <div class="container-dashboard">
            <div class="row">
                <div class="col-md-3 mb-4"><div class="stat-card"><div class="stat-icon">🌿</div><h6>Total Bahan Baku</h6><h2><?= $bahan; ?></h2><span class="stat-bean">☕</span></div></div>
                <div class="col-md-3 mb-4"><div class="stat-card"><div class="stat-icon">🛒</div><h6>Total Pemakaian</h6><h2><?= $pemakaian; ?></h2><span class="stat-bean">☕</span></div></div>
                <div class="col-md-3 mb-4"><div class="stat-card"><div class="stat-icon">👥</div><h6>Total User</h6><h2><?= $user; ?></h2><span class="stat-bean">☕</span></div></div>
                <div class="col-md-3 mb-4"><div class="stat-card"><div class="stat-icon">📦</div><h6>Stok Menipis</h6><h2><?= $stok_min; ?></h2><span class="stat-bean">☕</span></div></div>
            </div>

            <div class="row">
                <div class="<?= $is_cos ? 'col-lg-8' : 'col-lg-12'; ?> mb-4">
                    <div class="welcome-card">
                        <div class="coffee-illustration">☕</div>
                        <div class="welcome-content">
                            <h1>Selamat Datang<br>di Beanspot Inventory System</h1>
                            <p>Kelola stok bahan baku dengan lebih mudah, cepat, dan akurat.</p>
                            <div class="date-time"><span id="tanggal"></span> &nbsp;•&nbsp; <strong id="jam"></strong></div>
                        </div>
                    </div>
                </div>

                <?php if ($is_cos) { ?>
                <div class="col-lg-4 mb-4">
                    <div class="menu-system">
                        <div class="menu-system-header">
                            <h4>☕ Menu Sistem</h4>
                            <button type="button" id="toggleSystemMenu" class="toggle-system-menu" aria-label="Buka atau tutup Menu Sistem">▴</button>
                        </div>
                        <div id="systemMenuList" class="system-menu-list">
                            <a href="/beanspot/dashboard.php"><span class="menu-left"><span class="menu-icon">🏠</span>Dashboard</span><span>›</span></a>
                            <a href="/beanspot/admin/user/data_user.php"><span class="menu-left"><span class="menu-icon">👤</span>Data User</span><span>›</span></a>
                            <a href="/beanspot/admin/bahan_baku/data_bahan_baku.php"><span class="menu-left"><span class="menu-icon">📦</span>Data Bahan Baku</span><span>›</span></a>
                            <a href="/beanspot/admin/transaksi_pemakaian/data_pemakaian.php"><span class="menu-left"><span class="menu-icon">📋</span>Transaksi Pemakaian</span><span>›</span></a>
                            <a class="calculation-link" href="/beanspot/admin/wma/data_wma.php"><span class="menu-left"><span class="menu-icon">📈</span>Perhitungan WMA</span><span class="calculation-tag">ANALISIS</span></a>
                            <a class="calculation-link" href="/beanspot/admin/topsis/data_topsis.php"><span class="menu-left"><span class="menu-icon">🏆</span>Perhitungan TOPSIS</span><span class="calculation-tag">ANALISIS</span></a>
                            <a class="calculation-link" href="/beanspot/admin/reorder_point/hasil_rop.php"><span class="menu-left"><span class="menu-icon">📊</span>Reorder Point</span><span class="calculation-tag">ANALISIS</span></a>
                            <a href="/beanspot/admin/laporan/index.php"><span class="menu-left"><span class="menu-icon">🖨️</span>Laporan</span><span>›</span></a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script>
function waktu() {
    const sekarang = new Date();
    document.getElementById("tanggal").innerHTML = sekarang.toLocaleDateString("id-ID", { weekday:"long", day:"numeric", month:"long", year:"numeric" });
    document.getElementById("jam").innerHTML = sekarang.toLocaleTimeString("id-ID");
}
setInterval(waktu, 1000);
waktu();

const toggleSystemMenu = document.getElementById("toggleSystemMenu");
const systemMenuList = document.getElementById("systemMenuList");

if (toggleSystemMenu && systemMenuList) {
    toggleSystemMenu.onclick = function () {
        systemMenuList.classList.toggle("hidden");
        toggleSystemMenu.innerHTML = systemMenuList.classList.contains("hidden") ? "▾" : "▴";
    };
}
</script>

<?php include "template/footer.php"; ?>
