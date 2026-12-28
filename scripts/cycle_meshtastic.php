<?php
chdir(dirname(__FILE__) . '/../');
include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");
set_time_limit(0);
// connecting to database
$db = new mysql(DB_HOST, '', DB_USER, DB_PASSWORD, DB_NAME);
include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");
$ctl = new control_modules();

$meshtastic_lang = defined('SETTINGS_SITE_LANGUAGE') ? strtolower((string)SETTINGS_SITE_LANGUAGE) : '';
if ($meshtastic_lang === 'ua') {
    $meshtastic_lang = 'uk';
}
if ($meshtastic_lang !== '' && file_exists(ROOT . 'languages/meshtastic_' . $meshtastic_lang . '.php')) {
    include_once(ROOT . 'languages/meshtastic_' . $meshtastic_lang . '.php');
}
if (file_exists(ROOT . 'languages/meshtastic_default.php')) {
    include_once(ROOT . 'languages/meshtastic_default.php');
}
function meshtastic_text($key, $default)
{
    $name = 'LANG_' . $key;
    return defined($name) ? constant($name) : $default;
}

if (!file_exists(ROOT . "3rdparty/phpmqtt/phpMQTT.php")) {
    DebMes(meshtastic_text('MESHTASTIC_LOG_MQTT_LIB_MISSING', 'MQTT library not found. Please make sure you have MQTT module installed.'), 'meshtastic');
    exit;
}

include_once(ROOT . "3rdparty/phpmqtt/phpMQTT.php");
include_once(DIR_MODULES . 'meshtastic/meshtastic.class.php');


echo date("H:i:s") . " " . meshtastic_text('MESHTASTIC_LOG_CYCLE_START', 'running') . " " . basename(__FILE__) . PHP_EOL;

$meshtastic_module = new meshtastic();

while (1) {


    $meshtastic_module->getConfig();

    $host = $meshtastic_module->config['MQTT_HOST'];
    if (!$host) $host = 'localhost';

    if ($meshtastic_module->config['MQTT_PORT']) {
        $port = $meshtastic_module->config['MQTT_PORT'];
    } else {
        $port = 1883;
    }

    $username = $meshtastic_module->config['MQTT_USERNAME'];
    $password = $meshtastic_module->config['MQTT_PASSWORD'];

    if ($meshtastic_module->config['BASE_TOPIC']) {
        $query = $meshtastic_module->config['BASE_TOPIC'] . '/#';
        $query = str_replace('//', '/', $query);
    } else {
        $query = 'msh/#';
    }

    $client_name = "MJD_Receiver_" . time();
    $subscribed_topics = array();
    $mqtt_client = new Bluerhinos\phpMQTT($host, $port, $client_name);

    if ($meshtastic_module->config['MQTT_AUTH']) {
        DebMes(sprintf(meshtastic_text('MESHTASTIC_LOG_CONNECTING_AUTH', 'Connecting to %s:%s with username/password'), $host, $port), 'meshtastic');
        $connect = $mqtt_client->connect(true, NULL, $username, $password);
    } else {
        DebMes(sprintf(meshtastic_text('MESHTASTIC_LOG_CONNECTING', 'Connecting to %s:%s'), $host, $port), 'meshtastic');
        $connect = $mqtt_client->connect();
    }
    if (!$connect) {
        DebMes(meshtastic_text('MESHTASTIC_LOG_CONNECT_FAILED', 'MQTT connection failed'), 'meshtastic');
    } else {
        DebMes(meshtastic_text('MESHTASTIC_LOG_CONNECTED', 'MQTT connected OK'), 'meshtastic');
        $latest_check = 0;
        $checkEvery = 5; // poll every 5 seconds
        $query_list = explode(',', $query);
        $total = count($query_list);
        DebMes(sprintf(meshtastic_text('MESHTASTIC_LOG_TOPICS_TO_WATCH', 'Topics to watch: %s (Total: %s)'), $query, $total), 'meshtastic');
        echo date('H:i:s') . " " . sprintf(meshtastic_text('MESHTASTIC_LOG_TOPICS_TO_WATCH', 'Topics to watch: %s (Total: %s)'), $query, $total) . "\n";
        $topics = array();
        for ($i = 0; $i < $total; $i++) {
            $path = trim($query_list[$i]);
            echo date('H:i:s') . " " . sprintf(meshtastic_text('MESHTASTIC_LOG_PATH', 'Path: %s'), $path) . "\n";
            $topics[$path] = array("qos" => 0, "function" => "proc_meshtastic_msg");
        }
        foreach ($topics as $k => $v) {
            echo date('H:i:s') . " " . sprintf(meshtastic_text('MESHTASTIC_LOG_SUBSCRIBING', 'Subscribing to: %s'), $k) . "  \n";
            DebMes(sprintf(meshtastic_text('MESHTASTIC_LOG_SUBSCRIBING', 'Subscribing to: %s'), $k), 'meshtastic');
            $rec = array($k => $v);
            $mqtt_client->subscribe($rec, 0);
        }

        $previousMillis = 0;
        $check_subscriptions = 0;

        echo date('H:i:s') . " " . meshtastic_text('MESHTASTIC_LOG_ENTER_LOOP', 'Entering processing loop') . "\n";
        while ($mqtt_client->proc()) {

            $queue = checkOperationsQueue('meshtastic_queue');
            foreach ($queue as $mqtt_data) {
                $topic = $mqtt_data['DATANAME'];
                $data_value = $mqtt_data['DATAVALUE'];
                if ($topic != '' && $data_value != '') {
                    echo sprintf(meshtastic_text('MESHTASTIC_LOG_PUBLISHING', 'Publishing to %s : %s'), $topic, $data_value) . "\n";
                    $result = $mqtt_client->publish($topic, $data_value);
                    if (!is_null($result) && !$result) {
                        DebMes(sprintf(meshtastic_text('MESHTASTIC_LOG_QUEUE_ERROR', "Error writing from queue '%s' to %s"), $data_value, $topic), 'meshtatstic_error');
                    }
                }
            }

            $currentMillis = round(microtime(true) * 10000);
            if ($currentMillis - $previousMillis > 10000) {
                $previousMillis = $currentMillis;
                setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
                if (file_exists('./reboot') || isset($_GET['onetime'])) {
                    DebMes(meshtastic_text('MESHTASTIC_LOG_RESTART', 'Restart command received.'), 'meshtastic');
                    $mqtt_client->close();
                    $db->Disconnect();
                    exit;
                }
            }
        }
    }

    sleep(10);
}

$mqtt_client->close();
DebMes(sprintf(meshtastic_text('MESHTASTIC_LOG_CYCLE_CLOSED', 'Unexpected close of cycle: %s'), basename(__FILE__)));

function proc_meshtastic_msg($topic, $msg)
{
    //echo date('H:i:s') . " procmsg: $topic: $msg\n";
    global $meshtastic_module;
    global $latest_msg;

    $new_msg = time() . ' ' . $topic . ': ' . $msg;
    if ($latest_msg == $new_msg) return;

    if (function_exists('callAPI')) {
        callAPI('/api/module/meshtastic', 'POST', array('topic' => $topic, 'msg' => $msg));
    } else {
        $meshtastic_module->api(array('topic' => $topic, 'msg' => $msg));
    }
}
