<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load any necessary helpers or models if required
    }

    public function index()
    {
        $data['request_url'] = 'contact';
        $data['meta_title'] = "Contact Us | St. Joseph's Academy of Nursing Meghalaya";
        $data['meta_description'] = "Get in touch with St. Joseph's Academy of Nursing. Located in Meghalaya, we offer B.Sc Nursing and GNM programs. Reach us via email, phone, or visit our campus.";
        $data['meta_keywords'] = "Contact St. Joseph's Nursing College, Meghalaya nursing college contact, nursing admissions enquiry";
        if (isset($_GET['form'])) {
            $data['navigate_to_form'] = true;
        }
        $this->load->view('contact', $data);
    }

    public function sendEmail()
    {
        $postData = $this->input->post();
        $this->load->library('email');

        $this->email->from('dynomizz@gmail.com', 'Dynomiz');
        // $this->email->to($postData['email']);
        // $this->email->to('aswinsharon.ash@gmail.com');
        $this->email->to('stjosephsmeghalaya@gmail.com');
        if ($postData['type'] == 'apply_now') {
            $this->email->subject("Apply Now Form Submission from " . $postData['full_name']);
            $template = $this->load->view('email/apply_now_form', $postData, true);
        } else {
            $this->email->subject("New Join Us Form Submission from " . $postData['full_name']);
            $template = $this->load->view('email/joinus_form', $postData, true);
        }
        $this->email->message($template);

        if ($this->email->send()) {
            $rtnVal = array(
                "success" => 1,
                "message" => 'Email sent successfully!'
            );

            // echo 'Email sent successfully!';
        } else {
            $rtnVal = array(
                "success" => 0,
                "message" => 'Please contact administrator!'
            );
            //echo $this->email->print_debugger();
        }
        echo json_encode($rtnVal);
    }
}
