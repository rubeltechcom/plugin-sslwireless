<?php
/**
 * SSL Wireless SMS Gateway Plugin for PHPNuxBill
 * 
 * Developed specifically for ISMS Plus SMS API.
 */

// Register the plugin menu in Settings
register_menu('SSL Wireless', true, 'sslwireless_settings', 'AFTER_SETTINGS', 'fa fa-comments', '', '', ['SuperAdmin', 'Admin']);

// Hook into the send_sms event
register_hook('send_sms', 'sslwireless_send_sms');

function sslwireless_send_sms($args) {
    global $config;
    
    // Check if plugin is enabled and properly configured
    if (empty($config['sslwireless_status']) || $config['sslwireless_status'] !== '1') {
        return;
    }
    
    $token = $config['sslwireless_api_token'];
    $sid = $config['sslwireless_sid'];
    
    if (empty($token) || empty($sid)) {
        return;
    }
    
    // Extract phone number and text
    $phone = $args[0];
    $text = $args[1];
    
    if (empty($phone) || empty($text)) {
        return;
    }

    // Clean phone number (e.g. remove spaces, +, etc)
    $phone = preg_replace('/[^0-9]/', '', $phone);

    // API Endpoint for single SMS
    $url = 'https://smsplus.sslwireless.com/api/v3/send-sms';
    
    // Generate a unique csms_id using timestamp and random string
    $csms_id = time() . bin2hex(random_bytes(4));

    // Prepare JSON payload
    $payload = [
        'api_token' => $token,
        'sid'       => $sid,
        'msisdn'    => $phone,
        'sms'       => $text,
        'csms_id'   => substr($csms_id, 0, 20) // Ensure length is under 20 as per docs
    ];

    // Send via Http class
    $response = Http::postJsonData($url, $payload);
    
    // Decode JSON to check for errors and optionally log it (optional)
    $res = json_decode($response, true);
    if ($res && isset($res['status']) && $res['status'] !== 'SUCCESS') {
        // If there is an error, we could optionally alert admin
        if(class_exists('Message')){
            Message::sendTelegram("SSL Wireless SMS Error: " . $res['error_message']);
        }
    }
    
    return $response;
}

function sslwireless_settings() {
    global $ui, $config;
    
    // Make sure access is restricted to Admins
    _admin();
    
    $admin = Admin::_info();
    $ui->assign('_admin', $admin);
    
    $ui->assign('_system_menu', 'sslwireless_settings');
    
    // Handle form submission
    if (isset($_POST['save_settings'])) {
        $api_token = _post('sslwireless_api_token');
        $sid = _post('sslwireless_sid');
        $status = _post('sslwireless_status');
        
        if (empty($api_token) || empty($sid)) {
            r2(U . 'plugin/sslwireless_settings', 'e', 'API Token and Sender ID cannot be empty.');
        }
        
        // Save to tbl_appconfig
        $configs = [
            'sslwireless_api_token' => $api_token,
            'sslwireless_sid' => $sid,
            'sslwireless_status' => $status
        ];
        
        foreach ($configs as $key => $value) {
            $d = ORM::for_table('tbl_appconfig')->where('setting', $key)->find_one();
            if ($d) {
                $d->value = $value;
                $d->save();
            } else {
                $d = ORM::for_table('tbl_appconfig')->create();
                $d->setting = $key;
                $d->value = $value;
                $d->save();
            }
        }
        
        r2(U . 'plugin/sslwireless_settings', 's', 'Settings Saved Successfully');
    }
    
    // Set variables for template
    $ui->assign('_title', 'SSL Wireless SMS Gateway');
    
    // Load config values into template
    $ui->assign('sslwireless_api_token', isset($config['sslwireless_api_token']) ? $config['sslwireless_api_token'] : '');
    $ui->assign('sslwireless_sid', isset($config['sslwireless_sid']) ? $config['sslwireless_sid'] : '');
    $ui->assign('sslwireless_status', isset($config['sslwireless_status']) ? $config['sslwireless_status'] : '0');
    
    // Display template
    $ui->display('file:' . __DIR__ . '/ui/sslwireless.tpl');
}
