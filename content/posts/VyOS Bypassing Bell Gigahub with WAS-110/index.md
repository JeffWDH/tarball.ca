---
build:
  list: true
title: "Bypassing the Bell Gigahub using a WAS-110 ONT and VyOS 1.5"
date: 2024-10-17
draft: false
categories: ["IT", "Networking", "Vyos"]
description: "How to configure VyOS to access Bell Internet and TV using a WAS-110 ONT."
summary: "How to configure VyOS to access Bell Internet and TV using a WAS-110 ONT."
comments: true
toc: true
codeLineNumbers: false
sitemap:
  changefreq: "weekly"
---
## Update Spring 2025
Bell has made changes and the WAN IPTV VLAN, TV STB VLAN, IGMP proxy, policy routing and associated NAT/firewall rules are no longer required if you have a VIP7802 / Android TV box. In my case, the TV box works when connected to the LAN network now.

This may not be the case if you have an older non Android TV box.

## Context
The Bell provided Gigahub allows power users to use PPPoE passthrough to use their own routers, however it can restrict throughput and introduce latency while doing so. Some users may wish to bypass the Gigahub completely using third party devices. One such compatible device is the WAS-110 which has a well supported community firmware.

You can find details about the WAS-110 and where to buy one here:  
https://pon.wiki/xgs-pon/ont/bfw-solutions/was-110/   

## Prerequisites
To follow this guide you should have already procured a WAS-110 and installed the 8311 community firmware.

Details how to configure the WAS-110 are available here:  
https://pon.wiki/guides/masquerade-as-the-bce-inc-giga-hub-on-xgs-pon-with-the-bfw-solutions-was-110/

You should also have a basic understanding of how to use and configure VyOS.

## Tested VyOS Version
At the time of writing, I was using VyOS 1.5-rolling-202408210022. If you are using rolling releases, things can and do break, so your mileage may vary...

