<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'file']);
        
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index() {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Profile Settings';
        $data['user'] = $this->user_model->get_user_by_id($user_id);
        
        $this->load->view('templates/header', $data);
        $this->load->view('profile/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function update() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('address', 'Address', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('profile');
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $data = array(
            'full_name' => $this->input->post('full_name'),
            'email' => $this->input->post('email'),
            'address' => $this->input->post('address')
        );
        
        // Handle password update if provided
        $password = $this->input->post('password');
        if (!empty($password)) {
            $confirm_password = $this->input->post('confirm_password');
            if ($password !== $confirm_password) {
                $this->session->set_flashdata('error', 'Password and Confirm Password do not match.');
                redirect('profile');
                return;
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        // Handle profile image upload
        if (!empty($_FILES['profile_image']['name'])) {
            // Configure upload settings
            $config['upload_path'] = './uploads/profile_images/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 2048; // 2MB max
            $config['encrypt_name'] = TRUE;
            
            // Create directory if it doesn't exist
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }
            
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('profile_image')) {
                $upload_data = $this->upload->data();
                $data['profile_image'] = $upload_data['file_name'];
                
                // Delete old image if it exists
                $old_image = $this->user_model->get_profile_image($user_id);
                if ($old_image && file_exists('./uploads/profile_images/' . $old_image)) {
                    unlink('./uploads/profile_images/' . $old_image);
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('profile');
                return;
            }
        }
        
        // Update user data
        if ($this->user_model->update_user($user_id, $data)) {
            $this->session->set_flashdata('success', 'Profile updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update profile.');
        }
        
        redirect('profile');
    }
} 