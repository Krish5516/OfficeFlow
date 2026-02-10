<?php
//============================================================+
// File name   : tcpdf.php
// Begin       : 2008-03-04
// Last Update : 2022-09-13
//
// Description : Simple PDF generation class for Company Dashboard
//
//============================================================+

/**
 * TCPDF - Simple PDF generation class
 * This is a very simplified version of TCPDF created for the purpose of this project.
 */

class TCPDF {
    protected $title = 'PDF Document';
    protected $html_content = '';
    
    /**
     * Class constructor
     */
    public function __construct() {
        // Initialize properties
    }
    
    /**
     * Set document title
     * @param string $title document title
     */
    public function SetTitle($title) {
        $this->title = $title;
    }
    
    /**
     * Add a new page
     */
    public function AddPage() {
        // This is a stub - would normally add a new page
    }
    
    /**
     * Write HTML to the document
     * @param string $html HTML content
     */
    public function writeHTML($html, $ln=true, $fill=false, $reseth=false, $cell=false, $align='') {
        $this->html_content = $html;
    }
    
    /**
     * Render the PDF
     */
    public function render() {
        // This would normally render the PDF
    }
    
    /**
     * Output the PDF as a download
     * @param string $filename the filename
     */
    public function stream($filename) {
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        
        // For demo purposes, we'll just convert HTML to a simplified PDF-like structure
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>'.$this->title.'</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 30px; }
                h1 { text-align: center; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
            </style>
        </head>
        <body>
            '.$this->html_content.'
            <p style="text-align: center; margin-top: 50px; font-size: 12px;">Generated on '.date('Y-m-d H:i:s').'</p>
        </body>
        </html>';
    }
} 