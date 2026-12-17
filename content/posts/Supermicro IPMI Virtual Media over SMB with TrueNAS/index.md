---
build:
  list: true
title: "Supermicro IPMI Virtual Media over SMB with TrueNAS"
date: 2021-11-23
draft: false
categories: ["IT"]
comments: true
description: "How to temporarily enable SMB 1.0 in TrueNAS to allow Supermicro virtual media to work."
summary: "How to temporarily enable SMB 1.0 in TrueNAS to allow Supermicro virtual media to work."
sitemap:
  changefreq: "weekly"
---
After fumbling around for a while trying to mount an ISO on my Supermicro motherboard IPMI, I finally figured out that it requires SMB1 in order to mount.

SMB1 is an old and potentially insecure protocol but if you wish to enable it here are the steps.

- Navigate to Services and click on properties for the SMB service.
- Click on the check box next to "Enable SMB1 support". Read the disclaimer by clicking on the (?) icon.
- Click Save to commit the change.

{{< img src="supermicro-remote-media-truenas-1.png" caption="Enabling SMB1 in TrueNAS SMB settings" align="center" >}}

- Now that SMB1 is enabled you should be able to mount your ISO as expected. 

{{< img src="supermicro-remote-media-truenas-2.png" caption="Supermicro IPMI Remote Media Configuration" align="center" >}}


- If your ISO is located at \\\SomeFileServer\SomeShare\xyz.iso then you would enter it in the web interface like this:

|                |                                                     |
|----------------|-----------------------------------------------------|
| Share Host     | SomeFileServer (or it's IP address)                 |
| Path to Image  | \SomeShare\xyz.iso                                  |
| User           | Leave blank for guest access or enter a valid user  |
| Password       | Optional (see above)                                |
