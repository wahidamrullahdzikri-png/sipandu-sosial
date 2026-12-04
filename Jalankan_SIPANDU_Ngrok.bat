@echo off
setlocal EnableExtensions
title SIPANDU SOSIAL - Launcher Laptop ^& HP (Ngrok)
cd /d "%~dp0"

if not exist "storage\logs" mkdir "storage\logs"

echo.
echo ======================================================================
echo   SIPANDU SOSIAL - LAUNCHER PENGUJIAN LAPTOP ^& HP (NGROK)
echo ======================================================================
echo.

:: 1. Cari PHP (dari PATH atau instalasi Laragon)
set "PHP_EXE="
where php >nul 2>&1
if not errorlevel 1 (
    for /f "delims=" %%P in ('where php') do (
        if not defined PHP_EXE set "PHP_EXE=%%~fP"
    )
)
if not defined PHP_EXE (
    for /d %%D in ("C:\laragon\bin\php\php-*") do (
        if exist "%%~fD\php.exe" set "PHP_EXE=%%~fD\php.exe"
    )
)
if not defined PHP_EXE (
    echo [ERROR] PHP tidak ditemukan. Pastikan Laragon sudah terinstal atau PHP ada di PATH.
    echo.
    pause
    exit /b 1
)
echo [OK] PHP ditemukan: %PHP_EXE%

:: 2. Cek file ngrok.exe
if not exist "%~dp0ngrok.exe" (
    echo [ERROR] File ngrok.exe tidak ditemukan di folder proyek:
    echo         %~dp0
    echo.
    pause
    exit /b 1
)
echo [OK] Ngrok ditemukan: %~dp0ngrok.exe

:: 3. Cek apakah MySQL (port 3306) sudah berjalan
:CHECK_MYSQL
powershell -NoProfile -Command "$c = New-Object System.Net.Sockets.TcpClient; $ar = $c.BeginConnect('127.0.0.1', 3306, $null, $null); $ok = $ar.AsyncWaitHandle.WaitOne(500, $false); if ($ok -and $c.Connected) { $c.Close(); exit 0 } else { $c.Close(); exit 1 }" >nul 2>&1
if not errorlevel 1 goto MYSQL_OK

echo.
echo [PERINGATAN] Database MySQL ^(port 3306^) belum berjalan!
echo Silakan buka Laragon lalu klik tombol "Start All" terlebih dahulu.
if exist "C:\laragon\laragon.exe" (
    echo Mencoba membuka Laragon...
    start "" "C:\laragon\laragon.exe"
)
echo.
set /p "RETRY_MYSQL=Jika MySQL di Laragon sudah Start, tekan [ENTER] untuk cek ulang..."
goto CHECK_MYSQL

:MYSQL_OK
echo [OK] Database MySQL aktif di port 3306.

:: 4. Cek konfigurasi Authtoken Ngrok
"%~dp0ngrok.exe" config check >nul 2>&1
if not errorlevel 1 goto PREPARE_SERVER

echo.
echo [INFO] Konfigurasi Ngrok belum ditemukan atau Authtoken belum dipasang.
echo        Dapatkan Authtoken gratis Anda di:
echo        https://dashboard.ngrok.com/get-started/your-authtoken
echo.
set "NGROK_TOKEN="
set /p "NGROK_TOKEN=Tempel Authtoken Ngrok Anda di sini lalu tekan ENTER (atau ENTER untuk lewati): "
if not defined NGROK_TOKEN goto PREPARE_SERVER

"%~dp0ngrok.exe" config add-authtoken "%NGROK_TOKEN%"
if errorlevel 1 (
    echo [ERROR] Gagal menyimpan Authtoken Ngrok.
    pause
    exit /b 1
)
echo [OK] Authtoken Ngrok berhasil disimpan.

:PREPARE_SERVER
:: 5. Bersihkan cache config/view ringan & cek apakah port 8000 sudah dipakai
"%PHP_EXE%" artisan config:clear >nul 2>&1
"%PHP_EXE%" artisan view:clear >nul 2>&1

set "SERVER_STARTED_BY_US=0"
powershell -NoProfile -Command "$c = New-Object System.Net.Sockets.TcpClient; $ar = $c.BeginConnect('127.0.0.1', 8000, $null, $null); $ok = $ar.AsyncWaitHandle.WaitOne(500, $false); if ($ok -and $c.Connected) { $c.Close(); exit 0 } else { $c.Close(); exit 1 }" >nul 2>&1
if errorlevel 1 goto START_LARAVEL_SERVER

echo [OK] Server Laravel sudah aktif di port 8000.
goto SERVER_READY

:START_LARAVEL_SERVER
echo [..] Menyalakan server Laravel di port 8000...
type nul > "storage\logs\laravel_serve.log"
start /B "" "%PHP_EXE%" artisan serve --host=0.0.0.0 --port=8000 > "storage\logs\laravel_serve.log" 2>&1
set "SERVER_STARTED_BY_US=1"
set /a WAIT_PHP=0

:WAIT_SERVER_LOOP
powershell -NoProfile -Command "$c = New-Object System.Net.Sockets.TcpClient; $ar = $c.BeginConnect('127.0.0.1', 8000, $null, $null); $ok = $ar.AsyncWaitHandle.WaitOne(500, $false); if ($ok -and $c.Connected) { $c.Close(); exit 0 } else { $c.Close(); exit 1 }" >nul 2>&1
if not errorlevel 1 goto SERVER_READY

set /a WAIT_PHP+=1
if %WAIT_PHP% GEQ 15 goto SERVER_FAILED
timeout /t 1 /nobreak >nul
goto WAIT_SERVER_LOOP

