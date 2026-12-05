<?php
class Penyewa_C011 extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Thresia')[0];
        $cekdata = $this->load->model('m_master/Penyewa_M011');
        $dt['dtpenyewa'] = $cekdata->datapenyewa();

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/penyewaview011', $dt);
        $this->load->view('layout/footer');
    }

    public function create_penyewa()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Thresia')[0];
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_penyewaview011');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M011');
        $user_plg = $this->load->post('user_plg011');

        if ($penyewa->cekuser($user_plg)) {
            echo "<script>
                    alert('Username sudah terdaftar!');
                    window.history.back();
                  </script>";
            exit;
        }

        // Upload Foto KTP
        $ft_ktp = 'KTP_' . $user_plg;
        $tmp_ktp = $_FILES['ft_ktp']['tmp_name'];
        $ext_ktp = strtolower(pathinfo($_FILES['ft_ktp']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext_ktp, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('Gagal simpan Foto KTP, format harus jpg, jpeg, atau png!'); window.history.back();</script>";
            exit;
        }
        $ft_ktp_nama = $ft_ktp . '.' . $ext_ktp;
        move_uploaded_file($tmp_ktp, dirname(__DIR__, 2) . '/img/' . $ft_ktp_nama);

        // Upload Foto SIM A
        $ft_sim = 'SIMA_' . $user_plg;
        $tmp_sim = $_FILES['ft_sim_a']['tmp_name'];
        $ext_sim = strtolower(pathinfo($_FILES['ft_sim_a']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext_sim, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('Gagal simpan Foto SIM A, format harus jpg, jpeg, atau png!'); window.history.back();</script>";
            exit;
        }
        $ft_sim_nama = $ft_sim . '.' . $ext_sim;
        move_uploaded_file($tmp_sim, dirname(__DIR__, 2) . '/img/' . $ft_sim_nama);

        $data = [
            'user_plg011'   => $user_plg,
            'Sandi011'      => password_hash($this->load->post('Sandi011'), PASSWORD_DEFAULT),
            'Nik011'        => $this->load->post('Nik011'),
            'nm_lngkp011'   => $this->load->post('nm_lngkp011'),
            'no_hp011'      => $this->load->post('no_hp011'),
            'almt_lngkp011' => $this->load->post('almt_lngkp011'),
            'ft_ktp'        => $ft_ktp_nama,
            'ft_sim_a'      => $ft_sim_nama
        ];

        if ($penyewa->simpan($data)) {
            echo "<script>
                    alert('Data penyewa berhasil disimpan!');
                    window.location.href = '" . base_url('Penyewa_C011/index') . "';
                  </script>";
        } else {
            echo "<script>
                    alert('Data penyewa gagal disimpan!');
                    window.history.back();
                  </script>";
        }
    }

    public function edit_penyewa($user_plg = null)
    {
        if (empty($user_plg)) {
            echo "<script>
                    alert('Data penyewa tidak ditemukan!');
                    window.location.href = '" . base_url('Penyewa_C011/index') . "';
                  </script>";
            exit;
        }

        $user_plg = urldecode($user_plg);
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Thresia')[0];
        $penyewa = $this->load->model('m_master/Penyewa_M011');
        $dt['penyewa'] = $penyewa->getpenyewaById($user_plg);

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_penyewaview011', $dt);
        $this->load->view('layout/footer');
    }

    public function update()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M011');
        $user_plg = $this->load->post('user_plg011');
        $dataLama = $penyewa->getpenyewaById($user_plg);

        // Jika sandi diisi baru, hash ulang; jika kosong, pakai sandi lama
        $sandiBaru = $this->load->post('Sandi011');
        $sandiFix = !empty($sandiBaru) ? password_hash($sandiBaru, PASSWORD_DEFAULT) : $dataLama['Sandi011'];

        // Cek upload foto KTP baru (opsional saat edit)
        $ft_ktp_nama = $dataLama['ft_ktp'];
        if (!empty($_FILES['ft_ktp']['name'])) {
            $ext_ktp = strtolower(pathinfo($_FILES['ft_ktp']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext_ktp, ['jpg', 'jpeg', 'png'])) {
                echo "<script>alert('Format Foto KTP harus jpg, jpeg, atau png!'); window.history.back();</script>";
                exit;
            }
            $ft_ktp_nama = 'KTP_' . $user_plg . '.' . $ext_ktp;
            move_uploaded_file($_FILES['ft_ktp']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_ktp_nama);
        }

        // Cek upload foto SIM A baru (opsional saat edit)
        $ft_sim_nama = $dataLama['ft_sim_a'];
        if (!empty($_FILES['ft_sim_a']['name'])) {
            $ext_sim = strtolower(pathinfo($_FILES['ft_sim_a']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext_sim, ['jpg', 'jpeg', 'png'])) {
                echo "<script>alert('Format Foto SIM A harus jpg, jpeg, atau png!'); window.history.back();</script>";
                exit;
            }
            $ft_sim_nama = 'SIMA_' . $user_plg . '.' . $ext_sim;
            move_uploaded_file($_FILES['ft_sim_a']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_sim_nama);
        }

        $data = [
            'user_plg011'   => $user_plg,
            'Sandi011'      => $sandiFix,
            'Nik011'        => $this->load->post('Nik011'),
            'nm_lngkp011'   => $this->load->post('nm_lngkp011'),
            'no_hp011'      => $this->load->post('no_hp011'),
            'almt_lngkp011' => $this->load->post('almt_lngkp011'),
            'ft_ktp'        => $ft_ktp_nama,
            'ft_sim_a'      => $ft_sim_nama
        ];

        if ($penyewa->update($data)) {
            echo "<script>
                    alert('Data penyewa berhasil diubah!');
                    window.location.href = '" . base_url('Penyewa_C011/index') . "';
                  </script>";
        } else {
            echo "<script>
                    alert('Data penyewa gagal diubah!');
                    window.history.back();
                  </script>";
        }
    }

    public function hapus($user_plg = null)
    {
        if (empty($user_plg)) {
            echo "<script>
                    alert('Data penyewa tidak ditemukan!');
                    window.location.href = '" . base_url('Penyewa_C011/index') . "';
                  </script>";
            exit;
        }

        $user_plg = urldecode($user_plg);
        $penyewa = $this->load->model('m_master/Penyewa_M011');
        $dataLama = $penyewa->getpenyewaById($user_plg);

        if ($penyewa->hapus($user_plg)) {
            if (!empty($dataLama['ft_ktp']) && file_exists(dirname(__DIR__, 2) . '/img/' . $dataLama['ft_ktp'])) {
                unlink(dirname(__DIR__, 2) . '/img/' . $dataLama['ft_ktp']);
            }
            if (!empty($dataLama['ft_sim_a']) && file_exists(dirname(__DIR__, 2) . '/img/' . $dataLama['ft_sim_a'])) {
                unlink(dirname(__DIR__, 2) . '/img/' . $dataLama['ft_sim_a']);
            }
            echo "<script>
                    alert('Data penyewa berhasil dihapus!');
                    window.location.href = '" . base_url('Penyewa_C011/index') . "';
                  </script>";
        } else {
            echo "<script>
                    alert('Data penyewa gagal dihapus!');
                    window.history.back();
                  </script>";
        }
    }
}