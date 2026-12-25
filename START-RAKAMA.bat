@echo off
setlocal EnableExtensions
title RAKAMA - Local Server Launcher

cd /d "%~dp0"

echo ==================================================
echo   RAKAMA - Menyiapkan Lingkungan Lokal
echo ==================================================
echo.

REM 1. Cek Docker daemon
docker info >nul 2>&1
if errorlevel 1 (
    echo [INFO] Docker daemon belum berjalan. Mencoba membuka Docker Desktop...
    if exist "%LOCALAPPDATA%\Programs\DockerDesktop\Docker Desktop.exe" (
        start "" "%LOCALAPPDATA%\Programs\DockerDesktop\Docker Desktop.exe"
    ) else if exist "C:\Program Files\Docker\Docker\Docker Desktop.exe" (
        start "" "C:\Program Files\Docker\Docker\Docker Desktop.exe"
    ) else (
        echo [PERINGATAN] Docker Desktop tidak ditemukan otomatis. Silakan nyalakan Docker secara manual.
    )
    echo [INFO] Menunggu Docker daemon siap ^(maks 90 detik^)...
    set /a WAIT_COUNT=0
    :WAIT_DOCKER
    timeout /t 3 /nobreak >nul
    docker info >nul 2>&1
    if errorlevel 1 (
        set /a WAIT_COUNT+=3
        if %WAIT_COUNT% LSS 90 goto WAIT_DOCKER
        echo [GAGAL] Docker daemon belum siap. Jalankan ulang setelah Docker aktif.
        pause
        exit /b 1
    )
)

REM 2. Nyalakan container MySQL
echo [1/4] Menyalakan database MySQL ^(docker compose up -d^)...
docker compose up -d
if errorlevel 1 (
    echo [GAGAL] Gagal menjalankan docker compose up -d.
    pause
    exit /b 1
)

echo [INFO] Menunggu container database siap ^(healthy^)...
set /a DB_WAIT=0
:WAIT_DB
docker exec rakama-db mysqladmin ping -h 127.0.0.1 -u root -proot_secret >nul 2>&1
if errorlevel 1 (
    docker exec rakama-db mysqladmin ping -h 127.0.0.1 >nul 2>&1
    if errorlevel 1 (
        timeout /t 2 /nobreak >nul
        set /a DB_WAIT+=2
        if %DB_WAIT% LSS 60 goto WAIT_DB
    )
)

REM 3. Build aset frontend jika belum tersedia
if not exist "public\build\manifest.json" (
    echo [2/4] Membangun aset frontend ^(npm run build^)...
    call npm run build
    if errorlevel 1 (
        echo [GAGAL] npm run build gagal.
        pause
        exit /b 1
    )
) else (
    echo [2/4] Aset frontend sudah tersedia ^(public\build\manifest.json^).
)

REM 4. Pastikan migrasi database mutakhir
echo [3/4] Memeriksa migrasi database...
php artisan migrate --force
if errorlevel 1 (
    echo [PERINGATAN] Migrasi belum berhasil dijalankan. Cek koneksi MySQL di .env.
)

REM 5. Buka browser dan jalankan server Laravel
echo [4/4] Menjalankan server RAKAMA di http://127.0.0.1:8099 ...
echo.
echo   Publik    : http://127.0.0.1:8099
echo   CMS Admin : http://127.0.0.1:8099/admin
echo   Tekan Ctrl+C untuk menghentikan server.
echo.

start "" cmd /c "timeout /t 2 /nobreak >nul && start http://127.0.0.1:8099"
php artisan serve --host=127.0.0.1 --port=8099

endlocal