:SERVER_FAILED
echo [ERROR] Server Laravel gagal menyala di port 8000. Cek log di storage\logs\laravel_serve.log
type "storage\logs\laravel_serve.log"
pause
exit /b 1

:SERVER_READY
echo [OK] Server Laravel siap di http://127.0.0.1:8000

:: 6. Hentikan proses ngrok lama jika ada, lalu jalankan tunnel baru
taskkill /F /IM ngrok.exe >nul 2>&1
timeout /t 1 /nobreak >nul

echo [..] Membuka tunnel Ngrok ke port 8000...
type nul > "storage\logs\ngrok.log"
start /B "" "%~dp0ngrok.exe" http 8000 --log=stdout > "storage\logs\ngrok.log" 2>&1

:: 7. Tunggu link publik Ngrok dari API lokal http://127.0.0.1:4040/api/tunnels
set "NGROK_URL="
set /a WAIT_NGROK=0

:WAIT_NGROK_LOOP
for /f "delims=" %%U in ('powershell -NoProfile -Command "try { $r = Invoke-RestMethod -Uri 'http://127.0.0.1:4040/api/tunnels' -TimeoutSec 2; $u = ($r.tunnels | Where-Object { $_.public_url -like 'https://*' } | Select-Object -First 1).public_url; if (-not $u) { $u = ($r.tunnels | Select-Object -First 1).public_url }; if ($u) { Write-Output $u } } catch {}"') do set "NGROK_URL=%%U"
if defined NGROK_URL goto NGROK_READY

:: Cek apakah ngrok.exe mati lebih awal karena error (mis. belum isi authtoken)
tasklist /FI "IMAGENAME eq ngrok.exe" 2>nul | find /I "ngrok.exe" >nul
if errorlevel 1 goto NGROK_EXITED_EARLY

set /a WAIT_NGROK+=1
if %WAIT_NGROK% GEQ 20 goto NGROK_TIMEOUT
timeout /t 1 /nobreak >nul
goto WAIT_NGROK_LOOP

:NGROK_EXITED_EARLY
echo.
echo [ERROR] Ngrok berhenti sebelum tunnel terbentuk!
echo Detail log terakhir:
echo ----------------------------------------------------------------------
type "storage\logs\ngrok.log"
echo ----------------------------------------------------------------------
findstr /I /C:"authtoken" /C:"ERR_NGROK_4018" "storage\logs\ngrok.log" >nul 2>&1
if errorlevel 1 goto CLEANUP_AND_EXIT

echo.
echo Sepertinya Authtoken Ngrok belum terpasang atau tidak valid.
echo Dapatkan token gratis di: https://dashboard.ngrok.com/get-started/your-authtoken
set "NEW_TOKEN="
set /p "NEW_TOKEN=Tempel Authtoken Ngrok di sini lalu tekan ENTER: "
if not defined NEW_TOKEN goto CLEANUP_AND_EXIT

"%~dp0ngrok.exe" config add-authtoken "%NEW_TOKEN%"
if errorlevel 1 goto CLEANUP_AND_EXIT
echo [OK] Token disimpan. Mencoba menyalakan Ngrok kembali...
goto SERVER_READY

:NGROK_TIMEOUT
echo.
echo [ERROR] Waktu tunggu habis saat mengambil link Ngrok.
echo Cek koneksi internet Anda atau lihat log di storage\logs\ngrok.log
goto CLEANUP_AND_EXIT

:NGROK_READY
:: Salin link Ngrok otomatis ke Clipboard
powershell -NoProfile -Command "Set-Clipboard -Value '%NGROK_URL%'" >nul 2>&1

cls
echo.
echo ======================================================================
echo   SIPANDU SOSIAL BERHASIL DIJALANKAN (LAPTOP ^& HP)
echo ======================================================================
echo.
echo   [1] LINK UNTUK HP ^& LAPTOP (NGROK HTTPS):
echo       %NGROK_URL%
echo       (Sudah otomatis disalin ke Clipboard - tinggal Paste / Ctrl+V)
echo.
echo   [2] LINK LOKAL KHUSUS LAPTOP:
echo       http://127.0.0.1:8000
echo.
echo   [3] INSPECTOR TRAFFIC NGROK:
echo       http://127.0.0.1:4040
echo.
echo ----------------------------------------------------------------------
echo   CARA PENGUJIAN DI HP:
echo   1. Kirim / buka link [1] (%NGROK_URL%) di Chrome / Safari HP Anda.
echo   2. Jika muncul halaman biru peringatan Ngrok, klik "Visit Site".
echo   3. Untuk tes scan QR Code surat pakai kamera HP, buka aplikasi di
echo      laptop menggunakan link [1] agar QR Code memakai link Ngrok.
echo ----------------------------------------------------------------------
echo   PENTING: Jangan tutup jendela ini selama aplikasi sedang diuji.
echo   Tekan tombol APA SAJA di jendela ini untuk MEMATIKAN server ^& ngrok.
echo ======================================================================
echo.

:: Buka otomatis link Ngrok di browser default laptop
start "" "%NGROK_URL%"

pause >nul

:CLEANUP_AND_EXIT
echo.
echo [..] Menghentikan Ngrok dan server Laravel...
taskkill /F /IM ngrok.exe >nul 2>&1

if "%SERVER_STARTED_BY_US%"=="1" (
    powershell -NoProfile -Command "Get-CimInstance Win32_Process | Where-Object { $_.Name -eq 'php.exe' -and $_.CommandLine -like '*artisan*serve*' } | ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }" >nul 2>&1
)

echo [OK] Server dan Ngrok telah dimatikan.
timeout /t 2 /nobreak >nul
endlocal
exit /b 0
