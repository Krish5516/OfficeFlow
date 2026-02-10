<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'cookie']);
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        
        $data = array(); // Initialize data array
        
        // Check for the show_duration parameter first
        if ($this->input->get('show_duration')) {
            $data['show_duration_modal'] = true;
            log_message('debug', 'Show duration parameter detected');
        }
        
        // Check if we have session end data in the cookie
        $session_end_data = $this->input->cookie('session_end_data');
        log_message('debug', 'Cookie data: ' . ($session_end_data ? $session_end_data : 'None'));
        
        if ($session_end_data) {
            try {
                $cookie_data = json_decode($session_end_data);
                log_message('debug', 'Decoded cookie data: ' . print_r($cookie_data, true));
                
                if ($cookie_data && isset($cookie_data->session_start_time)) {
                    // Set the data for the view
                    $data['session_start_time'] = $cookie_data->session_start_time;
                    $data['session_end_time'] = $cookie_data->session_end_time;
                    $data['work_duration'] = $cookie_data->work_duration;
                    $data['show_duration_modal'] = true;
                    
                    // Also set as flashdata for consistency
                    $this->session->set_flashdata('session_start_time', $cookie_data->session_start_time);
                    $this->session->set_flashdata('session_end_time', $cookie_data->session_end_time);
                    $this->session->set_flashdata('work_duration', $cookie_data->work_duration);
                    $this->session->set_flashdata('show_duration_modal', true);
                    
                    // Delete the cookie as we no longer need it
                    delete_cookie('session_end_data');
                    log_message('debug', 'Cookie data processed and cookie deleted');
                }
            } catch (Exception $e) {
                // If there's an error decoding the cookie, just delete it
                delete_cookie('session_end_data');
                log_message('error', 'Error decoding cookie: ' . $e->getMessage());
            }
        }
        
        log_message('debug', 'Loading login view with data: ' . print_r($data, true));
        $this->load->view('auth/login', $data);
    }

    public function login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        
        try {
            $user = $this->user_model->get_user_by_username($username);
            
            if ($user && $this->user_model->verify_user($username, $password)) {
                $session_data = array(
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role,
                    'logged_in' => TRUE
                );
                
                // Set session data
                $this->session->set_userdata($session_data);
                
                // Create new work session
                $this->user_model->create_work_session($user->id);
                
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid credentials');
                redirect('auth');
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred. Please try again.');
            redirect('auth');
        }
    }

    public function logout() {
        if ($this->session->userdata('logged_in')) {
            $user_id = $this->session->userdata('user_id');
            $this->user_model->end_work_session($user_id);
        }
        
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function check_session() {
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['status' => 'expired']);
        } else {
            echo json_encode(['status' => 'active']);
        }
    }
} 