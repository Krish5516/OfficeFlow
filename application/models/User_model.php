<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all users
     * 
     * @return array
     */
    public function get_all_users() {
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get user by ID
     * 
     * @param int $user_id
     * @return object
     */
    public function get_user_by_id($user_id) {
        $this->db->where('id', $user_id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Get user by username
     * 
     * @param string $username
     * @return object
     */
    public function get_user_by_username($username) {
        $this->db->where('username', $username);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Create a new user
     * 
     * @param array $user_data
     * @return int|boolean
     */
    public function create_user($user_data) {
        // Hash the password
        if (isset($user_data['password'])) {
            $user_data['password'] = password_hash($user_data['password'], PASSWORD_DEFAULT);
        }
        
        $this->db->insert($this->table, $user_data);
        return ($this->db->affected_rows() > 0) ? $this->db->insert_id() : false;
    }

    /**
     * Update user data
     * 
     * @param int $user_id
     * @param array $user_data
     * @return boolean
     */
    public function update_user($user_id, $user_data) {
        $this->db->where('id', $user_id);
        $this->db->update('users', $user_data);
        
        // If there's an employee record associated with this user, update it too
        if (isset($user_data['full_name']) || isset($user_data['email'])) {
            $this->db->where('user_id', $user_id);
            $emp_data = array();
            
            if (isset($user_data['full_name'])) {
                $emp_data['full_name'] = $user_data['full_name'];
            }
            
            if (isset($user_data['email'])) {
                $emp_data['email'] = $user_data['email'];
            }
            
            if (!empty($emp_data)) {
                $this->db->update('employees', $emp_data);
            }
        }
        
        return true;
    }

    /**
     * Delete a user
     * 
     * @param int $user_id
     * @return boolean
     */
    public function delete_user($user_id) {
        $this->db->where('id', $user_id);
        $this->db->delete($this->table);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Verify user password
     * 
     * @param string $username
     * @param string $password
     * @return object|boolean
     */
    public function verify_user($username, $password) {
        $user = $this->get_user_by_username($username);
        
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        
        return false;
    }

    /**
     * Get all employees (users with role 'employee')
     * 
     * @return array
     */
    public function get_all_employees() {
        $this->db->select('users.*, employees.full_name, employees.position, employees.department, employees.status');
        $this->db->from($this->table);
        $this->db->join('employees', 'employees.user_id = users.id', 'inner');
        $this->db->where('users.role', 'employee');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get active sessions for all users
     * 
     * @return array
     */
    public function get_active_sessions() {
        $this->db->select('work_sessions.*, users.username, employees.full_name as employee_name');
        $this->db->from('work_sessions');
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id');
        $this->db->where('work_sessions.status', 'active');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get sessions for a specific user
     * 
     * @param int $user_id
     * @return array
     */
    public function get_user_sessions($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('start_time', 'DESC');
        $query = $this->db->get('work_sessions');
        return $query->result();
    }

    /**
     * Add a task to a session
     * 
     * @param int $session_id
     * @param int $task_id
     * @param string $notes
     * @return boolean
     */
    public function add_session_task($session_id, $task_id, $notes = '') {
        $data = [
            'session_id' => $session_id,
            'task_id' => $task_id,
            'assigned_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->insert('session_tasks', $data);
        
        if ($this->db->affected_rows() > 0) {
            // Update task notes if provided
            if (!empty($notes)) {
                $this->db->where('id', $task_id);
                $this->db->update('tasks', ['notes' => $notes]);
            }
            return true;
        }
        
        return false;
    }

    /**
     * Update task status
     * 
     * @param int $session_task_id
     * @param string $status
     * @return boolean
     */
    public function update_task_status($session_task_id, $status) {
        $this->db->where('id', $session_task_id);
        $this->db->update('session_tasks', ['status' => $status]);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Get all sessions with date filtering
     * 
     * @param string $start_date
     * @param string $end_date
     * @param int $employee_id
     * @return array
     */
    public function get_all_sessions($start_date = null, $end_date = null, $employee_id = null) {
        $this->db->select('work_sessions.*, users.username, employees.full_name');
        $this->db->from('work_sessions');
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        
        if ($start_date) {
            $this->db->where('work_sessions.start_time >=', $start_date);
        }
        
        if ($end_date) {
            $this->db->where('work_sessions.start_time <=', $end_date);
        }
        
        if ($employee_id) {
            $this->db->where('work_sessions.user_id', $employee_id);
        }
        
        $this->db->order_by('work_sessions.start_time', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * End work session for a user
     * 
     * @param int $user_id
     * @return boolean
     */
    public function end_work_session($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'active');
        $this->db->update('work_sessions', [
            'end_time' => date('Y-m-d H:i:s'),
            'status' => 'completed'
        ]);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Get active session for a user
     * 
     * @param int $user_id
     * @return object
     */
    public function get_active_session($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'active');
        $query = $this->db->get('work_sessions');
        return $query->row();
    }

    /**
     * Create a new work session for a user
     * 
     * @param int $user_id
     * @return int|boolean
     */
    public function create_work_session($user_id) {
        $session_data = [
            'user_id' => $user_id,
            'start_time' => date('Y-m-d H:i:s'),
            'status' => 'active'
        ];
        
        $this->db->insert('work_sessions', $session_data);
        return ($this->db->affected_rows() > 0) ? $this->db->insert_id() : false;
    }

    /**
     * Get tasks assigned to a session
     * 
     * @param int $session_id
     * @return array
     */
    public function get_session_tasks($session_id) {
        $this->db->select('tasks.*, session_tasks.id as assignment_id, session_tasks.assigned_at');
        $this->db->from('tasks');
        $this->db->join('session_tasks', 'session_tasks.task_id = tasks.id');
        $this->db->where('session_tasks.session_id', $session_id);
        $this->db->order_by('session_tasks.assigned_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get a work session by ID
     * 
     * @param int $session_id
     * @return object
     */
    public function get_session($session_id) {
        $this->db->select('work_sessions.*, users.username, employees.full_name as employee_name');
        $this->db->from('work_sessions');
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $this->db->where('work_sessions.id', $session_id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get profile image for a user
     * 
     * @param int $user_id
     * @return string|null
     */
    public function get_profile_image($user_id) {
        $this->db->select('profile_image');
        $this->db->where('id', $user_id);
        $query = $this->db->get('users');
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->profile_image;
        }
        
        return null;
    }

    /**
     * Count all employees (users with role 'employee')
     * 
     * @return int
     */
    public function count_all_employees() {
        $this->db->where('role', 'employee');
        return $this->db->count_all_results($this->table);
    }

    public function count_tasks() {
        return $this->db->count_all_results('tasks'); 
    }
    
    
    /**
     * Get all employees (users with role 'employee') with pagination
     * 
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_all_employees_paginated($limit = 10, $offset = 0) {
        $this->db->select('users.*, employees.full_name, employees.position, employees.department, employees.status');
        $this->db->from($this->table);
        $this->db->join('employees', 'employees.user_id = users.id', 'inner');
        $this->db->where('users.role', 'employee');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Count all sessions with date and employee filtering
     * 
     * @param string $start_date
     * @param string $end_date
     * @param int $employee_id
     * @return int
     */
    public function count_all_sessions_with_filters($start_date = null, $end_date = null, $employee_id = null) {
        $this->db->select('work_sessions.id');
        $this->db->from('work_sessions');
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        
        if ($start_date) {
            $this->db->where('work_sessions.start_time >=', $start_date);
        }
        
        if ($end_date) {
            $this->db->where('work_sessions.start_time <=', $end_date);
        }
        
        if ($employee_id) {
            $this->db->where('work_sessions.user_id', $employee_id);
        }
        
        $query = $this->db->get();
        return $query->num_rows();
    }
    
    /**
     * Get all sessions with date filtering and pagination
     * 
     * @param string $start_date
     * @param string $end_date
     * @param int $employee_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_all_sessions_paginated($start_date = null, $end_date = null, $employee_id = null, $limit = 10, $offset = 0) {
        $this->db->select('work_sessions.*, users.username, employees.full_name');
        $this->db->from('work_sessions');
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        
        if ($start_date) {
            $this->db->where('work_sessions.start_time >=', $start_date);
        }
        
        if ($end_date) {
            $this->db->where('work_sessions.start_time <=', $end_date);
        }
        
        if ($employee_id) {
            $this->db->where('work_sessions.user_id', $employee_id);
        }
        
        $this->db->order_by('work_sessions.start_time', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Count all sessions for a specific user
     * 
     * @param int $user_id
     * @return int
     */
    public function count_user_sessions($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->count_all_results('work_sessions');
    }
    
    /**
     * Get user sessions with pagination
     * 
     * @param int $user_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_user_sessions_paginated($user_id, $limit = 5, $offset = 0) {
        $this->db->order_by('start_time', 'DESC');
        $this->db->where('user_id', $user_id);
        $this->db->limit($limit, $offset);
        $query = $this->db->get('work_sessions');
        return $query->result();
    }
} 