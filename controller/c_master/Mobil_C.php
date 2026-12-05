<?php
class Mobil_C extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? '')[0];
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function create_mobil()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? '')[0];
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_mobilview');
        $this->load->view('layout/footer');
    }

    // Fungsi bantuan untuk upload gambar agar tidak berulang
    private function uploadGambar($inputName, $prefix, $platBersih, $fileLama = '')
    {
        if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] !== UPLOAD_ERR_NO_FILE) {
            $tmpName    = $_FILES[$inputName]['tmp_name'];
            $ekstensi   = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
            $namaBaru   = $prefix . $platBersih . '.' . $ekstensi;
            $targetDir  = dirname(__DIR__, 2) . '/img/' . $namaBaru;

            if (!in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
                return false;
            }

            // Hapus file lama jika namanya berbeda (misal beda ekstensi)
            if (!empty($fileLama) && $fileLama !== $namaBaru && file_exists(dirname(__DIR__, 2) . '/img/' . $fileLama)) {
                unlink(dirname(__DIR__, 2) . '/img/' . $fileLama);
            }

            move_uploaded_file($tmpName, $targetDir);
            return $namaBaru;
        }
        return $fileLama;
    }

    public function simpan()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $no_plat = $this->load->post('no_plat');

        if ($mobil->cekplat($no_plat)) {
            echo "<script>
                    alert('Nomor plat sudah terdaftar!');
                    window.history.back();
                  </script>";
            exit;
        }

        $platBersih  = str_replace(' ', '', $no_plat);
        $ft_depan    = $this->uploadGambar('ft_depan', 'Depan', $platBersih);
        $ft_blkg     = $this->uploadGambar('ft_blkg', 'Belakang', $platBersih);
        $ft_interior = $this->uploadGambar('ft_interior', 'Interior', $platBersih);

        if ($ft_depan === false || $ft_blkg === false || $ft_interior === false) {
            echo "<script>
                    alert('Format gambar harus JPG, JPEG, atau PNG!');
                    window.history.back();
                  </script>";
            exit;
        }

        $data = [
            'no_plat'     => $no_plat,
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->simpan($data);

        if ($simpan) {
            echo "<script>
                    alert('Data mobil berhasil disimpan!');
                    window.location.href = '" . base_url('Mobil_C/index') . "';
                  </script>";
        } else {
            echo "<script>
                    alert('Data mobil gagal disimpan!');
                    window.history.back();
                  </script>";
        }
    }

    public function edit($no_plat)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? '')[0];
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $mobil->detailmobil(urldecode($no_plat));
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdateMobil()
    {
        $mobil      = $this->load->model('m_master/Mobil_M');
        $no_plat    = $this->load->post('no_plat');
        $platBersih = str_replace(' ', '', $no_plat);

        $ft_depan    = $this->uploadGambar('ft_depan', 'Depan', $platBersih, $this->load->post('ft_depan_asli'));
        $ft_blkg     = $this->uploadGambar('ft_blkg', 'Belakang', $platBersih, $this->load->post('ft_blkg_asli'));
        $ft_interior = $this->uploadGambar('ft_interior', 'Interior', $platBersih, $this->load->post('ft_interior_asli'));

        if ($ft_depan === false || $ft_blkg === false || $ft_interior === false) {
            echo "<script>
                    alert('Format gambar harus JPG, JPEG, atau PNG!');
                    window.history.back();
                  </script>";
            exit;
        }

        $data = [
            'no_plat'     => $no_plat,
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->UbahDtMobil($data);
        if ($simpan) {
            echo "<script>
                    alert('Data mobil berhasil diubah!');
                    window.location.href = '" . base_url('Mobil_C/index') . "';
                  </script>";
        } else {
            echo "<script>
                    alert('Data mobil gagal diubah!');
                    window.history.back();
                  </script>";
        }
    }

    public function hapus($no_plat)
    {
        $no_plat = urldecode($no_plat);
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['Gambar_Mobil'] = $mobil->detailmobil($no_plat);
        $ft_depan    = $dt['Gambar_Mobil']['ft_depan'];
        $ft_blkg     = $dt['Gambar_Mobil']['ft_blkg'];
        $ft_interior = $dt['Gambar_Mobil']['ft_interior'];
        $hapus = $mobil->HapusDtMobil($no_plat);
        if ($hapus) {
            $folder = dirname(__DIR__, 2) . '/img/';
            $gambar = [$ft_depan, $ft_blkg, $ft_interior];
            foreach ($gambar as $file) {
                if (!empty($file) && file_exists($folder . $file)) {
                    unlink($folder . $file);
                }
            }
            echo "<script>
                    alert('Data mobil berhasil dihapus!');
                    window.location.href = '" . base_url('Mobil_C/index') . "';
                  </script>";
        } else {
            echo "<script>alert('Data mobil gagal dihapus!');window.history.back();</script>";
        }
    }
}