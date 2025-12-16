<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StaticPages extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load any necessary helpers or models if required
    }

    public function contentManagement()
    {
        $data['request_url'] = 'service/content-management';
        $data['meta_title'] = "Mediamatic | Digital Solutions & Media Services " . date('Y');
        $data['meta_description'] = "Mediamatic is a creative digital solutions company offering web development, media services, branding, and marketing support. Delivering innovative ideas to grow your business.";
        $data['meta_keywords'] = "Mediamatic, digital solutions, web development, branding, marketing, media services, creative agency, IT solutions";

        $this->load->view('content-management', $data);
    }
}
