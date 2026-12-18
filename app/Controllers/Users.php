<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends CrudController
{
    protected string $route        = 'users';
    protected string $judul        = 'Pengaturan Pengguna';
    protected string $judulTunggal = 'Pengguna';
    protected array $searchable    = ['username', 'email'];

    public function __construct()
    {
        $this->model   = new UserModel();
        $this->fields  = [
            'username' => ['label' => 'Username', 'type' => 'text', 'rules' => 'required|alpha_dash|min_length[4]|max_length[50]|is_unique[users.username,id,{id}]'],
            'email'    => ['label' => 'Email', 'type' => 'email', 'rules' => 'required|valid_email|max_length[100]|is_unique[users.email,id,{id}]'],
            'password' => ['label' => 'Password', 'type' => 'password', 'rules' => 'required|min_length[8]|max_length[72]'],
            'role'     => ['label' => 'Role', 'type' => 'select', 'rules' => 'required|in_list[admin,kasir,owner]',
                           'options' => ['admin' => 'Admin', 'kasir' => 'Kasir', 'owner' => 'Owner']],
        ];
        $this->columns = [
            'username' => ['label' => 'Username', 'format' => 'text'],
            'email'    => ['label' => 'Email', 'format' => 'text'],
            'role'     => ['label' => 'Role', 'format' => 'badge'],
        ];
    }

    protected function sebelumSimpan(array $data, ?int $id): array
    {
        if ($data['password'] === '') {
            unset($data['password']); // kosong saat edit = kata sandi tidak diubah
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }

    protected function bolehTampilHapus(array $row): bool
    {
        return (int) $row['id'] !== (int) session()->get('user_id');
    }

    protected function alasanTidakBisaHapus(int $id): ?string
    {
        if ($id === (int) session()->get('user_id')) {
            return 'Akun yang sedang Anda pakai tidak dapat dihapus.';
        }

        return null;
    }
}
