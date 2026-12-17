---
build:
  list: true
title: "Adding an AdGuard Home container to Vyos 1.4"
date: 2023-08-30
draft: false
categories: ["IT", "Networking", "Vyos"]
description: "How to add an AdGuard Home container to Vyos 1.4."
summary: "How to add an AdGuard Home container to Vyos 1.4."
comments: true
codeLineNumbers: false
sitemap:
  changefreq: "weekly"
---
Note: These instructions are based on VyOS 1.4-rolling-202307250317.

1. Confirm whether you have DNS forwarding enabled:  
```
$ show configuration commands | grep "set service dns forwarding"
$
```
If nothing shows up then you can continue. If you do have forwarding configured, you need to consider disabling it or changing the port the service is listening on. 
Example: ***set service dns forwarding port xyz***

2. Add container image:
```
$ add container image docker.io/adguard/adguardhome:latest
```

3. Create the persistent data directories:
```
$ mkdir /config/adguardhome
$ mkdir /config/adguardhome/conf
$ mkdir /config/adguardhome/work
```

4. Enter config mode and create container configuration:
```
$ config
[edit]
# set container name adguardhome allow-host-networks
# set container name adguardhome cap-add 'net-bind-service'
# set container name adguardhome image 'docker.io/adguard/adguardhome:latest'
# set container name adguardhome restart 'always'
# set container name adguardhome volume adguardhome-conf destination '/opt/adguardhome/conf'
# set container name adguardhome volume adguardhome-conf source '/config/adguardhome/conf'
# set container name adguardhome volume adguardhome-hosts destination '/etc/hosts'
# set container name adguardhome volume adguardhome-hosts mode 'ro'
# set container name adguardhome volume adguardhome-hosts source '/etc/hosts'
# set container name adguardhome volume adguardhome-work destination '/opt/adguardhome/work'
# set container name adguardhome volume adguardhome-work source '/config/adguardhome/work'
# commit
```
Note: /etc/hosts is exposed to the container to allow for DHCP/static DNS entries to resolve in Adguard.

5. If no errors are reported after commit then you can do the following:
```
# save
# exit
```

6. Open a web browser and open Adguard Home by going to the following URL: http://any_vyos_interface_ip:3000

Note: You need to ensure your LOCAL firewall allows access.

7. Follow the official AdGuard Home configuration instructions located here:  
https://github.com/AdguardTeam/AdGuardHome/wiki/Getting-Started#first-time

If you make a mistake during the initial wizard, you can modify the configuration file manually:  
```
$ nano /config/adguardhome/conf/AdGuardHome.yaml
$ restart container adguardhome      # Restart container
```

Useful commands:
```
$ update container image adguardhome # Update Adguard image
$ restart container adguardhome      # Restart container
$ show log container adguardhome     # Show container log
$ show container log adguardhome     # Show container log (alternate syntax)
$ show container image           # Show current container image
REPOSITORY                     TAG         IMAGE ID      CREATED       SIZE
docker.io/adguard/adguardhome  latest      6be2075dc688  3 weeks ago   68 MB
```

References:  
https://github.com/AdguardTeam/AdGuardHome/wiki/Getting-Started  
https://docs.vyos.io/en/latest/configuration/container/index.html  
