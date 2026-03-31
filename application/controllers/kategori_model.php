<?php
defined('BASEPATH') OR exit("NO direct script access allowed");

calss kategori_model extends CI_model {

private $table = 'kategori';

// Ambil semua data
public function get_all()
{
    return $this->db->get($this->table)->result();
}
//insert data
public function insert($data)
{
    return $this->db->insert($this->table, $data);
}

}
