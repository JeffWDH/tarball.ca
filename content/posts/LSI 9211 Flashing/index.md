---
build:
  list: true
title: "LSI 9211-8i Flashing IT/IR Mode - Cannot Flash IT Firmware over IR Firmware"
date: 2021-07-25
draft: false
categories: ["Computers","IT"]
comments: true
description: "How to resolve the 'Cannot Flash IT Firmware over IR Firmware' error using sas2flash V5."
summary: "How to resolve the 'Cannot Flash IT Firmware over IR Firmware' error using sas2flash V5."
sitemap:
  changefreq: "weekly"
---
If you have a Dell H200, IBM M1015 or other rebranded LSI 9211-8i HBA, you may 
run into an issue flashing IT firmware due to the error message "Cannot Flash 
IT Firmware over IR Firmware". 

An example of such an error:

```
fs0:\> sas2flash.efi -c 0 -o -f 2118it_19.bin                                               
LSI Corporation SAS2 Flash Utility                                                                  
Version 17.00.00.00 (2013.07.19)                                                                    
Copyright (c) 2008-2013 LSI Corporation. All rights reserved                                        
                                                                                                   
     Advanced Mode Set                                                                              
                                                                                                    
     Adapter Selected is a LSI SAS: SAS2008(B2)                                                     
                                                                                                    
     Executing Operation: Flash Firmware Image                                                      
                                                                                                    
          Firmware Image has a Valid Checksum.                                                      
          Firmware Version 19.00.00.00                                                              
          Firmware Image compatible with Controller.                                                
                                                                                                    
          Valid NVDATA Image found.                                                                 
          NVDATA Version 11.00.00.00                                                                
          Checking for a compatible NVData image...                                                 
                                                                                                    
          NVDATA Device ID and Chip Revision match verified.                                        
          NVDATA Versions Compatible.                                                               
          Valid Initialization Image verified.                                                      
          Valid BootLoader Image verified.                                                          
                                                                                                    
          ERROR: Cannot Flash IT Firmware over IR Firmware!                                         
                                                                                                    
          Firmware Image Validation Failed!                                                         
                                                                                                    
     Due to error remaining commands will not be executed.                                          
     Unable to Process Commands.                                                                    
     Exiting SAS2Flash.                                                                             
```
After digging I found out that this error can be resolved by using the V5 version of sas2flash. 
Note: If you had a failed flash process, sas2flash may give an error stating that no
adapters can be found. Don't panic, a quick reboot will resolve that.

An example of flashing using the V5 sas2flash:

```
fs0:\> sas2flash_v5.efi -c 0 -o -f 2118it_19.bin                                                 
                                                                                                    
 ****************************************************************************                       
   LSI Corporation SAS2Flash Utility.                                                               
   Version 5.00.00.00 (2010.02.10)                                                                  
   Copyright (c) 2009 LSI Corporation. All rights reserved.                                         
 ****************************************************************************                       
                                                                                                    
     Advanced Mode Set                                                                              
                                                                                                    
     Adapter Selected is a LSI SAS: SAS2008(??)                                                     
                                                                                                    
     Executing Operation: Flash Firmware Image                                                      
                                                                                                    
          Firmware Image has a Valid Checksum.                                                      
                                                                                                    
          Firmware Image compatible with Controller.                                                
                                                                                                    
          Valid NVDATA Image found.                                                                 
                                                                                                    
          NVDATA Versions Compatible.                                                               
          NVDATA Product ID and Vendor ID do not match.                                             
          Would you like to flash anyway [y/n]?       
          Valid Initialization Image verified.                                                      
          Valid BootLoader Image verified.                                                          
                                                                                                    
          Beginning Firmware Download...                                                            
          Firmware Download Successful.                                                             
                                                                                                    
          Verifying Download...                                                                     
                                                                                                    
          Firmware Flash Successful!                                                                
                                                                                                    
          Resetting Adapter...                                                                      
          Adapter Reset Failed!                                                                     
                                                                                                    
     Due to error remaining commands will not be executed.                                          
     Unable to Process Commands.                                                                    
     Exiting SAS2Flash.                                                                             
```

Regardless of error the flashing completed successfully:

```                                                                            
fs0:\> sas2flash_v5.efi -listall                                                                 
                                                                                                    
 ****************************************************************************                       
   LSI Corporation SAS2Flash Utility.                                                               
   Version 5.00.00.00 (2010.02.10)                                                                  
   Copyright (c) 2009 LSI Corporation. All rights reserved.                                         
 ****************************************************************************                       
                                                                                                    
     Adapter Selected is a LSI SAS: SAS2008(??)                                                     
                                                                                                    
     Num   Ctlr            FW Ver        NVDATA      x86-BIOS      PCI Addr                         
     ------------------------------------------------------------------------                       
                                                                                                    
     0   SAS2008(??)     19.00.00.00  11.00.00.08   No Image   00:05:00:00                          
                                                                                                    
     Finished Processing Commands Successfully.                                                     
     Exiting SAS2Flash.               

fs0:\
```

Useful links:

[sas2flash V5 Download (EFI and DOS executables)](sas2flash_v5.zip)

https://techmattr.wordpress.com/2016/04/11/updated-sas-hba-crossflashing-or-flashing-to-it-mode-dell-perc-h200-and-h310/

https://www.truenas.com/community/threads/flashing-dell-perc-h310-h200-ibm-m1015-to-lsi-9211-8i-under-uefi-solution-to-%E2%80%9Eerror-cannot-flash-it-firmware-over-ir-firmware%E2%80%9C.80463/
