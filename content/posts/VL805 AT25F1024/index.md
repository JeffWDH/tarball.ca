---
build:
  list: true
title: "VIA VL805 USB 3.0 Controller w/ AT25F1024 SPI flash firmware update"
date: 2021-11-19
draft: false
categories: ["Computers"]
description: "Modifying VIA flash utility SpiFlash.ini to support Atmel AT25F1024 (and possibly other) SPI flash modules."
summary: "Modifying VIA flash utility SpiFlash.ini to support Atmel AT25F1024 (and possibly other) SPI flash modules."
comments: true
sitemap:
  changefreq: "weekly"
---
In an effort to increase the performance of a generic 4 port PCI-E USB 3.0 adapter I bought on eBay, I went down the rabbit hole of flashing newer firmware on it.

After several failed attempts at using the VIA flash utility (see links below), I realized I had to determine which SPI flash was on my card. In my case it ended up being a AT25F1024, a chip that wasn't supported by the default flash utility. After referencing the [chip's datasheet](http://ww1.microchip.com/downloads/en/DeviceDoc/doc1440.pdf), I realized that it was very similar to the AT25F512 which was supported. I modified the AT25F512 configuration slightly and successfully used it to flash the card.

All in all I spent way too much time trying to update this $5 USB card. 

In order to flash this yourself, add the following to SpiFlash.ini to support the AT25F1024 SPI flash:

```
[FlashType]
...
21=AT25F1024

[AT25F1024]
FlashID = 202011
ReadID=15
WriteEnable=06
WriteStatus=01
ChipErase=62
ReadData=03
ReadStatus=05
PageProgram=02
ClockRate=32
PageSize=80
```

Flashing results:
```
Targeted VID = 1106
Targeted PID = 3483

ISP file size: 24806(DW)
FW file = 0138a1.bin
VL805/VL806 is found.
Bus=b, Dev=0, Func=0, Chip Verision=B1

Match gFlashType No. = 21, FlashType = AT25F1024
spi erase
pageSizeDW = 64
wait while programming...
Update ISP Success.
```

I have bundled these changes into the flash utility link below.

Useful links:

[Flash Utility](via805_flash_utility.zip)

[Firmware](vl805_firmware.zip)

https://niziak.spox.org/wiki/hw:via805

https://www.win-raid.com/t3932f25-VIA-VL-x-USB-PCI-E-Firmware-Utility-Code-error.html

https://github.com/raspberrypi/rpi-eeprom/tree/master/ (Some firmware files can be found here)
