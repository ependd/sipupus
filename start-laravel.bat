@echo off
title Start SIPUPUS

REM Ganti path berikut dengan folder project kamu
cd /d E:\belajar\coding\perpustakaan

echo ===============================
echo   Starting Laravel Server...
echo ===============================
start cmd /k "php artisan serve"

timeout /t 3 >nul

echo ===============================
echo   Starting NPM Development...
echo ===============================
start cmd /k "npm run dev"

timeout /t 5 >nul

echo ===============================
echo   Opening Web Browser...
echo ===============================
start http://127.0.0.1:8000

exit
