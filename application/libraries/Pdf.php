<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

class Pdf extends TCPDF {
    public $filename = 'report.pdf';
    
    public function __construct() {
        // Initialize TCPDF with default values
        // orientation: P=portrait, L=landscape
        // unit: mm
        // format: A4
        // unicode: true
        // encoding: UTF-8
        // diskcache: false
        // pdfa: false
        parent::__construct('P', 'mm', 'A4', true, 'UTF-8', false);
        
        // Set basic document information - use only methods that definitely exist
        $this->SetAuthor('Company Dashboard');
        $this->SetTitle('Company Dashboard Report');
    }
    
    // Set paper size and orientation
    public function set_paper($paper = 'A4', $orientation = 'portrait') {
        // TCPDF uses 'P' for portrait and 'L' for landscape
        $orientation = (strtolower($orientation) == 'landscape') ? 'L' : 'P';
        
        // Disable header and footer - check if methods exist before calling
        if (method_exists($this, 'setPrintHeader')) {
            $this->setPrintHeader(false);
        } else if (method_exists($this, 'SetPrintHeader')) {
            $this->SetPrintHeader(false);
        }
        
        if (method_exists($this, 'setPrintFooter')) {
            $this->setPrintFooter(false);
        } else if (method_exists($this, 'SetPrintFooter')) {
            $this->SetPrintFooter(false);
        }
        
        try {
            // Add page with orientation and format
            $this->AddPage($orientation, $paper);
        } catch (Exception $e) {
            // Fallback to default A4 portrait if there's any issue
            $this->AddPage('P', 'A4');
            error_log('PDF generation error: ' . $e->getMessage());
        }
        
        return $this;
    }
    
    // Set HTML content
    public function html($html) {
        // Set document properties
        $this->SetTitle('Company Dashboard Report');
        $this->SetAuthor('Company Dashboard');
        
        // Only add a page if none has been added yet
        if ($this->getPage() === 0) {
            $this->AddPage();
        }
        
        // Write HTML content
        $this->writeHTML($html, true, false, true, false, '');
        
        return $this;
    }
    
    // Render the PDF
    public function render() {
        return $this->Output('', 'S');
    }
    
    // Stream the PDF to browser
    public function stream($filename = null, $options = array()) {
        if (!$filename) {
            $filename = $this->filename;
        }
        
        try {
            // Set default options
            $defaultOptions = array('Attachment' => true);
            $options = array_merge($defaultOptions, $options);
            
            // Determine output mode (D = download, I = inline)
            $attachment = ($options['Attachment']) ? 'D' : 'I';
            
            // Output the PDF
            return $this->Output($filename, $attachment);
        } catch (Exception $e) {
            // Log error and inform user
            error_log('PDF stream error: ' . $e->getMessage());
            echo 'Unable to generate PDF. Please try again later.';
            return false;
        }
    }
    
    // Load a view and convert it to PDF
    public function load_view($view, $data = array()) {
        // Get CI instance
        $ci = &get_instance();
        
        // Load view and get HTML content
        $html = $ci->load->view($view, $data, TRUE);
        
        // Use the html method to process the content
        return $this->html($html);
    }
} 