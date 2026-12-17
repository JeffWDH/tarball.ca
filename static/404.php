<?php

#if (strpos($_SERVER['REQUEST_URI'], 'woods_wion_50055_wifi_plug_hacking')) {
#  header('Location: https://www.tarball.ca/posts/woods-wion-50055-wifi-plug-hacking/');
#  exit;
#}

#if (strpos($_SERVER['REQUEST_URI'], 'brocade_determining_wwpn_switch_and_port')) {
#  header('Location: https://www.tarball.ca/posts/brocade-determining-wwpn-switch-and-port/');
#  exit;
#}

#if (strpos($_SERVER['REQUEST_URI'], 'vyos_adguard_container')) {
#  header('Location: https://www.tarball.ca/posts/vyos-adguard-container/');
#  exit;
#}

#if (strpos($_SERVER['REQUEST_URI'], 'brocade_ruckus_icx_configuration_backups_over_scp')) {
#  header('Location: https://www.tarball.ca/posts/brocade-ruckus-icx-configuration-backups-over-scp/');
#  exit;
#}

#if (strpos($_SERVER['REQUEST_URI'], 'netgear_4g_cli_tools')) {
#  header('Location: https://www.tarball.ca/posts/netgear-4g-cli-tools/');
#  exit;
#}

#if (strpos($_SERVER['REQUEST_URI'], 'netgear_nighthawk_m6_pro_sms_server')) {
#  header('Location: https://www.tarball.ca/posts/netgear-nighthawk-m6-pro-sms-server/');
#  exit;
#}

#if (strpos($_SERVER['REQUEST_URI'], 'truenas_configuration_backup')) {
#  header('Location: https://www.tarball.ca/posts/truenas-configuration-backup/');
#  exit;
#}

#if (strpos($_SERVER['REQUEST_URI'], 'woods_wion_50055_wifi_plug_hacking')) {
#  header('Location: https://www.tarball.ca/posts/woods-wion-50055-wifi-plug-hacking/');
#  exit;
#}

http_response_code(404);
include('404.html');
?>
