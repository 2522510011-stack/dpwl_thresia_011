<?php
class Admin_C extends Controller
{
    public function index()
    {
        if (empty($this->session->userdata('emailuser'))) {
            $this->session->set_flashdata('pesan', 'Silahkan login terlebih dahulu!');
            header("Location: " . base_url('Login_C/index'));
            exit;
        }

        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $info['info_psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('layout/starter');
        $this->load->view('layout/footer');
    }
}