<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->library('session');
        $this->load->helper('url');
        
        // Only admin can access this controller
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('dashboard');
        }
    }

    public function index() {
        // Check if the user is an admin
        if ($this->session->userdata('role') !== 'admin') {
            redirect('dashboard');
        }

        $data['title'] = 'Work Sessions Report';
        
        // Get filter parameters
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        $employee_id = $this->input->get('employee_id');
        
        // Set default date range to current month if not specified
        if (!$start_date) {
            $start_date = date('Y-m-01'); // First day of current month
        }
        if (!$end_date) {
            $end_date = date('Y-m-t'); // Last day of current month
        }
        
        // Store filter values in view data
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['employee_id'] = $employee_id;
        
        // Load models
        $this->load->model('user_model');
        
        // Load pagination library
        $this->load->library('pagination');
        
        // Count total sessions with filters
        $total_sessions = $this->user_model->count_all_sessions_with_filters($start_date, $end_date, $employee_id);
        
        // Pagination configuration
        $config['base_url'] = site_url('reports');
        $config['total_rows'] = $total_sessions;
        $config['per_page'] = 10;
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        
        // Pagination styling
        $config['full_tag_open'] = '<nav aria-label="Reports pagination"><ul class="pagination justify-content-center">';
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
        
        // Get sessions with pagination
        $data['sessions'] = $this->user_model->get_all_sessions_paginated($start_date, $end_date, $employee_id, $config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        
        // Get employees for filter dropdown
        $data['employees'] = $this->user_model->get_all_employees();
        
        // Load views
        $this->load->view('templates/header', $data);
        $this->load->view('reports/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function export() {
        $start_date = $this->input->get('start_date') ?: date('Y-m-01');
        $end_date = $this->input->get('end_date') ?: date('Y-m-t');
        $format = $this->input->get('format');
        $employee_id = $this->input->get('employee_id');
        
        $sessions = $this->user_model->get_all_sessions($start_date, $end_date);
        
        // Filter by employee if specified
        if ($employee_id) {
            $sessions = array_filter($sessions, function($session) use ($employee_id) {
                return $session->user_id == $employee_id;
            });
            // Reindex array after filtering
            $sessions = array_values($sessions);
        }
        
        if ($format === 'csv') {
            $this->export_csv($sessions);
        } else if ($format === 'pdf') {
            $this->export_pdf($sessions);
        } else {
            redirect('reports');
        }
    }
    
    private function export_csv($sessions) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="work_sessions_report.csv"');
        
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
            
            fputcsv($output, [
                $session->full_name,
                $session->start_time ?? 'N/A',
                $session->end_time ?? 'N/A',
                $duration,
                $session->status
            ]);
        }
        
        fclose($output);
    }
    
    private function export_pdf($sessions) {
        // Load PDF library
        $this->load->library('pdf');
        
        // Set filename
        $this->pdf->filename = "work_sessions_report_" . date('Y-m-d') . ".pdf";
        
        try {
            // Set paper size and orientation
            $this->pdf->set_paper('A4', 'landscape');
            
            // Generate PDF from view
            $this->pdf->load_view('reports/work_report', ['sessions' => $sessions]);
            
            // Output PDF to browser for download
            $this->pdf->stream();
        } catch (Exception $e) {
            // Log error
            error_log('PDF export error: ' . $e->getMessage());
            
            // Show friendly error message
            echo '<div style="color:red;margin:20px;padding:20px;border:1px solid red;">';
            echo '<h2>PDF Generation Error</h2>';
            echo '<p>Sorry, there was a problem generating the PDF report. Please try again later.</p>';
            echo '</div>';
        }
    }
} 