## VyOS Configuration
### Firewall
The configuration below is for a basic firewall that blocks incoming traffic from the WAN and allows all outbound from LAN devices. 
```
# Groups
set firewall group network-group BellTV_Subnet network '192.168.36.0/24'
set firewall group network-group LAN_Subnet network '192.168.0.0/24'

# Forward
set firewall ipv4 forward filter default-action 'drop'
set firewall ipv4 forward filter default-log
set firewall ipv4 forward filter rule 10 action 'drop'
set firewall ipv4 forward filter rule 10 description 'Drop invalid'
set firewall ipv4 forward filter rule 10 state 'invalid'
set firewall ipv4 forward filter rule 20 action 'accept'
set firewall ipv4 forward filter rule 20 description 'Allow established and related'
set firewall ipv4 forward filter rule 20 state 'established'
set firewall ipv4 forward filter rule 20 state 'related'
set firewall ipv4 forward filter rule 30 action 'jump'
set firewall ipv4 forward filter rule 30 inbound-interface name 'pppoe0'
set firewall ipv4 forward filter rule 30 jump-target 'WAN-FORWARD-IPV4'
set firewall ipv4 forward filter rule 40 action 'jump'
set firewall ipv4 forward filter rule 40 inbound-interface name 'eth1'
set firewall ipv4 forward filter rule 40 jump-target 'LAN-FORWARD-IPV4'
set firewall ipv4 forward filter rule 50 action 'jump'
set firewall ipv4 forward filter rule 50 inbound-interface name 'eth1.36'
set firewall ipv4 forward filter rule 50 jump-target 'BELLTV-FORWARD-IPV4'
set firewall ipv4 forward filter rule 60 action 'jump'
set firewall ipv4 forward filter rule 60 inbound-interface name 'eth0.36'
set firewall ipv4 forward filter rule 60 jump-target 'BELLTV-FORWARD-IPV4'
set firewall ipv4 name BELLTV-FORWARD-IPV4 default-action 'drop'
set firewall ipv4 name BELLTV-FORWARD-IPV4 rule 10 action 'accept'
set firewall ipv4 name BELLTV-FORWARD-IPV4 rule 10 description 'Allow access to all except LAN'
set firewall ipv4 name BELLTV-FORWARD-IPV4 rule 10 destination group network-group '!LAN_Subnet'
set firewall ipv4 name BELLTV-FORWARD-IPV4 rule 10 inbound-interface name 'eth1.36'
set firewall ipv4 name BELLTV-FORWARD-IPV4 rule 20 action 'accept'
set firewall ipv4 name BELLTV-FORWARD-IPV4 rule 20 description 'Allow multicast'
set firewall ipv4 name BELLTV-FORWARD-IPV4 rule 20 destination address '224.0.0.0/4'
set firewall ipv4 name LAN-FORWARD-IPV4 default-action 'accept'
set firewall ipv4 name WAN-FORWARD-IPV4 default-action 'drop'
set firewall ipv4 name WAN-FORWARD-IPV4 default-log
set firewall ipv6 forward filter default-action 'drop'
set firewall ipv6 forward filter default-log

# Input
set firewall ipv4 input filter default-action 'drop'
set firewall ipv4 input filter default-log
set firewall ipv4 input filter rule 10 action 'accept'
set firewall ipv4 input filter rule 10 description 'Allow established and related'
set firewall ipv4 input filter rule 10 state 'established'
set firewall ipv4 input filter rule 10 state 'related'
set firewall ipv4 input filter rule 20 action 'jump'
set firewall ipv4 input filter rule 20 inbound-interface group 'WAN_Interfaces'
set firewall ipv4 input filter rule 20 jump-target 'WAN-INPUT-IPV4'
set firewall ipv4 input filter rule 30 action 'jump'
set firewall ipv4 input filter rule 30 inbound-interface name 'eth1'
set firewall ipv4 input filter rule 30 jump-target 'LAN-INPUT-IPV4'
set firewall ipv4 input filter rule 40 action 'jump'
set firewall ipv4 input filter rule 40 inbound-interface name 'eth1.36'
set firewall ipv4 input filter rule 40 jump-target 'BELLTV-INPUT-IPV4'
set firewall ipv4 input filter rule 50 action 'jump'
set firewall ipv4 input filter rule 50 inbound-interface name 'eth0.36'
set firewall ipv4 input filter rule 50 jump-target 'BELLTV-INPUT-IPV4'
set firewall ipv4 name BELLTV-INPUT-IPV4 default-action 'drop'
set firewall ipv4 name BELLTV-INPUT-IPV4 rule 10 action 'accept'
set firewall ipv4 name BELLTV-INPUT-IPV4 rule 10 description 'Allow multicast'
set firewall ipv4 name BELLTV-INPUT-IPV4 rule 10 destination address '224.0.0.0/4'
set firewall ipv4 name LAN-INPUT-IPV4 default-action 'accept'
set firewall ipv4 name WAN-INPUT-IPV4 default-action 'drop'
set firewall ipv4 name WAN-INPUT-IPV4 rule 10 action 'accept'
set firewall ipv4 name WAN-INPUT-IPV4 rule 10 description 'ICMP'
set firewall ipv4 name WAN-INPUT-IPV4 rule 10 protocol 'icmp'
set firewall ipv6 input filter default-action 'drop'
set firewall ipv6 input filter default-log

# Output
set firewall ipv4 output filter default-action 'accept'
set firewall ipv6 output filter default-drop
set firewall ipv6 output filter default-log
```

