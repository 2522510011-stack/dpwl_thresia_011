<?php
class Penyewa_M011 extends Model
{
    private $table = 'penyewa';

    public function datapenyewa()
    {
        $sql = $this->db->prepare("SELECT user_plg011, Sandi011, Nik011, nm_lngkp011, no_hp011, almt_lngkp011, ft_ktp, ft_sim_a FROM {$this->table}");
        if (!$sql) {
            die("Query Error (datapenyewa): " . $this->db->error);
        }
        $sql->execute();
        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user_plg)
    {
        $sql = $this->db->prepare("SELECT user_plg011 FROM {$this->table} WHERE user_plg011 = ?");
        if (!$sql) {
            die("Query Error (cekuser): " . $this->db->error);
        }
        $sql->bind_param("s", $user_plg);
        $sql->execute();
        return $sql->get_result()->num_rows > 0;
    }

    public function getpenyewaById($user_plg)
    {
        $sql = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_plg011 = ?");
        if (!$sql) {
            die("Query Error (getpenyewaById): " . $this->db->error);
        }
        $sql->bind_param("s", $user_plg);
        $sql->execute();
        return $sql->get_result()->fetch_assoc();
    }

    public function simpan($data)
    {
        $sql = $this->db->prepare("INSERT INTO {$this->table} (user_plg011, Sandi011, Nik011, nm_lngkp011, no_hp011, almt_lngkp011, ft_ktp, ft_sim_a) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$sql) {
            die("Query Error (simpan): " . $this->db->error);
        }
        $sql->bind_param(
            "ssssssss",
            $data['user_plg011'],
            $data['Sandi011'],
            $data['Nik011'],
            $data['nm_lngkp011'],
            $data['no_hp011'],
            $data['almt_lngkp011'],
            $data['ft_ktp'],
            $data['ft_sim_a']
        );
        return $sql->execute();
    }

    public function update($data)
    {
        $sql = $this->db->prepare("UPDATE {$this->table} SET Sandi011 = ?, Nik011 = ?, nm_lngkp011 = ?, no_hp011 = ?, almt_lngkp011 = ?, ft_ktp = ?, ft_sim_a = ? WHERE user_plg011 = ?");
        if (!$sql) {
            die("Query Error (update): " . $this->db->error);
        }
        $sql->bind_param(
            "ssssssss",
            $data['Sandi011'],
            $data['Nik011'],
            $data['nm_lngkp011'],
            $data['no_hp011'],
            $data['almt_lngkp011'],
            $data['ft_ktp'],
            $data['ft_sim_a'],
            $data['user_plg011']
        );
        return $sql->execute();
    }

    public function hapus($user_plg)
    {
        $sql = $this->db->prepare("DELETE FROM {$this->table} WHERE user_plg011 = ?");
        if (!$sql) {
            die("Query Error (hapus): " . $this->db->error);
        }
        $sql->bind_param("s", $user_plg);
        return $sql->execute();
    }
}