@echo off
title Gamaliel APP
cd /d "%~dp0"
start /B php artisan serve >nul 2>&1
timeout /t 10 /nobreak >nul
start http://127.0.0.1:8000
exit