### Interfaces
Five interfaces are created:
- The physical WAN interface. This is the port the WAS-110 is plugged into. Bell supports baby jumbo frames so the MTU is set to 1508. An IP in the 192.168.11.0/24 range is also assigned for management of the WAS-110. 
- The WAN IPTV VLAN interface (VLAN36). The default route distance is set to 255 to avoid Internet traffic trying to get routed there as it wouldn't get anywhere. 
- The LAN interface. 
- The TV STB VLAN interface (VLAN36) attached to the LAN interface for Bell TV set top boxes.
- The PPPoE WAN interface (1500 MTU)
```
# Physical WAN interface / ONT management
set interfaces ethernet eth0 address '192.168.11.10/24'
set interfaces ethernet eth0 description 'WAN - Bell Physical Interface / ONT Management'
set interfaces ethernet eth0 disable-flow-control
set interfaces ethernet eth0 hw-id 'xx:xx:xx:xx:xx:xx
set interfaces ethernet eth0 mtu '1508'

# WAN IPTV VLAN
set interfaces ethernet eth0 vif 36 address 'dhcp'
set interfaces ethernet eth0 vif 36 description 'WAN - Bell IPTV'
set interfaces ethernet eth0 vif 36 dhcp-options default-route-distance '255'

# LAN
set interfaces ethernet eth1 address '192.168.0.1/24'
set interfaces ethernet eth1 description 'LAN'
set interfaces ethernet eth1 hw-id 'xx:xx:xx:xx:xx:xx

# TV STB VLAN
set interfaces ethernet eth1 vif 36 address '192.168.36.1/24'
set interfaces ethernet eth1 vif 36 description 'WAN - Bell TV STB VLAN'

# PPPoE interface
set interfaces pppoe pppoe0 authentication password 'xyz'
set interfaces pppoe pppoe0 authentication username 'xyz'
set interfaces pppoe pppoe0 description 'Bell'
set interfaces pppoe pppoe0 mtu '1500'
set interfaces pppoe pppoe0 source-interface 'eth0'
```

### Source NAT
There are four source NAT rules:
- One to allow management of the WAS-110 from the LAN
- One to allow LAN devices access to the Internet via the PPPoE interface
- One to allow TV STB VLAN devices access to the Internet via the PPPoE interface
- One to allow TV STB VLAN devices access to 10.0.0.0/8 via the WAN IPTV VLAN
```
set nat source rule 10 description 'Bell ONT Management'
set nat source rule 10 destination address '192.168.11.1'
set nat source rule 10 translation address 'masquerade'

set nat source rule 20 description 'SNAT - LAN'
set nat source rule 20 outbound-interface name 'pppoe0'
set nat source rule 20 source group network-group 'LAN_Subnet'
set nat source rule 20 translation address 'masquerade'

set nat source rule 30 description 'SNAT - Bell TV - Internet'
set nat source rule 30 destination address '!10.0.0.0/8'
set nat source rule 30 outbound-interface name 'pppoe0'
set nat source rule 30 source group network-group 'BellTV_Subnet'
set nat source rule 30 translation address 'masquerade'

set nat source rule 40 description 'SNAT - Bell TV - IPTV'
set nat source rule 40 destination address '10.0.0.0/8'
set nat source rule 40 outbound-interface name 'eth0.36'
set nat source rule 40 source group network-group 'BellTV_Subnet'
set nat source rule 40 translation address 'masquerade'
```

### Policy Routing
The Bell TV set top boxes need to access servers on various 10.0.0.0/8 networks. We can use policy routing to force that traffic out the WAN IPTV VLAN interface.
```
set policy route BELLTV interface 'eth1.36'
set policy route BELLTV rule 1 destination address '10.0.0.0/8'
set policy route BELLTV rule 1 set table '36'
set protocols static table 36 description 'BELLTV'
set protocols static table 36 route 10.0.0.0/8 interface eth0.36
```

### IGMP Proxy
The IGMP proxy is needed to proxy multicast traffic required for the Bell TV boxes to the TV STB VLAN.

Sometimes this proxy can get stuck and you need to issue the "restart igmp-proxy" operational mode command in the VyOS CLI. 
```
set protocols igmp-proxy interface eth0.36 alt-subnet '10.0.0.0/8'
set protocols igmp-proxy interface eth0.36 role 'upstream'
set protocols igmp-proxy interface eth1.36 role 'downstream'
```

