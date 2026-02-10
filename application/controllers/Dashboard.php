<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->model('task_model');
        $this->load->library('session');
        $this->load->helper('url');
        
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index() {
        $user_id = $this->session->userdata('user_id');
        $role = $this->session->userdata('role');
        
        if ($role === 'admin') {
            $this->admin_dashboard();
        } else {
            $this->employee_dashboard($user_id);
        }
    }

    private function admin_dashboard() {
        $data['title'] = 'Admin Dashboard';
        
        // Load models
        $this->load->model('Session_model');
        $this->load->model('User_model');
        
        // Load pagination library
        $this->load->library('pagination');
        
        // Get total number of sessions for pagination
        $total_sessions = $this->Session_model->count_all_sessions_with_employee_info();
        
        // Sessions pagination setup
        $session_config['base_url'] = site_url('dashboard');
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
        
        // Get current page for sessions - ensure it's a valid numeric value
        $session_page = $this->input->get('session_page');
        $session_page = (!empty($session_page) && is_numeric($session_page)) ? (int)$session_page : 1;
        $session_offset = ($session_page - 1) * $session_config['per_page'];
        
        // Get paginated sessions with employee info
        $sessions = $this->Session_model->get_sessions_with_employee_info_paginated($session_config['per_page'], $session_offset);
        
        // Add task counts for each session
        foreach ($sessions as &$session) {
            try {
                // Ensure we have employee info
                if (empty($session->full_name) && !empty($session->user_id)) {
                    // Try to get employee info directly
                    $employee = $this->db->select('full_name')
                                        ->from('employees')
                                        ->where('user_id', $session->user_id)
                                        ->get()
                                        ->row();
                    
                    if ($employee && !empty($employee->full_name)) {
                        $session->full_name = $employee->full_name;
                    } else {
                        // Fallback to username if available
                        if (empty($session->username)) {
                            $user = $this->db->select('username')
                                             ->from('users')
                                             ->where('id', $session->user_id)
                                             ->get()
                                             ->row();
                            
                            $session->username = $user ? $user->username : 'Unknown';
                        }
                    }
                }
                
                // Get task count
                $session->task_count = count($this->user_model->get_session_tasks($session->id));
            } catch (Exception $e) {
                $session->task_count = 0;
                log_message('error', 'Failed to get task count for session ID: ' . $session->id . ' - ' . $e->getMessage());
            }
        }
        
        $data['active_sessions'] = $sessions;
        $data['sessions_pagination'] = $this->pagination->create_links();
        
        // Get counts for dashboard cards
        $data['total_employees'] = $this->db->count_all_results('users');
        $data['total_tasks'] = $this->db->count_all_results('tasks');
        $data['active_users_count'] = $this->db->where('status', 'active')->count_all_results('work_sessions');
        
        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/admin', $data);
        $this->load->view('templates/footer');
    }

    private function employee_dashboard($user_id) {
        $data['title'] = 'Employee Dashboard';
        $data['active_session'] = $this->user_model->get_active_session($user_id);
        $data['completed_tasks_count'] = $this->user_model->count_tasks($user_id, 'completed');
        $data['active_tasks_count'] = $this->user_model->count_tasks($user_id, 'active');

        
        // Load pagination library
        $this->load->library('pagination');
        
        // Sessions pagination setup
        $total_sessions = $this->user_model->count_user_sessions($user_id);
        
        $config['base_url'] = site_url('dashboard');
        $config['total_rows'] = $total_sessions;
        $config['per_page'] = 5;
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'session_page';
        
        // Pagination styling
        $config['full_tag_open'] = '<nav aria-label="Sessions pagination"><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
        
        $this->pagination->initialize($config);
        
        // Get current page - ensure it's a valid numeric value
        $page = $this->input->get('session_page');
        $page = (!empty($page) && is_numeric($page)) ? (int)$page : 1;
        $offset = ($page - 1) * $config['per_page'];
        
        // Get paginated sessions
        $data['recent_sessions'] = $this->user_model->get_user_sessions_paginated($user_id, $config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        
        if ($data['active_session']) {
            $data['session_tasks'] = $this->user_model->get_session_tasks($data['active_session']->id);
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/employee', $data);
        $this->load->view('templates/footer');
    }

    public function get_sessions() {
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        
        $sessions = $this->user_model->get_all_sessions($start_date, $end_date);
        
        // Add task counts for each session
        foreach ($sessions as &$session) {
            try {
                $session->task_count = count($this->user_model->get_session_tasks($session->id));
            } catch (Exception $e) {
                $session->task_count = 0;
                log_message('error', 'Failed to get task count for session ID: ' . $session->id . ' - ' . $e->getMessage());
            }
        }
        
        echo json_encode($sessions);
    }

    public function add_task() {
        if ($this->input->post('title')) {
            $task_data = array(
                'title' => $this->input->post('title'),
                'description' => $this->input->post('notes') ?: ''
            );
            
            // Create or get the task
            $existing_task = $this->task_model->get_task_by_title($task_data['title']);
            if ($existing_task) {
                $task_id = $existing_task->id;
            } else {
                $this->task_model->create_task($task_data);
                $task_id = $this->db->insert_id();
            }
            
            // Associate task with session
            $session_id = $this->input->post('session_id');
            if (!$session_id) {
                $user_id = $this->session->userdata('user_id');
                $active_session = $this->user_model->get_active_session($user_id);
                $session_id = $active_session ? $active_session->id : null;
            }
            
            if ($session_id) {
                $session_task_data = array(
                    'session_id' => $session_id,
                    'task_id' => $task_id,
                    'notes' => $this->input->post('notes') ?: ''
                );
                $this->user_model->add_session_task($session_id, $task_id, $session_task_data['notes']);
                
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'No active session found']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Task title is required']);
        }
    }
    
    public function update_task_notes() {
        $task_id = $this->input->post('task_id');
        $notes = $this->input->post('notes');
        
        $result = $this->db->where('id', $task_id)
                          ->update('session_tasks', ['notes' => $notes]);
        
        echo json_encode(['status' => $result ? 'success' : 'error']);
    }
    
    public function delete_task() {
        $task_id = $this->input->post('task_id');
        
        $result = $this->db->where('id', $task_id)
                          ->delete('session_tasks');
        
        echo json_encode(['status' => $result ? 'success' : 'error']);
    }

    public function update_task() {
        $task_id = $this->input->post('task_id');
        $status = $this->input->post('status');
        $notes = $this->input->post('notes');
        
        // Log the incoming request data
        log_message('debug', 'Update task request: task_id=' . $task_id . ', status=' . $status . ', notes=' . $notes);
        
        // Check if we're dealing with a session_tasks ID or a tasks ID
        $task_row = $this->db->where('id', $task_id)->get('tasks')->row();
        $session_task_row = $this->db->where('id', $task_id)->get('session_tasks')->row();
        
        // Initialize result flags
        $task_updated = false;
        $session_tasks_updated = false;
        
        if ($task_row) {
            // We have a tasks table ID
            log_message('debug', 'Updating task with ID ' . $task_id . ' in tasks table');
            $this->db->where('id', $task_id)
                     ->update('tasks', [
                         'status' => $status,
                         'notes' => $notes
                     ]);
            $task_updated = $this->db->affected_rows() > 0;
            
            // Update all related session_tasks for this task_id
            $this->db->where('task_id', $task_id)
                     ->update('session_tasks', [
                         'status' => $status
                     ]);
            $session_tasks_updated = $this->db->affected_rows() > 0;
        } elseif ($session_task_row) {
            // We have a session_tasks table ID
            log_message('debug', 'Updating session_task with ID ' . $task_id . ' in session_tasks table');
            $this->db->where('id', $task_id)
                     ->update('session_tasks', [
                         'status' => $status,
                         'notes' => $notes
                     ]);
            $session_tasks_updated = $this->db->affected_rows() > 0;
            
            // Update the associated task record
            if ($session_task_row->task_id) {
                $this->db->where('id', $session_task_row->task_id)
                         ->update('tasks', [
                             'status' => $status,
                             'notes' => $notes
                         ]);
                $task_updated = $this->db->affected_rows() > 0;
            }
        }
        
        $result = $task_updated || $session_tasks_updated;
        
        // Log the update attempt
        log_message('debug', 'Task update attempt: ID=' . $task_id . ', Status=' . $status . ', Notes=' . $notes . 
                              ', Task table updated=' . ($task_updated ? 'yes' : 'no') . 
                              ', Session tasks updated=' . ($session_tasks_updated ? 'yes' : 'no'));
        
        echo json_encode([
            'status' => $result ? 'success' : 'error',
            'message' => $result ? 'Task updated successfully' : 'No changes were made'
        ]);
    }

    public function export_report() {
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        $format = $this->input->get('format');
        
        $sessions = $this->user_model->get_all_sessions($start_date, $end_date);
        
        if ($format === 'csv') {
            $this->export_csv($sessions);
        } else if ($format === 'pdf') {
            $this->export_pdf($sessions);
        }
    }

    private function export_csv($sessions) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="work_report.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Employee', 'Start Time', 'End Time', 'Duration', 'Status']);
        
        foreach ($sessions as $session) {
            $duration = 'N/A';
            if (!empty($session->start_time) && !empty($session->end_time)) {
                $start = new DateTime($session->start_time);
                $end = new DateTime($session->end_time);
                $interval = $start->diff($end);
                $duration = $interval->format('%h hours, %i minutes');
            }
            
            // Handle employee name display
            $employee_name = 'Unknown';
            if (isset($session->full_name) && !empty($session->full_name)) {
                $employee_name = $session->full_name;
            } elseif (isset($session->employee_name) && !empty($session->employee_name)) {
                $employee_name = $session->employee_name;
            } elseif (isset($session->username) && !empty($session->username)) {
                $employee_name = $session->username;
            }
            
            fputcsv($output, [
                $employee_name,
                $session->start_time ?? 'N/A',
                $session->end_time ?? 'N/A',
                $duration,
                $session->status
            ]);
        }
        
        fclose($output);
    }

    private function export_pdf($sessions) {
        $this->load->library('pdf');
        $this->pdf->load_view('reports/work_report', ['sessions' => $sessions]);
        $this->pdf->render();
        $this->pdf->stream('work_report.pdf');
    }

    public function start_session() {
        $user_id = $this->session->userdata('user_id');
        
        // Check if this is an AJAX request
        $is_ajax = $this->input->is_ajax_request();
        
        // Additional debug logging
        log_message('debug', 'START SESSION REQUEST - User ID: ' . $user_id . ', AJAX: ' . ($is_ajax ? 'yes' : 'no'));
        log_message('debug', 'POST data: ' . json_encode($_POST));
        
        // Check if there's already an active session
        $active_session = $this->user_model->get_active_session($user_id);
        
        // Log the attempt
        log_message('debug', 'Start session attempt - User ID: ' . $user_id . ', Active session exists: ' . ($active_session ? 'yes' : 'no'));
        
        if (!$active_session) {
            log_message('debug', 'Creating new work session for user: ' . $user_id);
            $result = $this->user_model->create_work_session($user_id);
            log_message('debug', 'Create work session result: ' . ($result ? 'success (ID: ' . $result . ')' : 'failed'));
            
            if ($result) {
                // Clear session data cache to ensure we get fresh data on the next page load
                $this->session->set_flashdata('session_started', true);
                
                if ($is_ajax) {
                    // Return success response for AJAX
                    $response = [
                        'status' => 'success',
                        'message' => 'Session started successfully',
                        'session_id' => $result
                    ];
                    log_message('debug', 'Start session success response (AJAX): ' . json_encode($response));
                    echo json_encode($response);
                } else {
                    // Non-AJAX: redirect back to dashboard
                    log_message('debug', 'Start session success - redirecting to dashboard (non-AJAX)');
                    $this->session->set_flashdata('success', 'Work session started successfully.');
                    redirect('dashboard');
                }
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Failed to create work session'
                ];
                log_message('debug', 'Start session error response: ' . json_encode($response));
                
                if ($is_ajax) {
                    echo json_encode($response);
                } else {
                    $this->session->set_flashdata('error', 'Failed to create work session.');
                    redirect('dashboard');
                }
            }
        } else {
            log_message('debug', 'Start session rejected - User already has active session (ID: ' . $active_session->id . ')');
            $response = [
                'status' => 'error',
                'message' => 'You already have an active session'
            ];
            log_message('debug', 'Start session error response: ' . json_encode($response));
            
            if ($is_ajax) {
                echo json_encode($response);
            } else {
                $this->session->set_flashdata('error', 'You already have an active session.');
                redirect('dashboard');
            }
        }
    }
    
    public function end_session() {
        $user_id = $this->session->userdata('user_id');
        $session = $this->user_model->get_active_session($user_id);
    
        if ($session) {
            $start_time = new DateTime($session->start_time);
            $end_time = new DateTime();
            $duration = $start_time->diff($end_time)->format('%h hours, %i minutes');
    
            // Format times for display
            $formatted_start_time = $start_time->format('M d, Y h:i A');
            $formatted_end_time = $end_time->format('M d, Y h:i A');
    
            $result = $this->user_model->end_work_session($user_id);
    
            // Log the attempt to help debug
            log_message('debug', 'End session attempt - User ID: ' . $user_id . ', Result: ' . ($result ? 'success' : 'failed'));
    
            echo json_encode([
                'status' => $result ? 'success' : 'error',
                'duration' => $duration,
                'start_time' => $formatted_start_time,
                'end_time' => $formatted_end_time,
                'message' => 'Thank you! You worked for ' . $duration
            ]);
        } else {
            log_message('debug', 'End session failed - No active session found for user: ' . $user_id);
            echo json_encode(['status' => 'error', 'message' => 'No active session found']);
        }
    }
    
    
    public function get_session_tasks($session_id) {
        $tasks = $this->user_model->get_session_tasks($session_id);
        
        $html = '<div class="table-responsive">';
        $html .= '<table class="table">';
        $html .= '<thead><tr><th>Task</th><th>Status</th><th>Notes</th></tr></thead>';
        $html .= '<tbody>';
        
        foreach ($tasks as $task) {
            $html .= '<tr>';
            $html .= '<td>' . $task->title . '</td>';
            $html .= '<td>' . ucfirst($task->status) . '</td>';
            $html .= '<td>' . $task->notes . '</td>';
            $html .= '</tr>';
        }
        
        if (count($tasks) == 0) {
            $html .= '<tr><td colspan="3" class="text-center">No tasks assigned to this session</td></tr>';
        }
        
        $html .= '</tbody></table></div>';
        
        echo $html;
    }
} 