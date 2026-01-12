<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| FORM GROUP HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('rs_form_group')) {
    function rs_form_group($data = array(), $input = '')
    {
        static $form_group_id = 0;
        $form_group_id++;
        ?>
        <div id="<?php echo 'from_group_'.$form_group_id; ?>"
             class="<?php echo isset($data['group_class']) ? $data['group_class'] : 'form-group'; ?>
             <?php echo !empty($data['media']) ? 'media_upload' : ''; ?>">

            <label class="<?php echo isset($data['label_class']) ? $data['label_class'] : 'control-label col-md-3 col-sm-3 col-xs-12'; ?>"
                   for="<?php echo isset($data['id']) ? $data['id'] : ''; ?>">
                <?php echo isset($data['label']) ? $data['label'] : ''; ?>
                <?php if (!empty($data['required'])) echo '<span class="required">*</span>'; ?>
            </label>

            <div class="<?php echo isset($data['input_class']) ? $data['input_class'] : 'col-md-6 col-sm-6 col-xs-12'; ?>">
                <?php echo $input; ?>

                <?php if (!empty($data['media'])): ?>
                    <span class="input-group-btn">
                        <button class="btn btn-default dialog_open"
                                data-title="Media Library"
                                data-url="<?php echo base_url('ajax_query/uploader'); ?>"
                                type="button">
                            <span class="glyphicon glyphicon-cloud-upload"></span> Select
                        </button>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}

/*
|--------------------------------------------------------------------------
| COUNTRY HELPER (FIXED – NO HTTP CALLS)
|--------------------------------------------------------------------------
*/
if (!function_exists('get_country')) {
    function get_country($code = null)
    {
        $file = FCPATH . 'files/country/names.json';

        if (!file_exists($file)) {
            return '';
        }

        $countries = json_decode(file_get_contents($file), true);

        if ($code === null) {
            return $countries;
        }

        $code = strtoupper($code);
        return isset($countries[$code]) ? $countries[$code] : '';
    }
}

/*
|--------------------------------------------------------------------------
| DAYS HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('get_days')) {
    function get_days()
    {
        return array(
            "Sunday"    => "Sunday",
            "Monday"    => "Monday",
            "Tuesday"   => "Tuesday",
            "Wednesday" => "Wednesday",
            "Thursday"  => "Thursday",
            "Friday"    => "Friday",
            "Saturday"  => "Saturday"
        );
    }
}

/*
|--------------------------------------------------------------------------
| DEPARTMENT HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('get_department')) {
    function get_department($data = array())
    {
        $CI =& get_instance();
        $CI->load->model('Department_model');
        return $CI->Department_model->Get($data);
    }
}

/*
|--------------------------------------------------------------------------
| DOCTOR SCHEDULE HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('get_schedule')) {
    function get_schedule($data = array())
    {
        $CI =& get_instance();
        $CI->load->model('Hospital_model');
        $CI->Hospital_model->set_table('doctors_schedule');
        return $CI->Hospital_model->Get_Data($data);
    }
}

/*
|--------------------------------------------------------------------------
| DOCTORS HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('get_doctors')) {
    function get_doctors($data = array())
    {
        $CI =& get_instance();
        $CI->load->model('Hospital_model');
        $CI->Hospital_model->set_table('doctor');
        return $CI->Hospital_model->Get_Data($data);
    }
}

/*
|--------------------------------------------------------------------------
| USERS HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('get_users')) {
    function get_users($data = array())
    {
        $CI =& get_instance();
        $CI->load->model('Hospital_model');
        $CI->Hospital_model->set_table('user');
        return $CI->Hospital_model->Get_Data($data);
    }
}

/*
|--------------------------------------------------------------------------
| LOGIN CHECK HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('is_login')) {
    function is_login()
    {
        $CI =& get_instance();
        $CI->load->library('session');
        return (!empty($CI->session->userdata('is_login')));
    }
}

/*
|--------------------------------------------------------------------------
| ROLE ACCESS HELPER
|--------------------------------------------------------------------------
*/
if (!function_exists('only_access')) {
    function only_access($roles = array())
    {
        $CI =& get_instance();
        $CI->load->library('session');

        $user = $CI->session->userdata('login_user');
        $role = isset($user['role']) ? $user['role'] : null;

        if (!in_array($role, $roles)) {
            redirect(base_url());
        }
    }
}
