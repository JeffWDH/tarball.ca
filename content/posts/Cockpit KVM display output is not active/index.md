---
build:
  list: true
title: "Cockpit and KVM: Console 'display output is not active' Error"
date: 2024-05-08
draft: false
categories: ["IT", "KVM"]
comments: true
description: "Exploring the 'display output is not active' error when viewing a KVM virtual machine console."
summary: "Exploring the 'display output is not active' error when viewing a KVM virtual machine console."
sitemap:
  changefreq: "weekly"
---
I've recently moved from VMware to KVM for my home virtualization needs and ran into an issue. When using Cockpit or virt-manager to view a VM console I'd sometimes get the error message "Display output is not active". 

{{< imgresize "console-screenshot.png" "600x600 Lanczos" >}}

This is related to the default video card Cockpit configures for a new VM (virtio). When enlarging the console this error would often show up. Changing the VM to use the "vga" driver fixes this issue.

You can change the video card type using virsh or virt-manager. Below are steps how to change your VM to use the "vga" driver using virsh:

List your currently defined VMs:
```
[root@VMHost-01 ~]# virsh list
 Id   Name             State
--------------------------------
 1    TestVM           running
```

Dump the relevant lines from your VM config to confirm the driver currently in use:
```
[root@VMHost-01 ~]# virsh dumpxml TestVM | grep -A 5 '<video>' | grep 'model type'
      <model type='virtio' heads='1' primary='yes'/>
```
Note the "virtio" model type. You can change this by using virsh and vi:
```
[root@VMHost-01 ~]# virsh edit TestVM
```
This will open up the VM/domain XML configuration file. Use your arrow keys to find the video section and change the model to this:
```
<model type='vga' vram='16384' heads='1' primary='yes'/>
```

Save your changes then you will need to stop and start your VM. A restart will not reload the config file so a full stop is required. You can do this with virsh like this:
```
[root@VMHost-01 ~]# virsh destroy TestVM
Domain 'TestVM' destroyed
[root@VMHost-01 ~]# virsh start TestVM
Domain 'TestVM' started
```

As for why the virtio driver does this, I'm not sure. My VMs are basically all Linux VMs with no GUI so this solution is good enough for my use case.
