<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;

class ResetPasswords extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'App';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'db:reset-passwords';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Resets all user passwords to a known default (password123)';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'db:reset-passwords';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $userModel = new UserModel();
        $users = $userModel->findAll();

        $defaultPassword = 'password123';
        $hashed = password_hash($defaultPassword, PASSWORD_BCRYPT);

        CLI::write('Resetting passwords for all users to "' . $defaultPassword . '"...', 'cyan');

        foreach ($users as $user) {
            // Update without validation because password validation has min_length and other rules
            // but we can bypass it by updating directly through db builder or disabling validation
            $userModel->db->table('users')->where('id', $user['id'])->update(['password' => $hashed]);
            CLI::write('Password reset for user: ' . $user['email'] . ' (Role: ' . $user['role'] . ')', 'green');
        }

        CLI::write('All passwords successfully reset!', 'yellow');
    }
}

