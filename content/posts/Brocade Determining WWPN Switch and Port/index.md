---
build:
  list: true
title: "Locating a WWPN on a Brocade SAN fabric"
date: 2022-03-29
draft: false
categories: ["IT", "SAN"]
description: "Using the Brocade CLI to determine which fabric switch and port a WWPN is connected to."
summary: "Using the Brocade CLI to determine which fabric switch and port a WWPN is connected to."
comments: true
codeLineNumbers: true
sitemap:
  changefreq: "weekly"
---
Determining which switch port a WWPN is connected to is easy on a Brocade fabric when there is only one switch. Using the nodefind CLI command you can run "nodefind WWPN" and it will tell you which port index the WWPN is located on. In this example, line 2 of the nodefind output shows the node is located locally on the switch you ran the command from. 

{{< highlight plaintext "hl_lines=1 2 8" >}}
switch:user> nodefind 20:00:00:e0:8b:01:ce:d3
Local:
    Type   Pid      COS   PortName                NodeName
    NL     430eef;  3;20:00:00:e0:8b:01:ce:d3;20:00:00:e0:8b:01:ce:d3;
          Fabric Port Name: 20:0e:00:60:69:51:0b:ba
          Permanent Port Name: 20:00:00:e0:8b:01:ce:d3
          Device type: Physical Target
          Port Index: 14
          Share Area: No
          Device Shared in Other AD: No
          Aliases:
{{< / highlight >}}

Things get a little more complicated when you have multiple switches in a fabric. The nodefind command doesn't tell you in an obvious way which switch the WWPN is on. It does tell you whether the node is local or remote and information you can use to locate it. 

In the below example, look at line 4 of the nodefind output. Under the Pid section it shows "430eef". Keep note of the first two characters (43) and then run the "fabricshow" command.

{{< highlight plaintext "hl_lines=1 2 4 8 19" >}}
switch:user> nodefind 20:00:00:e0:8b:01:ce:d3
Remote:
    Type   Pid      COS   PortName                NodeName
    NL     430eef;  3;20:00:00:e0:8b:01:ce:d3;20:00:00:e0:8b:01:ce:d3;
          Fabric Port Name: 20:0e:00:60:69:51:0b:ba
          Permanent Port Name: 20:00:00:e0:8b:01:ce:d3
          Device type: Physical Target
          Port Index: 14
          Share Area: No
          Device Shared in Other AD: No
          Aliases:

switch:admin> fabricshow
Switch ID  Worldwide Name          Enet IP Addr  FC IP Addr Name
----------------------------------------------------------------------
64: fffc40 10:00:00:60:69:00:06:56 192.168.64.50 0.0.0.0    "SWA1"
65: fffc41 10:00:00:60:69:00:02:0b 192.168.64.51 0.0.0.0    "SWA2"
66: fffc42 10:00:00:60:69:00:05:91 192.168.64.52 0.0.0.0    "SWA3"
67: fffc43 10:00:00:60:69:10:60:1f 192.168.64.53 0.0.0.0    "SWA4"

The Fabric has 4 switches
Fabric Name: Fabric_A
{{< / highlight >}}

If you look at the fabricshow output (line 19) you will see "67: fffc43" under Switch ID. The last two characters are what's important here (43). Look familiar? This is the domain ID of the switch and you can use this along with the nodefind output to determine where the WWPN is located.

In this case the WWPN 20:00:00:e0:8b:01:ce:d3 is located on port index 14 on the switch SWA4.
