<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        
        // Check if user is admin
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Access Denied. You must be an admin to access this page.');
            redirect('dashboard');
        }
        
        // Load models
        $this->load->model('task_model');
        $this->load->model('user_model');
    }

    public function index() {
        $data['title'] = 'Task Management';
        
        // Load pagination library
        $this->load->library('pagination');
        
        // Get total number of tasks
        $total_tasks = $this->task_model->count_all_tasks();
        
        // Pagination config
        $config['base_url'] = site_url('tasks/index');
        $config['total_rows'] = $total_tasks;
        $config['per_page'] = 10;
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        
        // Pagination styling
        $config['full_tag_open'] = '<nav aria-label="Tasks pagination"><ul class="pagination justify-content-center">';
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
        $page = $this->input->get('page');
        $page = (!empty($page) && is_numeric($page)) ? (int)$page : 1;
        $offset = ($page - 1) * $config['per_page'];
        
        // Get paginated tasks
        $data['tasks'] = $this->task_model->get_all_tasks_paginated($config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        
        $this->load->view('templates/header', $data);
        $this->load->view('tasks/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function add() {
        // Check if user is admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'You do not have permission to add tasks.');
            redirect('dashboard');
        }
        
        $data['title'] = 'Add Task';
        
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Title', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('tasks/form', $data);
            $this->load->view('templates/footer');
        } else {
            $task_data = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'status' => 'pending'
            ];
            
            $this->task_model->create_task($task_data);
            $this->session->set_flashdata('success', 'Task created successfully');
            redirect('tasks');
        }
    }
    
    public function edit($id) {
        $data['title'] = 'Edit Task';
        $data['task'] = $this->task_model->get_task($id);
        
        if (!$data['task']) {
            show_404();
        }
        
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Title', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('tasks/form', $data);
            $this->load->view('templates/footer');
        } else {
            $task_data = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'status' => $this->input->post('status')
            ];
            
            if ($this->task_model->update_task($id, $task_data)) {
                $this->session->set_flashdata('success', 'Task updated successfully');
                redirect('tasks');
            } else {
                $this->session->set_flashdata('error', 'Failed to update task');
                redirect('tasks/edit/' . $id);
            }
        }
    }
    
    public function delete($id) {
        $task = $this->task_model->get_task($id);
        
        if (!$task) {
            show_404();
        }
        
        $this->task_model->delete_task($id);
        $this->session->set_flashdata('success', 'Task deleted successfully');
        redirect('tasks');
    }
    
    public function assign($task_id = null) {
        $data['title'] = 'Assign Task';
        
        if ($task_id) {
            $data['task'] = $this->task_model->get_task($task_id);
            if (!$data['task']) {
                show_404();
            }
        }
        
        $data['tasks'] = $this->task_model->get_all_tasks();
        $data['active_sessions'] = $this->user_model->get_active_sessions();
        $data['js_file'] = 'tasks/assign_task.js';  // Add custom JS file for the confirmation dialog
        
        $this->load->library('form_validation');
        $this->form_validation->set_rules('session_id', 'Employee Session', 'required');
        $this->form_validation->set_rules('task_id', 'Task', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('tasks/assign', $data);
            $this->load->view('templates/footer');
        } else {
            $session_id = $this->input->post('session_id');
            $task_id = $this->input->post('task_id');
            $notes = $this->input->post('notes');
            
            $result = $this->user_model->add_session_task($session_id, $task_id, $notes);
            
            if ($result) {
                $task = $this->task_model->get_task($task_id);
                $session = $this->user_model->get_session($session_id);
                
                if (!$session) {
                    $this->session->set_flashdata('error', 'Session not found');
                } else {
                    $this->session->set_flashdata('success', 'Task assigned successfully');
                    $this->session->set_flashdata('task_assigned', true);
                    $this->session->set_flashdata('task_title', $task->title);
                    $this->session->set_flashdata('employee_name', $session->employee_name);
                }
            } else {
                $this->session->set_flashdata('error', 'Failed to assign task');
            }
            
            redirect('tasks/assign');
        }
    }
} 