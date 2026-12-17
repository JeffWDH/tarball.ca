---
build:
  list: true
title: "Backing up Brocade / Ruckus ICX switches with SCP and SSH public keys"
date: 2023-08-16
draft: false
categories: ["IT", "Networking"]
description: "How to use SCP/SSH public keys to back up Brocade/Ruckus ICX network switches."
summary: "How to use SCP/SSH public keys to back up Brocade/Ruckus ICX network switches."
comments: true
codeLineNumbers: false
sitemap:
  changefreq: "weekly"
---
Backing up your switch configuration is a great way to save your bacon in the case of hardware (or user) error. You can automate this process on Brocade / Ruckus ICX switches using SCP, SSH public keys and some scripting. 

First ensure that SCP and public key authentication are enabled on your switch:
```
SSH@switch#show ip ssh config                                    
SSH server                 : Enabled
SSH port                   : tcp\22
Host Key                   : RSA 2048,ECDSA
Encryption                 : aes256-cbc,aes192-cbc,aes128-cbc,aes256-ctr,aes192-ctr,aes128-ctr,3des-cbc
Authentication methods     : Password, Public-key, Interactive
Login timeout (seconds)    : 120
Idle timeout (minutes)     : 0
SCP                        : Enabled
SSH Client Keys            :
Client Rekey               : 500000K 30m (KB, Minute)
Server Rekey               : 500000K 30m (KB, Minute)
```

If not, they can be enabled with the following commands:
```
ip ssh key-authentication yes
ip ssh scp enable
```

Additionally, you must upload your SSH public key to the switch. 

FastIron 8.x:  
FastIron 8 expects the public key to be in RFC4716 format. You can convert your existing public key using the "ssh-keygen" tool:
```
# ssh-keygen -ef /home/user/.ssh/id_rsa.pub -mRFC4716
---- BEGIN SSH2 PUBLIC KEY ----
Comment: "2048-bit RSA, converted by user@host from OpenSSH"
(snip)
---- END SSH2 PUBLIC KEY ----

Put the output of this into a file called pkeys.txt on a server that has a TFTP daemon. 

SSH@switch(config)#ip ssh pub-key-file tftp <serverip> pkeys.txt
downloading public key file, please wait...
Public key written
Finished downloading public key file!
SSH@switch(config)#
```

FastIron 9.x:  
FastIron 9.x expects RFC4253 format. This is the typical format you'd find in your id_rsa.pub file. 
```
SSH@switch#copy scp flash serverIP /home/user/.ssh/id_rsa.pub ssh-pub-key-file
 Login:user
 Password:
Parameter Validation Successful
....File Download Done
File Write Done
File Download Complete
SSH@switch#
```
Now you can use SCP to grab the startup configuration.

FastIron 8 and earlier:  
```
The SFTP protocol is not supported in FastIron 8 so you must use the "-O" option to use the legacy SCP protocol. 
You will get "subsystem request failed on channel 0" errors without this option. 

The "-T" option is also required. Without it you will get the error "protocol error: filename does not match request".

From SCP manual:
-O      Use the legacy SCP protocol for file transfers in‐
        stead of the SFTP protocol.  Forcing the use of
        the SCP protocol may be necessary for servers that
        do not implement SFTP, for backwards-compatibility
        for particular filename wildcard patterns and for
        expanding paths with a ‘~’ prefix for older SFTP
        servers.

-T      Disable strict filename checking.  By default when
        copying files from a remote host to a local direc‐
        tory scp checks that the received filenames match
        those requested on the command-line to prevent the
        remote end from sending unexpected or unwanted
        files.  Because of differences in how various op‐
        erating systems and shells interpret filename
        wildcards, these checks may cause wanted files to
        be rejected.  This option disables these checks at
        the expense of fully trusting that the server will
        not send unexpected filenames.

Additionally, limited encryption algorithms are supported so you may need to allow deprecated algorithms depending 
on the age of your OpenSSL/scp/ssh.

scp -T -O -oKexAlgorithms=+diffie-hellman-group1-sha1 -o HostKeyAlgorithms=+ssh-rsa \
-o PubkeyAcceptedAlgorithms=+ssh-rsa user@switchIP:startConfig startup-config.txt

scp -T -O -oKexAlgorithms=+diffie-hellman-group1-sha1 -o HostKeyAlgorithms=+ssh-rsa \
-o PubkeyAcceptedAlgorithms=+ssh-rsa user@switchIP:runConfig running-config.txt
```

FastIron 9+:  
```
scp user@switchIP:/fast_iron/startup-config.txt startup-config.txt
```
References:  
[FastIron 8.x Security Configuration Guide](fastiron-08095-securityguide.pdf)  
[FastIron 9.x Security Configuration Guide](fastiron-09000-securityguide.pdf)
