<?php
class Login_C extends Controller
{
    public function index()
    {
        $this->session->unset_userdata('userplg');
        $isipsn['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('login', $isipsn);
    }

    public function penyewa()
    {
        $this->session->set_userdata('userplg', 'penyewa');
        $dt['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('login', $dt);
    }

    public function CekLogin()
    {
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['pass'] ?? '');

        // Jika login dari halaman penyewa (EShopper)
        if ($this->session->userdata('userplg') == 'penyewa') {
            $cekplg = $this->load->model('LoginPlg_M');
            $datapelanggan = $cekplg->ambildata($email);

            if ($datapelanggan && password_verify($password, $datapelanggan['password'])) {
                $this->session->set_userdata('EmailPlg', $datapelanggan['email']);
                $this->session->set_userdata('NmPlg', $datapelanggan['nm_penyewa']);
                $this->session->unset_userdata('userplg');
                $this->session->set_flashdata('pesan', 'Login berhasil sebagai ' . $datapelanggan['nm_penyewa']);
                echo "<script>window.location.href='" . base_url('Shopping/index') . "';</script>";
                exit;
            } else {
                $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek email atau password penyewa Anda...');
                echo "<script>window.location.href='" . base_url('Login_C/penyewa') . "';</script>";
                exit;
            }
        } else {
            // Login sebagai Admin
            $cekdata = $this->load->model('Login_M');
            $datauser = $cekdata->ambildata($email);

            if ($datauser && password_verify($password, $datauser['password'])) {
                $this->session->set_userdata('emailuser', $email);
                $this->session->set_flashdata('pesan', 'Login berhasil sebagai ' . $this->session->userdata('emailuser'));
                echo "<script>window.location.href='" . base_url('Admin_C/index') . "';</script>";
                exit;
            } else {
                $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek email, password, atau status akun Anda...');
                echo "<script>window.location.href='" . base_url('Login_C/index') . "';</script>";
                exit;
            }
        }
    }

    public function keluar()
    {
        $isAdmin = !empty($this->session->userdata('emailuser'));

        $this->session->unset_userdata('emailuser');
        $this->session->unset_userdata('userplg');
        $this->session->unset_userdata('EmailPlg');
        $this->session->unset_userdata('NmPlg');
        $this->session->set_flashdata('pesan', 'Berhasil Logout');

        if ($isAdmin) {
            echo "<script>window.location.href='" . base_url('Login_C/index') . "';</script>";
        } else {
            echo "<script>window.location.href='" . base_url('Shopping/index') . "';</script>";
        }
        exit;
    }
}