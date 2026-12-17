---
build:
  list: true
title: "Adding SMS sending capability to a rooted Netgear Nighthawk M6 Pro / MR6500"
date: 2023-12-19
draft: false
categories: ["IT", "Networking"]
description: "How to use a Perl script to add SMS sending via HTTP to a rooted Netgear Nighthawk M6 Pro"
summary: "How to use a Perl script to add SMS sending via HTTP to a rooted Netgear Nighthawk M6 Pro"
comments: true
codeLineNumbers: false
sitemap:
  changefreq: "weekly"
---
# The Problem
Netgear decided to remove the ability to send SMS messages on the Nighthawk M6. Having SMS sending capability is handy, especially for alerting on events such as Internet outages. This workaround implements a simple HTTP server using Perl that can be used to send messages through the device. Perl was chosen begrudgingly because it was the only capable scripting language that comes by default with the device.

# Prerequisite
You must have access to the root telnet shell of the device. You can find details at the URL below how to do this. This is outside of the scope of this post and no assistance will be provided.  

https://github.com/0xBAADF0OD/netgear_mr6400/tree/main/netgear-AT-commands#enable-root-telnet-port-23  
https://sierra-keygen.uu.sg/ (Hint: Device Generation = SDX55)

# Disclaimer
This was tested on an AT&T branded Nighthawk M6 Pro / MR6500 running the following software versions:  
Firmware Version: NTGX65_10.04.22.01  
Modem Version: MPSS.DE.1.0-02593-OLYMPIC_GENALL_PACK-1  
GUI Version: MR6500-1A1NAS_05.00.63.00

**There is no warranty included with this software so use at your own risk. If you brick your device it's on you.**

# The code / How to install
1. Telnet to the root shell of the M6.
```
$ telnet 192.168.1.1
Trying 192.168.1.1...
Connected to 192.168.1.1.
Escape character is '^]'.

QTI Linux reference nogplv3 distro targeting performance builds. fatal: not a git repository (or any of the parent directories): .git sdxlemur

/ #
```
2. Add the below code to a new file named /mnt/userrw/sms_server. Update the $password and $phone_number variables to reflect your desired password and phone number that messages will be sent to.
```
#!/usr/bin/perl
use IO::Socket::INET;

# Automatically get the LAN GW and listen only on that IP
my $listen_ip = `/usr/bin/dx router.GwIpAddr`;

# TCP port to listen to
my $listen_port = '767'; #SMS

# Password required to send messages
my $password = 'password';

# Phone number messages should be sent to
my $phone_number = '+12223334567';

# Debug Mode - Output AT command status to browser
my $debug_mode = 1; # 1 = On, 0 = Off

# Create listening socket
my $server = new IO::Socket::INET (
  LocalHost => $listen_ip,
  LocalPort => $listen_port,
  Proto => 'tcp',
  Listen => 5,
  Reuse => 1
);
die "Error: Cannot create socket - $!\n" unless $server;

$SIG{INT} = sub { $server->close(); exit 0; };

# Main loop
while ($client = $server->accept()) {
  $client->autoflush;
  my $request = <$client>;

  # Show form if accessing /
  if ($request =~ m|^GET / HTTP/1.[01]|) {
    print $client "HTTP/1.0 200 OK\n";
    print $client "Content-Type: text/html\n\n";
    print $client "
    <!DOCTYPE html>
    <html>
      <body>
        <h2>SMS Server</h2>
        <form action=\"/action\" method=\"get\">
          <p>Password: <input type=\"password\" id=\"password\" name=\"password\" maxlength=\"64\"></p>
          Message:<br>
          <textarea id=\"message\" name=\"message\" rows=\"4\" cols=\"50\" maxlength=\"160\"></textarea><br>
          <input type=\"submit\" value=\"Submit\">
        </form>
        <p>Note: Message length is limited to 160 characters.</p>
      </body>
    </html>";
  } elsif ($request =~ m|^GET /action(.+) HTTP/1.[01]|) {
    # Process input for /action
    print $client "HTTP/1.0 200 OK\n";
    print $client "Content-Type: text/plain\n\n";

    # Get password and message from GET
    my ($password_arg) = $request =~ /password=([^&\s]*)/;
    my ($message_arg) = $request =~ /message=([^&\s]*)/;

    # URLDecode input
    $password_arg =~ s/\+/ /g;
    $password_arg =~ s/%([A-Fa-f\d]{2})/chr hex $1/eg;
    $message_arg =~ s/\+/ /g;
    $message_arg =~ s/%([A-Fa-f\d]{2})/chr hex $1/eg;

    if ($password_arg eq $password) {
      if (length($message_arg) <= 160) {
        if (open my $FH, '+<', '/dev/smd8') {
          $FH->autoflush;
          print $FH "\r";
          print $FH "AT+CMGF=1\r";
          sleep(0.1);
          print $FH "AT+CMGS=\"$phone_number\"\r";
          sleep(0.1);
          print $FH "$message_arg";
          sleep(0.1);
          print $FH "\x1a";

          if ($debug_mode) {
            print $client "Debug log:\n";
          }

          while(my $response = <$FH>) {
            if ($debug_mode) {
              print $client $response;
            }

            if ($response =~ m/\+CMGS: /) {
              print $client "Status: Message sent.\n";
              last;
            }

            if ($response =~ m/ERROR/) {
              print $client "Status: Error sending message: $response\n";
              last;
            }
          }
          close($FH);
        } else {
          print $client "Status: Error - Unable to open /dev/smd8.\n";
        }
      } else {
        print $client "Status: Error - Message is longer than 160 characters.\n";
      }
    } else {
      # Password does not match
      print $client "Status: Error - Access denied.\n";
    }
  } else {
    # Error if not accessing / or /action
    print $client "HTTP/1.0 400 BAD REQUEST\n";
    print $client "Content-Type: text/plain\n\n";
    print $client "Status: Error - Bad request.\n";
  }
  close $client;
}
```
3. Make the sms_server file executable:
```
/ # chmod +x /mnt/userrw/sms_server
/ # ls -l /mnt/userrw/sms_server
-rwxr-xr-x    1 root     root          3351 Dec 19 17:12 /mnt/userrw/sms_server
```
4. Add the following to the bottom of /etc/init/early_init.sh:
```
/mnt/userrw/sms_server &
```
Make sure to add the & so the server will launch and the init script can exit. 

5. Reboot the device. 

6. Once it reboots you can go to the following address:  
http://[ip of your M6 Pro]:767

Enter the password you provided in the sms_server script and a message (limited to 160 characters) and click submit. You should receive a SMS on the phone number you defined in the script. If not, by default the log of the communication with the modem built into the M6 will show and provide insight into why it didn't work.

Example using curl:
```
$ curl "http://192.168.1.1:767/action?password=password&message=hello+world"
Debug log:
AT+CMGF=1
OK
AT+CMGS="+12223334567"
> hello world

+CMGS: 70
Status: Message sent.
```

You may also be interested in the 3D printable wall mount I designed for the M6 Pro. You can download that here:  
https://www.printables.com/model/686317-netgear-nighthawk-m6-pro-wall-mount
