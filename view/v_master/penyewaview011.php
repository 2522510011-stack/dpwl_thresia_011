<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA PENYEWA</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Penyewa</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <a href="<?= base_url('Penyewa_C011/create_penyewa') ?>" class="btn btn-primary mb-3">
                     <i class="fas fa-user-plus"></i>
                     Tambah Data Penyewa
                </a>
                <table class="table table-bordered table-striped">
                 <thead class="text-center">
                    <tr>
                        <th>Username</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>No. HP</th>
                        <th>Alamat Lengkap</th>
                        <th>Foto Identitas (KTP &amp; SIM A)</th>
                        <th>Aksi</th>
                    </tr>
                 </thead>
                 <tbody>
                    <?php foreach ($dtpenyewa as $p) : ?>
                    <tr>
                        <td><?= htmlspecialchars($p['user_plg011']) ?></td>
                        <td><?= htmlspecialchars($p['Nik011'] ?? $p['nik011'] ?? '') ?></td>
                        <td><?= htmlspecialchars($p['nm_lngkp011']) ?></td>
                        <td><?= htmlspecialchars($p['no_hp011']) ?></td>
                        <td><?= htmlspecialchars($p['almt_lngkp011']) ?></td>
                        <td>
                            <strong>KTP:</strong><br>
                            <img src="<?= base_url('img/' . $p['ft_ktp']) ?>" alt="KTP" width="80" class="mb-1"><br>
                            <strong>SIM A:</strong><br>
                            <img src="<?= base_url('img/' . $p['ft_sim_a']) ?>" alt="SIM A" width="80">
                        </td>
                        <td>
                            <a href="<?= base_url('Penyewa_C011/edit_penyewa/' . urlencode($p['user_plg011'])) ?>"
                               class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('Penyewa_C011/hapus/' . urlencode($p['user_plg011'])) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                 </tbody>
                </table>
              </div>
            </div>
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->