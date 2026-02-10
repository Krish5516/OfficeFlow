<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->database();
    }

    public function index() {
        // Test database connection
        echo "<h2>Database Connection Test</h2>";
        if ($this->db->conn_id) {
            echo "Database connection successful!<br>";
        } else {
            echo "Database connection failed!<br>";
        }

        // Test user table
        echo "<h2>Users Table Test</h2>";
        $query = $this->db->get('users');
        echo "Number of users: " . $query->num_rows() . "<br>";
        
        if ($query->num_rows() > 0) {
            echo "<h3>User Data:</h3>";
            foreach ($query->result() as $row) {
                echo "ID: " . $row->id . "<br>";
                echo "Username: " . $row->username . "<br>";
                echo "Password: " . $row->password . "<br>";
                echo "Role: " . $row->role . "<br>";
                echo "-------------------<br>";
            }
        }

        // Test login attempt
        echo "<h2>Login Test</h2>";
        $username = 'admin';
        $password = 'admin123';
        
        echo "Attempting login with:<br>";
        echo "Username: " . $username . "<br>";
        echo "Password: " . $password . "<br>";
        
        $user = $this->user_model->get_user_by_username($username);
        
        if ($user) {
            echo "User found in database<br>";
            echo "Stored password: " . $user->password . "<br>";
            echo "Password comparison: " . ($user->password === $password ? 'true' : 'false') . "<br>";
        } else {
            echo "User not found in database<br>";
        }

        // Create test user if not exists
        echo "<h2>Creating Test User</h2>";
        $test_user = array(
            'username' => 'admin',
            'password' => 'admin123',
            'email' => 'admin@example.com',
            'full_name' => 'System Administrator',
            'role' => 'admin'
        );

        // Check if user exists
        $existing_user = $this->db->get_where('users', array('username' => 'admin'))->row();
        
        if (!$existing_user) {
            $this->db->insert('users', $test_user);
            echo "Test user created successfully<br>";
        } else {
            // Update existing user
            $this->db->where('username', 'admin');
            $this->db->update('users', $test_user);
            echo "Test user updated successfully<br>";
        }

        // Verify user after creation/update
        $user = $this->user_model->get_user_by_username('admin');
        echo "<h3>Verification after update:</h3>";
        echo "Username: " . $user->username . "<br>";
        echo "Password: " . $user->password . "<br>";
        echo "Role: " . $user->role . "<br>";
    }
} 