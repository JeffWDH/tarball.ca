---
build:
  list: true
title: "Zabbix - ICMP Simple Check - Ping item must have target or host interface specified"
date: 2023-06-19
draft: false
categories: ["IT"]
comments: true
description: "How to resolve the 'ping item must have target or host interface specified' error when performing a simple icmp check with Zabbix."
summary: "How to resolve the 'ping item must have target or host interface specified' error when performing a simple icmp check with Zabbix."
sitemap:
  changefreq: "weekly"
---
When monitoring a host in Zabbix using the "ICMP Ping" template, you may experience the error "ping item must have target or host interface specified" if you create the host without defining an interface (ie. SNMP, agent, etc).

A quick Google search brings you to this Zabbix bug tracker entry:  
https://support.zabbix.com/browse/ZBX-22105

The summary is that this is a bug and this was supposed to be fixed in 6.4.1. This isn't actually the case as with a brand new install (package based) it was happening out of the box with 6.4.3.

Solution:
- Go to Data Collection > Templates
- Locate the "ICMP Ping" template and click on Items
- There are three items: ICMP response time, ICMP ping and ICMP loss - append the following to the end of each key: [{HOST.HOST}] 

The keys should look like this:
```
icmppingsec[{HOST.HOST}]
icmpping[{HOST.HOST}]
icmppingloss[{HOST.HOST}]
```

{{< img src="zabbix-icmpping-1.png" caption="Reconfigured template items." align="center" >}}

- Create your host like shown below. Note that the "Host name" field is what populates the [{HOST.HOST}] macro and that there is no interface defined.
{{< img src="zabbix-icmpping-2.png" caption="Zabbix new host dialog." align="center" >}}

With this change your hosts should no longer have an error using the ICMP Ping template.
