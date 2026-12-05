<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Penyewa</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('Penyewa_C011/index') ?>">Master Penyewa</a></li>
                        <li class="breadcrumb-item active">Edit Penyewa</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-edit"></i> Form Edit Data Penyewa
                    </h3>
                </div>

                <form action="<?= base_url('Penyewa_C011/update') ?>" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_plg011">Username (User Pelanggan)</label>
                                    <input type="text" class="form-control" id="user_plg011" name="user_plg011" value="<?= htmlspecialchars($penyewa['user_plg011']) ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Sandi011">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                                    <input type="password" class="form-control" id="Sandi011" name="Sandi011" placeholder="Masukkan kata sandi baru">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Nik011">NIK</label>
                                    <input type="text" class="form-control" id="Nik011" name="Nik011" value="<?= htmlspecialchars($penyewa['nik011'] ?? $penyewa['Nik011'] ?? '') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nm_lngkp011">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nm_lngkp011" name="nm_lngkp011" value="<?= htmlspecialchars($penyewa['nm_lngkp011']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="no_hp011">No. Handphone</label>
                                    <input type="text" class="form-control" id="no_hp011" name="no_hp011" value="<?= htmlspecialchars($penyewa['no_hp011']) ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="almt_lngkp011">Alamat Lengkap</label>
                            <textarea class="form-control" id="almt_lngkp011" name="almt_lngkp011" rows="3" required><?= htmlspecialchars($penyewa['almt_lngkp011']) ?></textarea>
                        </div>

                        <hr>
                        <h5><i class="fas fa-id-card"></i> Dokumen Identitas</h5>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ft_ktp">Foto KTP (Biarkan kosong jika tidak diganti)</label><br>
                                    <img src="<?= base_url('img/' . $penyewa['ft_ktp']) ?>" width="100" class="img-thumbnail mb-2">
                                    <input type="file" class="form-control" id="ft_ktp" name="ft_ktp" accept=".jpg,.jpeg,.png">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ft_sim_a">Foto SIM A (Biarkan kosong jika tidak diganti)</label><br>
                                    <img src="<?= base_url('img/' . $penyewa['ft_sim_a']) ?>" width="100" class="img-thumbnail mb-2">
                                    <input type="file" class="form-control" id="ft_sim_a" name="ft_sim_a" accept=".jpg,.jpeg,.png">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="<?= base_url('Penyewa_C011/index') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>