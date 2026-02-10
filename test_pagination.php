<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Initialize CodeIgniter for testing
$system_path = 'system';
$application_folder = 'application';

// Set the current directory correctly for CLI requests
if (defined('STDIN')) {
    chdir(dirname(__FILE__));
}

// The path to the "system" directory
$system_path = rtrim($system_path, '/') . '/';

// The path to the "application" directory
$application_folder = rtrim($application_folder, '/') . '/';

// Path to the system directory
define('BASEPATH', str_replace('\\', '/', $system_path));

// Path to the front controller (this file)
define('FCPATH', dirname(__FILE__) . '/');

// Path to the application directory
define('APPPATH', $application_folder);

// Load the CodeIgniter bootstrap file
require_once BASEPATH . 'core/CodeIgniter.php';

// Create CI instance
$CI =& get_instance();

// Load models
$CI->load->model('Session_model');

// Test pagination
echo "Testing Session pagination\n";
echo "=========================\n\n";

// Get sessions with pagination
$sessions_page1 = $CI->Session_model->get_sessions_with_employee_info_paginated(5, 0); // page 1, limit 5
$sessions_page2 = $CI->Session_model->get_sessions_with_employee_info_paginated(5, 5); // page 2, limit 5

// Output results
echo "Page 1 (5 items):\n";
foreach ($sessions_page1 as $session) {
    echo "Session ID: {$session->id}, Employee: {$session->employee_name}, Status: {$session->status}\n";
}

echo "\nPage 2 (5 items):\n";
foreach ($sessions_page2 as $session) {
    echo "Session ID: {$session->id}, Employee: {$session->employee_name}, Status: {$session->status}\n";
}

echo "\nTest completed successfully.\n"; 