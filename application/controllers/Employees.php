<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employees extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['user_model', 'task_model']);
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        
        // Only admin can access this controller
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('dashboard');
        }
    }

    public function index() {
        $data['title'] = 'Employees Management';
        
        // Load pagination library
        $this->load->library('pagination');
        
        // Get total number of employees
        $total_employees = $this->user_model->count_all_employees();
        
        // Pagination config
        $config['base_url'] = site_url('employees/index');
        $config['total_rows'] = $total_employees;
        $config['per_page'] = 10;
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        
        // Pagination styling
        $config['full_tag_open'] = '<nav aria-label="Employees pagination"><ul class="pagination justify-content-center">';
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
        
        // Get paginated employees
        $data['employees'] = $this->user_model->get_all_employees_paginated($config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        
        $this->load->view('templates/header', $data);
        $this->load->view('employees/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function view($id) {
        $data['title'] = 'Employee Details';
        $data['employee'] = $this->user_model->get_user_by_id($id);
        
        if (!$data['employee']) {
            show_404();
        }
        
        $data['sessions'] = $this->user_model->get_user_sessions($id);
        $data['tasks'] = $this->task_model->get_employee_tasks($id);
        
        $this->load->view('templates/header', $data);
        $this->load->view('employees/view', $data);
        $this->load->view('templates/footer');
    }
    
    public function add() {
        $data['title'] = 'Add Employee';
        
        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('employees/form', $data);
            $this->load->view('templates/footer');
        } else {
            // First create the user
            $user_data = [
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password'),
                'email' => $this->input->post('email'),
                'role' => 'employee'
            ];
            
            $user_id = $this->user_model->create_user($user_data);
            
            if ($user_id) {
                // Then create the employee profile
                $employee_data = [
                    'user_id' => $user_id,
                    'full_name' => $this->input->post('full_name'),
                    'position' => $this->input->post('position'),
                    'department' => $this->input->post('department'),
                    'hire_date' => date('Y-m-d'),
                    'status' => 'active'
                ];
                
                $this->load->model('employee_model');
                $this->employee_model->create_employee($employee_data);
                $this->session->set_flashdata('success', 'Employee created successfully');
            } else {
                $this->session->set_flashdata('error', 'Failed to create employee');
            }
            
            redirect('employees');
        }
    }
    
    public function edit($id) {
        $data['title'] = 'Edit Employee';
        $data['employee'] = $this->user_model->get_user_by_id($id);
        
        if (!$data['employee']) {
            show_404();
        }
        
        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('employees/form', $data);
            $this->load->view('templates/footer');
        } else {
            $employee_data = [
                'username' => $this->input->post('username'),
                'full_name' => $this->input->post('full_name'),
                'email' => $this->input->post('email')
            ];
            
            // Only update password if provided
            if ($this->input->post('password')) {
                $employee_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            
            $this->user_model->update_user($id, $employee_data);
            $this->session->set_flashdata('success', 'Employee updated successfully');
            redirect('employees');
        }
    }
    
    public function delete($id) {
        $employee = $this->user_model->get_user_by_id($id);
        
        if (!$employee) {
            show_404();
        }
        
        $this->user_model->delete_user($id);
        $this->session->set_flashdata('success', 'Employee deleted successfully');
        redirect('employees');
    }
} 