@echo off
title JYOTHY INSTITUTE OF TECHNOLOGY - Student Portal
cd /d "%~dp0"

netstat -ano | findstr ":3307 " | findstr "LISTENING" >nul
if %errorlevel%==0 (
    echo XAMPP MySQL is already running on port 3307.
) else (
    echo Starting XAMPP MySQL on port 3307...
    start "XAMPP-MySQL-3307" /min "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --port=3307 --pid-file="C:\xampp\mysql\data\mysql_3307.pid"
    timeout /t 3 /nobreak >nul
)

echo Initializing database schema and sample data...
"C:\xampp\php\php.exe" setup.php

netstat -ano | findstr ":8000 " | findstr "LISTENING" >nul
if %errorlevel%==0 (
    echo PHP server is already running on http://127.0.0.1:8000
    start "" http://127.0.0.1:8000
) else (
    echo Starting PHP local server at http://127.0.0.1:8000 ...
    start "" http://127.0.0.1:8000
    "C:\xampp\php\php.exe" -S 127.0.0.1:8000
)
