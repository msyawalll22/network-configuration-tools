@echo off
cd /d C:\xampp\htdocs\network-configuration-tools
C:\xampp\php\php.exe artisan ldap:sync-users
