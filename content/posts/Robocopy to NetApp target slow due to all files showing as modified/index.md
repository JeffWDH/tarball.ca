---
build:
  list: true
title: "Robocopy to NetApp target slow due to all files showing as modified"
date: 2025-10-02
lastmod: 2025-10-02
toc: false
categories: ["NetApp","IT"]
description: "Exploring why a Robocopy to a NetApp target could be slow and a workaround to speed it up."
summary: "Exploring why a Robocopy to a NetApp target could be slow and a workaround to speed it up."
comments: true
codeLineNumbers: false

sitemap:
  changefreq: "weekly"
---
## Problem
When running Robocopy to sync data from an existing NAS to a NetApp, you may see in the logs that every file is modified when doing subsequent runs. By default, ONTAP does not permit the ctime to be set to an earlier time to maintain compatibility with NFS and UNIX backup utilities. When Robocopy tries to update the ctime for a file or directory, ONTAP silently ignores this, and it results in the source and destination ctimes not matching. When Robocopy runs again it sees the source and destination do not match and tries to update the files again.

This presents two problems:
- The files/directories are inconsistent between the source and target.
- Subsequent Robocopy runs are much longer than they should be.

## Workaround
If you have active support you should probably open a case first to confirm you're not going to break anything (especially if you are using SnapDiff, NDMP, etc).  Proceed at your own risk.

1. Enable CLI diagnostic mode. 
```
cluster::> set diag
Warning: These diagnostic commands are for use by NetApp personnel only.
Do you want to continue? {y|n}: y
```

2. Set bootarg option to allow CIFS users to change ctime backwards:
```
cluster::*> run * bootargs set bootarg.wafl.allow_ctime_backward true -persist true
2 entries were acted on.
Node: cluster-node1
bootarg.wafl.allow_ctime_backward =true
Node: cluster-node2
bootarg.wafl.allow_ctime_backward =true
```
3. Perform a giveback/takeback to reboot each node.  
https://kb.netapp.com/on-prem/ontap/Ontap_OS/OS-KBs/How_to_perform_Takeover_Giveback

4. Run Robocopy again. This time will take the same amount of time as before, but when you run it again after this one completes, it will complete much faster due to not having to update every file on the target.

## Before and After
Test volume/share: 40TB, 52 million files, NTFS security style

Command:
```
robocopy /NOOFFLOAD /FFT /MT:64 /V /MIR /ZB /DCOPY:DAT /COPYALL /W:0 /R:0 \\NAS-OLD\Share \\NAS-NEW\Share
```

The numbers below are from after the initial data sync has completed and after a subsequent run. 

Before workaround: 2 days, 9 hours, 13 minutes  
After workaround: 1 hour, 16 minutes  

## References
https://kb.netapp.com/on-prem/ontap/da/NAS/NAS-KBs/Why_is_Ctime_not_updated_when_copying_a_file_from_a_Windows_client_to_a_CIFS_share  
https://kb.netapp.com/on-prem/ontap/da/NAS/NAS-Issues/CONTAP-30616  
