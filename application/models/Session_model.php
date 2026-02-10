<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Session_model extends CI_Model {

    private $table = 'work_sessions';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all sessions
     * 
     * @return array
     */
    public function get_all_sessions() {
        $this->db->order_by('start_time', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get session by ID
     * 
     * @param int $session_id
     * @return object
     */
    public function get_session_by_id($session_id) {
        $this->db->where('id', $session_id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Get sessions by user ID
     * 
     * @param int $user_id
     * @param int $limit
     * @return array
     */
    public function get_sessions_by_user($user_id, $limit = 0) {
        // Select all fields including handling null end_time
        $this->db->select('*, 
                         start_time,
                         IFNULL(end_time, "") as end_time,
                         status,
                         CASE 
                            WHEN status = "active" THEN NULL
                            WHEN end_time IS NULL THEN NULL
                            ELSE end_time
                         END as logout_time');
        $this->db->where('user_id', $user_id);
        $this->db->order_by('start_time', 'DESC');
        if ($limit > 0) {
            $this->db->limit($limit);
        }
        $query = $this->db->get($this->table);
        
        // Log the query for debugging
        log_message('debug', 'Session query: ' . $this->db->last_query());
        
        return $query->result();
    }

    /**
     * Get active session by user ID
     * 
     * @param int $user_id
     * @return object
     */
    public function get_active_session_by_user($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'active');
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Get all active sessions
     * 
     * @return array
     */
    public function get_all_active_sessions() {
        $this->db->select('work_sessions.*, users.username, CONCAT(employees.full_name) as employee_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $this->db->where('work_sessions.status', 'active');
        $this->db->order_by('work_sessions.start_time', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Create a new session
     * 
     * @param array $session_data
     * @return int|boolean
     */
    public function create_session($session_data) {
        $this->db->insert($this->table, $session_data);
        return ($this->db->affected_rows() > 0) ? $this->db->insert_id() : false;
    }

    /**
     * Update a session
     * 
     * @param int $session_id
     * @param array $session_data
     * @return boolean
     */
    public function update_session($session_id, $session_data) {
        $this->db->where('id', $session_id);
        $this->db->update($this->table, $session_data);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Delete a session
     * 
     * @param int $session_id
     * @return boolean
     */
    public function delete_session($session_id) {
        $this->db->where('id', $session_id);
        $this->db->delete($this->table);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Get sessions by date range
     * 
     * @param string $start_date
     * @param string $end_date
     * @return array
     */
    public function get_sessions_by_date_range($start_date, $end_date) {
        $this->db->where('start_time >=', $start_date);
        $this->db->where('start_time <=', $end_date);
        $this->db->order_by('start_time', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get detailed session data with employee info
     * 
     * @param int $limit
     * @return array
     */
    public function get_sessions_with_employee_info($limit = 0) {
        $this->db->select('work_sessions.*, users.username, employees.full_name as employee_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $this->db->order_by('work_sessions.start_time', 'DESC');
        if ($limit > 0) {
            $this->db->limit($limit);
        }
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
        $this->db->update($this->table, [
            'end_time' => date('Y-m-d H:i:s'),
            'status' => 'completed'
        ]);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Get user sessions with pagination
     * 
     * @param int $user_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_user_sessions_paginated($user_id, $limit = 10, $offset = 0) {
        // Log the request with pagination details
        log_message('debug', 'Getting paginated sessions for user ID: ' . $user_id . ' (limit: ' . $limit . ', offset: ' . $offset . ')');
        
        // Select all fields including handling null end_time
        $this->db->select('*, 
                         start_time,
                         IFNULL(end_time, "") as end_time,
                         status,
                         CASE 
                            WHEN status = "active" THEN NULL
                            WHEN end_time IS NULL THEN NULL
                            ELSE end_time
                         END as logout_time');
        $this->db->where('user_id', $user_id);
        $this->db->order_by('start_time', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get($this->table);
        
        // Log the query for debugging
        log_message('debug', 'Paginated session query: ' . $this->db->last_query());
        
        return $query->result();
    }

    /**
     * Get detailed session data with employee info and pagination
     * 
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_sessions_with_employee_info_paginated($limit = 10, $offset = 0) {
        // Log the request with pagination details
        log_message('debug', 'Getting paginated sessions with employee info (limit: ' . $limit . ', offset: ' . $offset . ')');
        
        $this->db->select('work_sessions.*, work_sessions.user_id, users.username, employees.full_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $this->db->order_by('work_sessions.start_time', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        
        // Log the query for debugging
        log_message('debug', 'Paginated sessions with employee info query: ' . $this->db->last_query());
        
        return $query->result();
    }

    /**
     * Count all sessions with employee info
     * 
     * @return int
     */
    public function count_all_sessions_with_employee_info() {
        $this->db->select('work_sessions.id');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = work_sessions.user_id');
        $this->db->join('employees', 'employees.user_id = users.id', 'left');
        $query = $this->db->get();
        
        return $query->num_rows();
    }

    /**
     * Count all sessions for a specific user
     * 
     * @param int $user_id
     * @return int
     */
    public function count_user_sessions($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->count_all_results($this->table);
    }
} 