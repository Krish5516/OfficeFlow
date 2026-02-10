<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EmployeeDashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load necessary models
        $this->load->model('Session_model');
        $this->load->model('Task_model');
        $this->load->helper('cookie'); // Add cookie helper
        
        // Check if user is logged in and is employee
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'employee') {
            redirect('auth/login');
        }
    }

    /**
     * Main dashboard page
     */
    public function index() {
        // Check if employee is logged in
        if (!$this->session->userdata('username')) {
            redirect('auth/login');
        }
        
        $user_id = $this->session->userdata('user_id');
        
        // Get active session info
        $this->load->model('Session_model');
        $data['active_session'] = $this->Session_model->get_active_session_by_user($user_id);
        
        // Load task model
        $this->load->model('Task_model');
        
        // Load pagination library
        $this->load->library('pagination');
        
        // Sessions pagination setup
        $session_config['base_url'] = site_url('employeedashboard/index');
        $total_sessions = $this->Session_model->count_user_sessions($user_id);
        $session_config['total_rows'] = $total_sessions;
        $session_config['per_page'] = 10;
        $session_config['use_page_numbers'] = TRUE;
        $session_config['page_query_string'] = TRUE;
        $session_config['query_string_segment'] = 'session_page';
        $session_config['reuse_query_string'] = TRUE;
        
        // Pagination styling
        $session_config['full_tag_open'] = '<nav aria-label="Session pagination"><ul class="pagination justify-content-center">';
        $session_config['full_tag_close'] = '</ul></nav>';
        $session_config['first_link'] = 'First';
        $session_config['first_tag_open'] = '<li class="page-item">';
        $session_config['first_tag_close'] = '</li>';
        $session_config['last_link'] = 'Last';
        $session_config['last_tag_open'] = '<li class="page-item">';
        $session_config['last_tag_close'] = '</li>';
        $session_config['next_link'] = '&raquo;';
        $session_config['next_tag_open'] = '<li class="page-item">';
        $session_config['next_tag_close'] = '</li>';
        $session_config['prev_link'] = '&laquo;';
        $session_config['prev_tag_open'] = '<li class="page-item">';
        $session_config['prev_tag_close'] = '</li>';
        $session_config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $session_config['cur_tag_close'] = '</a></li>';
        $session_config['num_tag_open'] = '<li class="page-item">';
        $session_config['num_tag_close'] = '</li>';
        $session_config['attributes'] = array('class' => 'page-link');
        
        $this->pagination->initialize($session_config);
        
        // Get current page for sessions
        $session_page = ($this->input->get('session_page')) ? (int)$this->input->get('session_page') : 1;
        $session_offset = ($session_page - 1) * $session_config['per_page'];
        
        // Get paginated sessions
        $data['recent_sessions'] = $this->Session_model->get_user_sessions_paginated($user_id, $session_config['per_page'], $session_offset);
        $data['sessions_pagination'] = $this->pagination->create_links();
        
        // Get assigned tasks (with pagination if needed)
        $data['assigned_tasks'] = $this->Task_model->get_employee_tasks($user_id);
        
        // Set title and view
        $data['title'] = 'Employee Dashboard';
        $this->load->view('templates/header', $data);
        $this->load->view('employee/dashboard', $data);
        $this->load->view('templates/footer');
    }
    
    public function start_session() {
        $user_id = $this->session->userdata('user_id');
        
        // Check if there is already an active session
        $active_session = $this->Session_model->get_active_session_by_user($user_id);
        
        if ($active_session) {
            $this->session->set_flashdata('error', 'You already have an active session running.');
            redirect('employeedashboard');
            return;
        }
        
        // Start a new session
        $session_data = array(
            'user_id' => $user_id,
            'start_time' => date('Y-m-d H:i:s'),
            'status' => 'active'
        );
        
        $this->Session_model->create_session($session_data);
        $this->session->set_flashdata('success', 'Work session started successfully.');
        redirect('employeedashboard');
    }
    
    public function end_session() {
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        $active_session = $this->Session_model->get_active_session_by_user($user_id);

        if (!$active_session) {
            $this->session->set_flashdata('error', 'No active session found.');
            redirect('employeedashboard');
            return;
        }

        // Calculate duration
        $start_time = new DateTime($active_session->start_time);
        $end_time = new DateTime();
        $interval = $start_time->diff($end_time);
        $hours = $interval->h + ($interval->days * 24);
        $minutes = $interval->i;
        $seconds = $interval->s;
        $duration = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        // Update session data
        $session_data = array(
            'end_time' => $end_time->format('Y-m-d H:i:s'),
            'status' => 'completed'
        );

        // Log the session ending attempt
        log_message('debug', 'Ending session for user ' . $user_id . ' - Session ID: ' . $active_session->id);

        if ($this->Session_model->update_session($active_session->id, $session_data)) {
            // Complete any incomplete tasks
            $this->Task_model->complete_session_tasks($active_session->id);
            
            // Create the session data to pass through the cookie
            $cookie_data = array(
                'session_start_time' => $active_session->start_time,
                'session_end_time' => $end_time->format('Y-m-d H:i:s'),
                'work_duration' => $duration,
                'show_duration_modal' => true
            );
            
            // Set the cookie before clearing the session
            $cookie = array(
                'name'   => 'session_end_data',
                'value'  => json_encode($cookie_data),
                'expire' => 300,  // 5 minutes
                'path'   => '/',
                'domain' => '',
                'secure' => false
            );
            
            // Make sure the cookie is set properly
            $this->input->set_cookie($cookie);
            
            // Log the success
            log_message('debug', 'Session ended successfully - Duration: ' . $duration . ', Cookie set with data');
            
            // Clear the session
            $this->session->sess_destroy();
            
            // Redirect to login page with the special parameter
            redirect('auth/login?show_duration=1');
        } else {
            log_message('error', 'Failed to end session for user ' . $user_id);
            $this->session->set_flashdata('error', 'Failed to end work session.');
            redirect('employeedashboard');
        }
    }
    
    public function update_task_status() {
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'User not logged in'
            )));
            return;
        }

        // Get form data
        $task_id = $this->input->post('task_id');
        $status = $this->input->post('status');
        $notes = $this->input->post('notes');

        // Data validation
        if (!$task_id || !$status) {
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'Missing required parameters'
            )));
            return;
        }

        // Update task data
        $task_data = array(
            'status' => $status
        );
        
        if (!empty($notes)) {
            $task_data['notes'] = $notes;
        }

        // Log the update attempt
        log_message('debug', 'Task Update Attempt - Task ID: ' . $task_id . ', Status: ' . $status . ', Notes: ' . $notes);

        // Attempt to update the task
        if ($this->Task_model->update_task($task_id, $task_data)) {
            log_message('debug', 'Task Update Success - Task ID: ' . $task_id);
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => true,
                'message' => 'Task updated successfully'
            )));
        } else {
            log_message('error', 'Task Update Failed - Task ID: ' . $task_id);
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'Failed to update task'
            )));
        }
    }
    
    public function session_details($session_id) {
        $user_id = $this->session->userdata('user_id');
        
        // Check if the session belongs to the current user
        $session = $this->Session_model->get_session_by_id($session_id);
        
        if (!$session || $session->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Session not found or access denied.');
            redirect('employeedashboard');
            return;
        }
        
        $data['title'] = 'Session Details';
        $data['session'] = $session;
        $data['tasks'] = $this->Task_model->get_tasks_by_session($session_id);
        
        $this->load->view('templates/header', $data);
        $this->load->view('employee/session_details', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Sync updates with admin dashboard in real-time
     */
    public function sync_admin_dashboard() {
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'User not logged in'
            )));
            return;
        }

        // Get form data
        $task_id = $this->input->post('task_id');
        $status = $this->input->post('status');
        $notes = $this->input->post('notes');
        
        // Log the sync request
        log_message('debug', 'Admin Dashboard Sync Request - Task ID: ' . $task_id . ', Status: ' . $status);

        // This method doesn't need to update the database since update_task_status already did that
        // It's just a placeholder for potential WebSocket or real-time sync implementation
        // in a production environment, you might use WebSockets or Server-Sent Events for real-time sync
        
        $this->output->set_content_type('application/json');
        $this->output->set_output(json_encode(array(
            'success' => true,
            'message' => 'Admin dashboard sync triggered'
        )));
    }

    /**
     * End session via AJAX request
     */
    public function end_session_ajax() {
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'User not logged in'
            )));
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $active_session = $this->Session_model->get_active_session_by_user($user_id);

        if (!$active_session) {
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'No active session found'
            )));
            return;
        }

        // Calculate duration
        $start_time = new DateTime($active_session->start_time);
        $end_time = new DateTime();
        $interval = $start_time->diff($end_time);
        $hours = $interval->h + ($interval->days * 24);
        $minutes = $interval->i;
        $seconds = $interval->s;
        $duration = sprintf('%02d hrs %02d mins %02d secs', $hours, $minutes, $seconds);

        // Format times for display
        $formatted_start_time = date('M d, Y H:i:s', strtotime($active_session->start_time));
        $formatted_end_time = date('M d, Y H:i:s', strtotime($end_time->format('Y-m-d H:i:s')));

        // Update session data
        $session_data = array(
            'end_time' => $end_time->format('Y-m-d H:i:s'),
            'status' => 'completed'
        );

        // Log the session ending attempt
        log_message('debug', 'Ending session via AJAX for user ' . $user_id . ' - Session ID: ' . $active_session->id);

        if ($this->Session_model->update_session($active_session->id, $session_data)) {
            // Complete any incomplete tasks
            $this->Task_model->complete_session_tasks($active_session->id);
            
            // Set session flashdata for possible redirect
            $this->session->set_flashdata('session_start_time', $active_session->start_time);
            $this->session->set_flashdata('session_end_time', $end_time->format('Y-m-d H:i:s'));
            $this->session->set_flashdata('work_duration', $duration);
            $this->session->set_flashdata('show_duration_modal', true);
            
            // Log the success
            log_message('debug', 'Session ended successfully via AJAX - Duration: ' . $duration);
            
            // Return success response with session details
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => true,
                'message' => 'Session ended successfully',
                'start_time' => $formatted_start_time,
                'end_time' => $formatted_end_time,
                'duration' => $duration
            )));
        } else {
            log_message('error', 'Failed to end session via AJAX for user ' . $user_id);
            $this->output->set_content_type('application/json');
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'Failed to end work session'
            )));
        }
    }
    
    /**
     * Get task counts via AJAX
     * 
     * Returns JSON with counts of tasks by status
     */
    public function get_task_counts_ajax()
    {
        // Check if user is logged in
        if (!$this->session->userdata('username')) {
            echo json_encode(['success' => false, 'message' => 'User not logged in']);
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $this->load->model('Task_model');
        
        try {
            // Get all tasks assigned to this user
            $tasks = $this->Task_model->get_tasks_by_user($user_id);
            
            // Initialize counters
            $counts = [
                'total_count' => count($tasks),
                'completed_count' => 0,
                'active_count' => 0,
                'pending_count' => 0,
                'in_progress_count' => 0
            ];
            
            // Count tasks by status
            foreach ($tasks as $task) {
                if ($task->status == 'completed') {
                    $counts['completed_count']++;
                } else {
                    $counts['active_count']++;
                    
                    if ($task->status == 'pending') {
                        $counts['pending_count']++;
                    } else if ($task->status == 'in_progress') {
                        $counts['in_progress_count']++;
                    }
                }
            }
            
            // Log the counts for debugging
            log_message('debug', 'Task counts for user ' . $user_id . ': ' . json_encode($counts));
            
            // Return JSON response
            echo json_encode(['success' => true] + $counts);
            
        } catch (Exception $e) {
            log_message('error', 'Error getting task counts: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error retrieving task counts']);
        }
    }
} 