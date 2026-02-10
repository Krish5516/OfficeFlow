<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

    private $table = 'tasks';
    private $session_tasks_table = 'session_tasks';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all tasks
     * 
     * @return array
     */
    public function get_all_tasks() {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get task by ID
     * 
     * @param int $task_id
     * @return object
     */
    public function get_task_by_id($task_id) {
        $this->db->where('id', $task_id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Create a new task
     * 
     * @param array $task_data
     * @return int|boolean
     */
    public function create_task($task_data) {
        $this->db->insert($this->table, $task_data);
        return ($this->db->affected_rows() > 0) ? $this->db->insert_id() : false;
    }

    /**
     * Update a task
     * 
     * @param int $task_id
     * @param array $task_data
     * @return boolean
     */
    public function update_task($task_id, $task_data) {
        // Log the incoming data
        log_message('debug', 'Task Update Model - Task ID: ' . $task_id . ', Data: ' . json_encode($task_data));
        
        // Update the task in tasks table
        $this->db->where('id', $task_id);
        $task_update_data = array();
        
        // Update fields in the tasks table
        if (isset($task_data['notes'])) {
            $task_update_data['notes'] = $task_data['notes'];
        }
        
        if (isset($task_data['status'])) {
            $task_update_data['status'] = $task_data['status'];
        }
        
        if (isset($task_data['title'])) {
            $task_update_data['title'] = $task_data['title'];
        }
        
        if (isset($task_data['description'])) {
            $task_update_data['description'] = $task_data['description'];
        }
        
        if (!empty($task_update_data)) {
            $this->db->update($this->table, $task_update_data);
            log_message('debug', 'Tasks table updated - Affected rows: ' . $this->db->affected_rows());
            
            // Also update any related session_tasks entries to ensure data consistency
            if (isset($task_data['status'])) {
                $this->db->where('task_id', $task_id);
                $this->db->update('session_tasks', ['status' => $task_data['status']]);
                log_message('debug', 'session_tasks table updated with status: ' . $task_data['status']);
            }
            
            return true; // Return true even if no rows were affected (might be updating to same values)
        }
        
        return false;
    }

    /**
     * Delete a task
     * 
     * @param int $task_id
     * @return boolean
     */
    public function delete_task($task_id) {
        // First delete any session task assignments
        $this->db->where('task_id', $task_id);
        $this->db->delete($this->session_tasks_table);
        
        // Then delete the task itself
        $this->db->where('id', $task_id);
        $this->db->delete($this->table);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Assign a task to a session
     * 
     * @param int $task_id
     * @param int $session_id
     * @return int|boolean
     */
    public function assign_task_to_session($task_id, $session_id) {
        // Check if task is already assigned to this session
        $this->db->where('task_id', $task_id);
        $this->db->where('session_id', $session_id);
        $query = $this->db->get($this->session_tasks_table);
        
        if ($query->num_rows() > 0) {
            return true; // Already assigned
        }
        
        $assignment_data = array(
            'task_id' => $task_id,
            'session_id' => $session_id,
            'assigned_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert($this->session_tasks_table, $assignment_data);
        return ($this->db->affected_rows() > 0) ? $this->db->insert_id() : false;
    }

    /**
     * Get tasks assigned to a session
     * 
     * @param int $session_id
     * @return array
     */
    public function get_tasks_by_session($session_id) {
        $this->db->select('tasks.*');
        $this->db->from($this->table);
        $this->db->join($this->session_tasks_table, $this->session_tasks_table . '.task_id = ' . $this->table . '.id');
        $this->db->where($this->session_tasks_table . '.session_id', $session_id);
        $this->db->order_by($this->session_tasks_table . '.assigned_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Check if a task is assigned to a session
     * 
     * @param int $task_id
     * @param int $session_id
     * @return boolean
     */
    public function is_task_assigned_to_session($task_id, $session_id) {
        $this->db->where('task_id', $task_id);
        $this->db->where('session_id', $session_id);
        $query = $this->db->get($this->session_tasks_table);
        return ($query->num_rows() > 0);
    }

    /**
     * Get task by ID
     * 
     * @param int $task_id
     * @return object
     */
    public function get_task($task_id) {
        return $this->get_task_by_id($task_id);
    }

    /**
     * Get employee tasks
     * 
     * @param int $employee_id
     * @return array
     */
    public function get_employee_tasks($employee_id) {
        // Log the request
        log_message('debug', 'Getting all tasks for employee ID: ' . $employee_id);
        
        // Get all tasks assigned to this employee from all sessions
        $this->db->select('tasks.*, session_tasks.assigned_at, session_tasks.id as session_task_id');
        $this->db->from($this->table);
        $this->db->join('session_tasks', 'session_tasks.task_id = tasks.id');
        $this->db->join('work_sessions', 'work_sessions.id = session_tasks.session_id');
        $this->db->where('work_sessions.user_id', $employee_id);
        $this->db->order_by('session_tasks.assigned_at', 'DESC');
        
        // Important: Use GROUP BY to ensure we only get one entry per task
        // but make sure it's the most recent one
        $subquery = $this->db->get_compiled_select();
        
        // Reset the query builder
        $this->db->reset_query();
        
        // Create a new query using the subquery
        $this->db->select('t.*');
        $this->db->from('(' . $subquery . ') as t');
        $this->db->group_by('t.id');
        
        $query = $this->db->get();
        $tasks = $query->result();
        
        log_message('debug', 'Found ' . count($tasks) . ' tasks for employee ID: ' . $employee_id);
        return $tasks;
    }

    /**
     * Complete all tasks for a session when session ends
     * 
     * @param int $session_id
     * @return boolean
     */
    public function complete_session_tasks($session_id) {
        // Get all tasks assigned to this session
        $tasks = $this->get_tasks_by_session($session_id);
        
        // If there are no tasks, return true
        if (empty($tasks)) {
            return true;
        }
        
        // Update status of all tasks that are not already completed
        $this->db->where('status !=', 'completed');
        $this->db->where_in('id', array_map(function($task) { return $task->id; }, $tasks));
        $this->db->update($this->table, ['status' => 'completed']);
        
        return true;
    }

    /**
     * Get tasks assigned to a user across all sessions
     * 
     * @param int $user_id
     * @return array
     */
    public function get_tasks_by_user($user_id) {
        // First, get all sessions for this user
        $this->db->select('id');
        $this->db->from('work_sessions');
        $this->db->where('user_id', $user_id);
        $session_query = $this->db->get();
        
        if ($session_query->num_rows() == 0) {
            return array(); // No sessions, so no tasks
        }
        
        // Extract session IDs
        $session_ids = array();
        foreach ($session_query->result() as $session) {
            $session_ids[] = $session->id;
        }
        
        // Get all tasks assigned to these sessions
        $this->db->select('tasks.*, session_tasks.status as session_status');
        $this->db->from($this->table);
        $this->db->join($this->session_tasks_table, $this->session_tasks_table . '.task_id = ' . $this->table . '.id');
        $this->db->where_in($this->session_tasks_table . '.session_id', $session_ids);
        $this->db->order_by($this->session_tasks_table . '.assigned_at', 'DESC');
        $this->db->group_by('tasks.id'); // Get only one entry per task
        $query = $this->db->get();
        
        return $query->result();
    }

    /**
     * Get employee tasks with pagination
     * 
     * @param int $employee_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_employee_tasks_paginated($employee_id, $limit = 10, $offset = 0) {
        // Log the request with pagination details
        log_message('debug', 'Getting paginated tasks for employee ID: ' . $employee_id . ' (limit: ' . $limit . ', offset: ' . $offset . ')');
        
        // Get paginated tasks assigned to this employee
        $this->db->select('tasks.*, session_tasks.assigned_at, session_tasks.id as session_task_id');
        $this->db->from($this->table);
        $this->db->join('session_tasks', 'session_tasks.task_id = tasks.id');
        $this->db->join('work_sessions', 'work_sessions.id = session_tasks.session_id');
        $this->db->where('work_sessions.user_id', $employee_id);
        $this->db->order_by('session_tasks.assigned_at', 'DESC');
        
        // Create a subquery to get the latest task assignments
        $subquery = $this->db->get_compiled_select();
        
        // Reset the query builder
        $this->db->reset_query();
        
        // Create a new query using the subquery
        $this->db->select('t.*');
        $this->db->from('(' . $subquery . ') as t');
        $this->db->group_by('t.id');
        
        // Add pagination
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        $tasks = $query->result();
        
        log_message('debug', 'Found ' . count($tasks) . ' paginated tasks for employee ID: ' . $employee_id);
        return $tasks;
    }

    /**
     * Count all tasks
     * 
     * @return int
     */
    public function count_all_tasks() {
        return $this->db->count_all_results($this->table);
    }
    
    /**
     * Get all tasks with pagination
     * 
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_all_tasks_paginated($limit = 10, $offset = 0) {
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get($this->table);
        return $query->result();
    }
} 