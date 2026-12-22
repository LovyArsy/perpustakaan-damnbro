@echo off
setlocal

rem ===== PENGATURAN (sesuaikan) =====
set "MYSQL_BIN=C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin"
set "SALINAN_DIR=F:\salinan-perpus"
set "DB=perpustakaan-damnbro"
set "DB_USER=root"
set "BACKUP_DIR=D:\perpustakaan-damnbro-backup"
set "SIMPAN_HARI=14"
rem ==================================

rem Cap waktu, misal 20261221_200500 (tidak bergantung format tanggal Windows)
for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd_HHmmss"') do set "TS=%%i"

if not exist "%BACKUP_DIR%\full" mkdir "%BACKUP_DIR%\full"
if not exist "%BACKUP_DIR%\log"  mkdir "%BACKUP_DIR%\log"
set "LOG=%BACKUP_DIR%\log\backup.log"
set "FILE=%BACKUP_DIR%\full\full_%TS%.sql"

echo [%TS%] FULL: mulai >> "%LOG%"

rem 1. Full backup (hot, aplikasi tetap bisa dipakai)
"%MYSQL_BIN%\mysqldump.exe" -u %DB_USER% --single-transaction --routines --triggers --events --source-data=2 --databases %DB% --result-file="%FILE%" 2>> "%LOG%"
if errorlevel 1 (
    echo [%TS%] FULL: GAGAL, lihat pesan error di atas >> "%LOG%"
    exit /b 1
)
for %%A in ("%FILE%") do echo [%TS%] FULL: berhasil %%~nxA, %%~zA byte >> "%LOG%"

rem 2. Salinan ke media kedua (aturan 3-2-1)
if exist "%SALINAN_DIR%\" (
    copy /Y "%FILE%" "%SALINAN_DIR%\" >nul
    echo [%TS%] FULL: disalin ke %SALINAN_DIR% >> "%LOG%"
) else (
    echo [%TS%] FULL: salinan dilewati, %SALINAN_DIR% tidak tersedia >> "%LOG%"
)

rem 3. Rotasi: hapus full backup yang lebih tua dari SIMPAN_HARI
forfiles /p "%BACKUP_DIR%\full" /m full_*.sql /d -%SIMPAN_HARI% /c "cmd /c echo [%TS%] FULL: rotasi hapus @file" >> "%LOG%" 2>nul
forfiles /p "%BACKUP_DIR%\full" /m full_*.sql /d -%SIMPAN_HARI% /c "cmd /c del @path" 2>nul

echo [%TS%] FULL: selesai >> "%LOG%"
endlocal
