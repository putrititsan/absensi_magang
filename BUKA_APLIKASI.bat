@echo off
echo ================================================
echo    MEMBUKA APLIKASI PRESENSI MAGANG
echo    Port 8000 - Bypass Cache
echo ================================================
echo.
echo Membuka browser...
echo.

REM Coba buka dengan browser default
start "" "http://localhost:8000"

timeout /t 2 /nobreak >nul

echo.
echo Browser sudah dibuka!
echo.
echo Kalau masih error:
echo 1. Tekan F12 di browser
echo 2. Klik kanan tombol Refresh
echo 3. Pilih: Empty Cache and Hard Reload
echo.
pause
