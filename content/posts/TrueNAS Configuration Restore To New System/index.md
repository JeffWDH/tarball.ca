---
build:
  list: true
title: "Restoring a TrueNAS Scale Configuration To A New System - Error: The web interface could not be accessed"
date: 2024-03-19
draft: false
categories: ["IT","TrueNAS"]
description: "How to restore a TrueNAS Scale configuration to a new system and update IP settings."
summary: "How to restore a TrueNAS Scale configuration to a new system and update IP settings."
comments: true
codeLineNumbers: false
sitemap:
  changefreq: "weekly"
---
After restoring your TrueNAS Scale configuration to a new system you may encounter the following error on the console:
```
The web interface could not be accessed.
Please check network configuration.
```

This is due to the new system not having the same NIC/MAC address so TrueNAS doesn't know how to map it's existing IP configuration to your new NIC.

To fix this you must log in to the CLI using the system console and run the "/usr/bin/cli --menu" command.

```
The web interface could not be accessed.
Please check network configuration.

Debian GNU/Linux 12 TrueNAS tty1

TrueNAS login: root
Password:

...

root@TrueNAS[~]# /usr/bin/cli --menu
1) Configure network interfaces
2) Configure network settings
3) Configure static routes
4) Change local administrator password
5) Reset configuration to defaults
6) Open TrueNAS CLI Shell
7) Open Linux Shell
8) Reboot
9) Shutdown

Enter an option from 1-9: 1
```
Select option 1 to configure network interfaces.
```
   ┌─────────────────────────| Network Interfaces |─────────────────────────┐
   │                                                                        │
   │ +--------+-----------------+----------------------------------------+  │
   │ |   name |         aliases |                          state.aliases |  │
   │ +--------+-----------------+----------------------------------------+  │
   │ |   eth0 | 192.168.1.10/24 |                        192.168.1.10/24 |  │
   │ | enp1s0 |                 |                                        |  │
   │ +--------+-----------------+----------------------------------------+  │
   │                                                                        │
   │ Press <Enter> to edit a network interface, <Delete> to                 │
   │ delete a network interface, <n> to create a new network                │
   │ interface, <r> to refresh, <q> to quit.                                │
   │                                                                        │
   │                                                                        │
   └────────────────────────────────────────────────────────────────────────┘
```
In this example, the old NIC is eth0 and the new one is enp1s0. Use the arrow keys to highlight the old NIC and press the delete key to delete. 

```
       ┌──────────────────| Delete network interface |──────────────────┐
       │                                                                │
       │ Are you sure want to delete network interface 'eth0'?          │
       │                                                                │
       │                    <   Yes    > <    No    >                   │
       │                                                                │
       └────────────────────────────────────────────────────────────────┘
```
Select Yes to continue.

Now from the Network Interfaces menu, highlight enp1s0 and press enter to update the network interface. To set a static IP make sure the "dhcp" options are set to No and put the CIDR notation of IP address into the aliases section. In this example: 192.168.1.10/24
```
             ┌────────────| Update Network Interface |────────────┐
             │                                                    │
             │    Interface Settings                              │
             │                      name: enp1s0                  │
             │               description: <empty string>          │
             │                 ipv4_dhcp: No                      │
             │                 ipv6_auto: No                      │
             │                   aliases: 192.168.1.10/24         │
             │    Other Settings                                  │
             │                       mtu: <not set>               │
             │                                                    │
             │                                                    │
             │                    <Save> <Back>                   │
             │                                                    │
             └────────────────────────────────────────────────────┘
```
Select Save. 
```
┌─────────────────────────| Network Interfaces |──────────────────────────┐
│ +--------+-----------------+------------------------------------------+ │
│ |   name |         aliases |                            state.aliases | │
│ +--------+-----------------+------------------------------------------+ │
│ | enp1s0 | 192.168.1.10/24 |                                          | │
│ +--------+-----------------+------------------------------------------+ │
│                                                                         │
│ Press <Enter> to edit a network interface, <Delete> to                  │
│ delete a network interface, <n> to create a new network                 │
│ interface, <r> to refresh, <q> to quit.                                 │
│                                                                         │
│ You have pending network interface changes.                             │
│ Press <a> to apply them.                                                │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```
Press the 'a' key to apply.
```
┌─────────────────────────| Network Interfaces |──────────────────────────┐
│                                                                         │
│ +--------+-----------------+------------------------------------------+ │
│ |   name |         aliases |                            state.aliases | │
│ +--------+-----------------+------------------------------------------+ │
│ | enp1s0 | 192.168.1.10/24 |                          192.168.1.10/24 | │
│ +--------+-----------------+------------------------------------------+ │
│                                                                         │
│ Press <Enter> to edit a network interface, <Delete> to                  │
│ delete a network interface, <n> to create a new network                 │
│ interface, <r> to refresh, <q> to quit.                                 │
│                                                                         │
| Network interface changes have been applied.                            |
| Press <p> to persist them if the network is still operational or they   |
| will be rolled back in 50 seconds.                                      |
└─────────────────────────────────────────────────────────────────────────┘
```
If the settings are working as expected, press the 'p' key to persist the settings. Otherwise if you don't confirm within 60 seconds the changes will revert.
```
┌─────────────────────────| Network Interfaces |──────────────────────────┐
│                                                                         │
│ +--------+-----------------+------------------------------------------+ │
│ |   name |         aliases |                            state.aliases | │
│ +--------+-----------------+------------------------------------------+ │
│ | enp1s0 | 192.168.1.10/24 |                          192.168.1.10/24 | │
│ +--------+-----------------+------------------------------------------+ │
│                                                                         │
│ Press <Enter> to edit a network interface, <Delete> to                  │
│ delete a network interface, <n> to create a new network                 │
│ interface, <r> to refresh, <q> to quit.                                 │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```
Press 'q' to quit back to the main menu.

You may also need to reconfigure your default route. You can check by entering the static route menu by selecting option 3. 
```
1) Configure network interfaces
2) Configure network settings
3) Configure static routes
4) Change local administrator password
5) Reset configuration to defaults
6) Open TrueNAS CLI Shell
7) Open Linux Shell
8) Reboot
9) Shutdown

Enter an option from 1-9: 3
```
```
┌───────────────────────| Static Routes |────────────────────────┐
│                                                                │
│  +-------------+-------------+---------------+                 │
│  | destination |     gateway |   description |                 │
│  +-------------+-------------+---------------+                 │
│  |   0.0.0.0/0 | 192.168.1.1 | DEFAULT ROUTE |                 │
│  +-------------+-------------+---------------+                 │
│                                                                │
│  Press <Enter> to edit a static route, <Delete> to delete a    │
│  static route, <n> to create a new static route, <r> to        │
│  refresh, <q> to quit.                                         │
│                                                                │
└────────────────────────────────────────────────────────────────┘
```
If your static route is not listed, you can press 'n' to create a new route. 

```
┌──────────| Create Static Route |───────────┐
│                                            │
│      Static Route                          │
│       destination: 0.0.0.0/0               │
│           gateway: 192.168.1.1             │
│       description: DEFAULT ROUTE           │
│                                            │
│                <Save> <Back>               │
│                                            │
└────────────────────────────────────────────┘
```
Once your IP and gateway is set, you should be able to access the Web UI using a web browser now. 
