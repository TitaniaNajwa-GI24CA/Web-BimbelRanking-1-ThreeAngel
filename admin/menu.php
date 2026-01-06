            <!--begin::Sidebar Menu-->
            <script src="dist/js/adminlte.min.js"></script>
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item menu-open">
                <a href="dashboard.php" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
              <li class="nav-item">
                <a href="dashboard.php?menu=siswa" class="nav-link">
                  <i class="nav-icon bi bi-stack"></i>
                  <p>Data Siswa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="dashboard.php?menu=tutor" class="nav-link">
                  <i class="nav-icon bi bi-person-lines-fill"></i>
                  <p>Data Pengajar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="dashboard.php?menu=jadwal" class="nav-link">
                  <i class="nav-icon bi bi-calendar-week"></i>
                  <p>Data Jadwal</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="dashboard.php?menu=pendaftar" class="nav-link">
                  <i class="nav-icon bi bi-person-lines-fill"></i>
                  <p>Data Pendaftar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="dashboard.php?menu=bayaran" class="nav-link">
                  <i class="nav-icon bi bi-wallet2"></i>
                  <p>Data Pembayaran</p>
                </a>
              </li>
              <li class="nav-item">
                  <a href="dashboard.php?menu=input_nilai" class="nav-link">
                      <i class="nav-icon bi bi-journal-text"></i>
                      <p>Input Nilai</p>
                  </a>
              </li>
              <li class="nav-item has-treeview">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-clipboard-data-fill"></i>
                  <p>
                    Laporan
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="dashboard.php?menu=laporan_pembayaran" class="nav-link">
                      <i class="nav-icon bi bi-cash-stack"></i>
                      <p>Laporan Pembayaran</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="dashboard.php?menu=laporan_nilai" class="nav-link">
                      <i class="nav-icon bi bi-clipboard-check"></i>
                      <p>Laporan Hasil Evaluasi</p>
                    </a>
                  </li>
                </ul>
              </li>

