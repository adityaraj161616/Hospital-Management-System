<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax_query extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['file', 'url']);
    }

    public function index()
    {
        show_404();
    }

    // ✅ GET COUNTRY NAME
    public function get_coutry($country = null)
    {
        header('Content-Type: application/json');

        $file = FCPATH . 'files/country/names.json';

        if (!file_exists($file)) {
            echo json_encode([]);
            exit;
        }

        $country_names = json_decode(read_file($file), true);

        if ($country === null) {
            echo json_encode($country_names);
            exit;
        }

        $code = strtoupper($country);

        echo json_encode(
            isset($country_names[$code]) ? $country_names[$code] : ''
        );
        exit;
    }

    // ✅ GET CITY LIST
    public function get_city($country = '')
    {
        header('Content-Type: application/json');

        $file = FCPATH . 'files/country/capital.json';

        if (!file_exists($file)) {
            echo json_encode([]);
            exit;
        }

        $country_city = json_decode(read_file($file), true);

        echo json_encode(
            isset($country_city[$country]) ? $country_city[$country] : []
        );
        exit;
    }

    // ✅ UPLOADER VIEW
    public function uploader()
    {
        $this->load->view('uploader');
    }

    // ✅ FILE UPLOAD (SAFE)
    public function do_upload()
    {
        header('Content-Type: application/json');

        $allowed = ['png', 'jpg', 'gif', 'zip'];

        if (!isset($_FILES['upl']) || $_FILES['upl']['error'] !== 0) {
            echo json_encode(['status' => 'error']);
            exit;
        }

        $extension = strtolower(pathinfo($_FILES['upl']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {
            echo json_encode(['status' => 'error']);
            exit;
        }

        $target = FCPATH . 'uploads/' . basename($_FILES['upl']['name']);

        if (move_uploaded_file($_FILES['upl']['tmp_name'], $target)) {
            echo json_encode([
                'status' => 'success',
                'url' => base_url('uploads/' . $_FILES['upl']['name'])
            ]);
            exit;
        }

        echo json_encode(['status' => 'error']);
        exit;
    }
}
