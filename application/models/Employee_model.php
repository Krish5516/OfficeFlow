<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_model extends CI_Model {

    private $table = 'employees';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all employees
     * 
     * @return array
     */
    public function get_all_employees() {
        $this->db->select('employees.*, users.username, users.email, users.role');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = employees.user_id');
        $this->db->order_by('employees.full_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get employee by ID
     * 
     * @param int $employee_id
     * @return object
     */
    public function get_employee_by_id($employee_id) {
        $this->db->select('employees.*, users.username, users.email, users.role');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = employees.user_id');
        $this->db->where('employees.id', $employee_id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get employee by user ID
     * 
     * @param int $user_id
     * @return object
     */
    public function get_employee_by_user_id($user_id) {
        $this->db->where('user_id', $user_id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Create a new employee
     * 
     * @param array $employee_data
     * @return int|boolean
     */
    public function create_employee($employee_data) {
        $this->db->insert($this->table, $employee_data);
        return ($this->db->affected_rows() > 0) ? $this->db->insert_id() : false;
    }

    /**
     * Update an employee
     * 
     * @param int $employee_id
     * @param array $employee_data
     * @return boolean
     */
    public function update_employee($employee_id, $employee_data) {
        $this->db->where('id', $employee_id);
        $this->db->update($this->table, $employee_data);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Delete an employee
     * 
     * @param int $employee_id
     * @return boolean
     */
    public function delete_employee($employee_id) {
        $this->db->where('id', $employee_id);
        $this->db->delete($this->table);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Get employees by department
     * 
     * @param string $department
     * @return array
     */
    public function get_employees_by_department($department) {
        $this->db->where('department', $department);
        $this->db->where('status', 'active');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get active employees
     * 
     * @return array
     */
    public function get_active_employees() {
        $this->db->select('employees.*, users.username, users.email');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = employees.user_id');
        $this->db->where('employees.status', 'active');
        $query = $this->db->get();
        return $query->result();
    }
} 