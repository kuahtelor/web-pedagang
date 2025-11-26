<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manajemen Pedagang Pisang</title>
  <link rel="stylesheet" href="aset_css/style.css">
</head>
<body>
  <header>
    <!-- header-inner agar header align mengikuti main/sidebar -->
    <div class="header-inner">
      <div class="navbar">
        <div class="logo">
          🍌 <span>Manajemen Pisang</span>
        </div>

        <div class="header-controls">
          <!-- tombol toggle posisi footer -->
          <button id="footer-position-btn" class="footer-toggle" title="Pindah ke pojok kanan">↘</button>
          
          <!-- tombol toggle sidebar (mobile/desktop kecil) -->
          <button class="toggle-sidebar" aria-label="Toggle sidebar" aria-expanded="false">
            ☰
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- sidebar terpisah agar bisa diatur secara fixed -->
  <aside class="sidebar" id="app-sidebar">
    <nav>
      <a href="index.php?page=home" class="<?php echo (($_GET['page'] ?? 'home')==='home') ? 'active' : '' ?>">Home</a>
      <a href="index.php?page=pedagang" class="<?php echo (($_GET['page'] ?? '')==='pedagang' || strpos($_GET['page'] ?? '', 'pedagang_')===0) ? 'active' : '' ?>">Pedagang</a>
      <a href="index.php?page=lapak" class="<?php echo (($_GET['page'] ?? '')==='lapak' || strpos($_GET['page'] ?? '', 'lapak_')===0) ? 'active' : '' ?>">Lapak</a>
      <a href="index.php?page=produk" class="<?php echo (($_GET['page'] ?? '')==='produk' || strpos($_GET['page'] ?? '', 'produk_')===0) ? 'active' : '' ?>">Produk</a>
      <a href="index.php?page=transaksi" class="<?php echo (($_GET['page'] ?? '')==='transaksi' || strpos($_GET['page'] ?? '', 'transaksi_')===0) ? 'active' : '' ?>">Transaksi</a>
    </nav>
  </aside>

  <!-- sidebar-overlay sudah ada -->
  <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>

  <main class="main-content">
  
  <script>
    (function(){
      // ===== SIDEBAR TOGGLE =====
      const btn = document.querySelector('.toggle-sidebar');
      const sidebar = document.getElementById('app-sidebar');
      const overlay = document.getElementById('sidebar-overlay');
      const body = document.body;
      const MOBILE_BREAK = 992;

      function openSidebar() {
        sidebar.classList.remove('hidden');
        if (window.innerWidth <= MOBILE_BREAK) overlay.classList.add('show');
        else overlay.classList.remove('show');
        body.classList.remove('sidebar-collapsed');
        btn.setAttribute('aria-expanded','true');
      }
      function closeSidebar() {
        sidebar.classList.add('hidden');
        overlay.classList.remove('show');
        body.classList.add('sidebar-collapsed');
        btn.setAttribute('aria-expanded','false');
      }

      function toggleSidebar() {
        if (sidebar.classList.contains('hidden')) openSidebar();
        else closeSidebar();
      }

      btn.addEventListener('click', toggleSidebar);
      overlay.addEventListener('click', closeSidebar);

      function handleResize(){
        if (window.innerWidth <= MOBILE_BREAK) {
          sidebar.classList.add('hidden');
          overlay.classList.remove('show');
          body.classList.add('sidebar-collapsed');
          btn.setAttribute('aria-expanded','false');
        } else {
          sidebar.classList.remove('hidden');
          overlay.classList.remove('show');
          body.classList.remove('sidebar-collapsed');
          btn.setAttribute('aria-expanded','false');
        }
      }
      window.addEventListener('resize', handleResize);
      window.addEventListener('DOMContentLoaded', handleResize);

      // ===== FOOTER POSITION TOGGLE =====
      const FOOTER_KEY = 'pm_footer_right';
      const footer = document.getElementById('site-footer');
      const footerBtn = document.getElementById('footer-position-btn');

      // restore preference menggunakan variabel in-memory
      let footerRightPosition = false;

      // toggle on click
      if (footerBtn) {
        footerBtn.addEventListener('click', function(){
          footer.classList.toggle('footer-right');
          footerRightPosition = footer.classList.contains('footer-right');
          footerBtn.title = footerRightPosition ? 'Pindah ke posisi normal' : 'Pindah ke pojok kanan';
        });
      }
    })();
  </script>
</body>
</html>