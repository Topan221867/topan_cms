@echo off
title Membuka CMS Plant A - PT Gajah Tunggal Tbk
echo ========================================================
echo   Menjalankan Server & Koneksi Database TopanTAI...
echo ========================================================

:: Pastikan server berjalan di latar belakang (background)
powershell -NoProfile -Command "if (!(Get-NetTCPConnection -LocalPort 8000 -ErrorAction SilentlyContinue)) { Start-Process powershell -ArgumentList '-NoProfile -WindowStyle Hidden -ExecutionPolicy Bypass -File \""%~dp0server.ps1\""' }"

ping 127.0.0.1 -n 2 >nul

echo Membuka Halaman Login di Browser Anda...
start "" "http://localhost:8000/login.html"
exit
