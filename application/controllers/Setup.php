<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setup extends CI_Controller {

    public function index()
    {
        $admin = $this->db->where('username', 'admin')->get('users')->row();

        if ($admin) {
            // Update password hash yang benar
            $newHash = password_hash('admin123', PASSWORD_BCRYPT);
            $this->db->where('id', $admin->id)->update('users', [
                'password_hash' => $newHash,
                'role'          => 'admin',
                'is_active'     => 1,
            ]);
            echo "Admin password RESET successfully!<br>";
        } else {
            // Create new admin
            $this->db->insert('users', [
                'username'      => 'admin',
                'email'         => 'admin@laufey.local',
                'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
                'display_name'  => 'Administrator',
                'role'          => 'admin',
                'is_active'     => 1,
            ]);
            echo "Admin user CREATED successfully!<br>";
        }

        echo "Username: <b>admin</b><br>";
        echo "Password: <b>admin123</b><br>";
        echo "Hash: " . $newHash ?? '(check)';
        echo "<br><br>";
        echo "<a href='" . base_url('admin_login') . "'>Try Admin Login</a>";
    }
}