### DHCP Servers
Nothing special here, just two DHCP servers, one for the LAN and one for the TV STB VLAN. 
```
set service dhcp-server shared-network-name LAN authoritative
set service dhcp-server shared-network-name LAN option domain-name 'LAN.local'
set service dhcp-server shared-network-name LAN subnet 192.168.0.0/24 option default-router '192.168.0.1'
set service dhcp-server shared-network-name LAN subnet 192.168.0.0/24 option domain-name 'LAN.local'
set service dhcp-server shared-network-name LAN subnet 192.168.0.0/24 option name-server '1.1.1.1'
set service dhcp-server shared-network-name LAN subnet 192.168.0.0/24 option name-server '1.0.0.1
set service dhcp-server shared-network-name LAN subnet 192.168.0.0/24 range 0 start '192.168.0.100'
set service dhcp-server shared-network-name LAN subnet 192.168.0.0/24 range 0 stop '192.168.0.199'
set service dhcp-server shared-network-name LAN subnet 192.168.0.0/24 subnet-id '1'

set service dhcp-server shared-network-name BellTV authoritative
set service dhcp-server shared-network-name BellTV option domain-name 'TV.local'
set service dhcp-server shared-network-name BellTV subnet 192.168.36.0/24 option default-router '192.168.36.1'
set service dhcp-server shared-network-name BellTV subnet 192.168.36.0/24 option domain-name 'TV.local'
set service dhcp-server shared-network-name BellTV subnet 192.168.36.0/24 option name-server '67.69.235.1'
set service dhcp-server shared-network-name BellTV subnet 192.168.36.0/24 option name-server '207.164.234.193'
set service dhcp-server shared-network-name BellTV subnet 192.168.36.0/24 range 0 start '192.168.36.100'
set service dhcp-server shared-network-name BellTV subnet 192.168.36.0/24 range 0 stop '192.168.36.199'
set service dhcp-server shared-network-name BellTV subnet 192.168.36.0/24 subnet-id '36'
```

### Excluding WAN load balancing (if applicable)
This isn't applicable to the above example config, but if you are using WAN load balancing, you must exclude the STB VLAN from load balancing. Most people won't need to do this, but if you do, you can do it by doing something like this:
```
set load-balancing wan rule 10 description 'Exclude Bell TV'
set load-balancing wan rule 10 exclude
set load-balancing wan rule 10 inbound-interface 'eth1.36'
```

## VIP7802 and Low Power Idle (EEE)
The above configuration was working 100% for me while plugged into my core switch. When I tried moving it to my living room, I plugged the VIP7802 TV box into a small HPE OfficeConnect switch in the TV stand and the VIP7802 would show a red "error" LED and wouldn't get an IP. I plugged a laptop into the same port and got an IP from the STB VLAN.

I set up a mirror port and used Wireshark to see the traffic. I observed the DHCP discovery and offer packets, but didn't see a request or acknowledgement. Strangely, when I plugged a dumb switch in between the VIP7802 and the HPE switch it would work. 

Assuming I was running into some sort of weird firmware bug on the HPE switch, I reset to factory defaults and reconfigured the VLAN configuration exactly the same. It worked! Assuming victory, I went through and reconfigured the rest of the settings to match what I had previously. I re-enabled Low Power Idle (EEE) mode and the TV stopped working. I disabled it again and the TV started to work again. 

I guess the VIP7802 doesn't play nice with Low Power Idle (EEE). 

## Acknowledgements
Thanks to the 8311 Discord community user ibutsu for pointing me in the right direction and providing tips on how to get this to work! Their input definitely sped things up for me.

## References
https://pon.wiki/guides/masquerade-as-the-bce-inc-giga-hub-on-xgs-pon-with-the-bfw-solutions-was-110/  
https://pon.wiki/xgs-pon/ont/bfw-solutions/was-110/  
https://docs.vyos.io/en/latest/  
https://discord.com/servers/8311-886329492438671420  
https://github.com/djGrrr/8311-was-110-firmware-builder  
