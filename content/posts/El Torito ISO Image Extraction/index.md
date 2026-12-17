---
build:
  list: true
title: "Extracting disk images from an El Torito ISO"
description: "Outlining the process of extracting disk image files from an El Torito ISO."
summary: "Outlining the process of extracting disk image files from an El Torito ISO."
date: 2022-11-02
draft: false
categories: ["IT"]
comments: true
sitemap:
  changefreq: "weekly"
---
While attempting to extract firmware for my Lenovo T500 laptop from an ISO obtained from the Lenovo support site I noticed that the ISO appeared empty.

{{< highlight plaintext "hl_lines=" >}}
jeff@xyz:~/LenovoBIOS$ file 6fuj46uc.iso
6fuj46uc.iso: ISO 9660 CD-ROM filesystem data '6FET93US' (bootable)

jeff@xyz:~/LenovoBIOS$ sudo mount -o loop 6fuj46uc.iso mount/
mount: ~/LenovoBIOS/mount: WARNING: device write-protected, mounted read-only.

jeff@xyz:~/LenovoBIOS$ ls -l mount/
total 0

jeff@xyz:~/LenovoBIOS$ umount mount/
{{< / highlight >}}

To investigate further I installed the genisoimage package in Debian which includes the "isoinfo" tool to examine the ISO.

{{< highlight plaintext "hl_lines=16" >}}
jeff@xyz:~/LenovoBIOS$ isoinfo -i 6fuj46uc.iso -d
CD-ROM is in ISO 9660 format
System id:
Volume id: 6FET93US
Volume set id:
Publisher id:
Data preparer id:
Application id: NERO BURNING ROM
Copyright File id:
Abstract File id:
Bibliographic File id:
Volume set size is: 1
Volume set sequence number is: 1
Logical block size is: 2048
Volume size is: 19126
El Torito VD version 1 found, boot catalog is in sector 20
Joliet with UCS level 3 found
NO Rock Ridge present
Eltorito validation header:
    Hid 1
    Arch 0 (x86)
    ID 'NERO BURNING ROM'
    Key 55 AA
    Eltorito defaultboot header:
        Bootid 88 (bootable)
        Boot media 4 (Hard Disk Emulation)
        Load segment 7C0
        Sys type 6
        Nsect 1
        Bootoff 1B 27
{{< / highlight >}}

It turned out that the file was using El Torito to store a hard drive image containing the boot files. You can read more about El Torito at this Wikipedia link:
https://en.wikipedia.org/wiki/ISO_9660#El_Torito

To extract the hard drive image in a usable form I used "geteltorito" (also part of the genisoimage package) to extract it to a file. I then ran the "file" command 
to determine the file system starting position (sector 32). Using this information I was able to use the loop mount with an offset to mount the image successfully.

{{< highlight plaintext "hl_lines=" >}}
jeff@xyz:~/LenovoBIOS$ geteltorito 6fuj46uc.iso > image.img
Booting catalog starts at sector: 20
Manufacturer of CD: NERO BURNING ROM
Image architecture: x86
Boot media type is: harddisk
El Torito image starts at sector 27 and has 75776 sector(s) of 512 Bytes
Image has been written to stdout ....

jeff@xyz:~/LenovoBIOS$ file image.img
image.img: DOS/MBR boot sector; partition 1 : ID=0x4, active, start-CHS 
(0x0,1,1), end-CHS (0x24,63,32), startsector 32, 75744 sectors

jeff@xyz:~/LenovoBIOS$ mkdir mount

jeff@xyz:~/LenovoBIOS$ sudo mount -o loop,offset=$((32*512)) image.img mount/

jeff@xyz:~/LenovoBIOS$ ls -l mount/
total 184
drwxr-xr-x 2 jeff jeff  2048 Sep  5  2012 '$RECYCLE.BIN'
-rwxr-xr-x 1 jeff jeff    58 Aug  2  2012  AUTOEXEC.BAT
-rwxr-xr-x 1 jeff jeff 54654 Dec 30  1993  COMMAND.COM
-rwxr-xr-x 1 jeff jeff   123 Apr 15  2009  CONFIG.SYS
drwxr-xr-x 4 jeff jeff  2048 Sep 26  2012  FLASH
-rwxr-xr-x 1 jeff jeff 14160 Nov 18  1994  HIMEM.SYS
-r-xr-xr-x 1 jeff jeff 40758 Dec 30  1993  IBMBIO.COM
-r-xr-xr-x 1 jeff jeff 37174 Dec 30  1993  IBMDOS.COM
-rwxr-xr-x 1 jeff jeff 12663 Apr 23  1999  RAMDRIVE.SYS
drwxr-xr-x 2 jeff jeff  4096 Apr  4  2008  Recycled
drwxr-xr-x 4 jeff jeff  2048 Apr  4  2008 'System Volume Information'
-rwxr-xr-x 1 jeff jeff  9349 Dec 30  1993  WINA20.386
{{< / highlight >}}
