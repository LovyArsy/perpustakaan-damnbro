@echo off
setlocal

rem ===== PENGATURAN (sesuaikan) =====
set "MYSQL_BIN=C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin"
set "DATADIR=C:\laragon\data\mysql-8"
set "SALINAN_DIR=F:\salinan-perpus"
set "DB_USER=root"
set "BACKUP_DIR=D:\perpustakaan-damnbro-backup"
set "SIMPAN_HARI=14"
rem ==================================

for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd_HHmmss"') do set "TS=%%i"

if not exist "%BACKUP_DIR%\binlog" mkdir "%BACKUP_DIR%\binlog"
if not exist "%BACKUP_DIR%\log"    mkdir "%BACKUP_DIR%\log"
set "LOG=%BACKUP_DIR%\log\backup.log"

echo [%TS%] BINLOG: mulai >> "%LOG%"

rem 1. Tutup file binlog yang aktif, supaya isinya tidak berubah lagi saat disalin
"%MYSQL_BIN%\mysql.exe" -u %DB_USER% -e "FLUSH BINARY LOGS" 2>> "%LOG%"
if errorlevel 1 (
    echo [%TS%] BINLOG: GAGAL flush, apakah MySQL menyala? >> "%LOG%"
    exit /b 1
)

rem 2. Salin binlog yang baru atau berubah ke folder backup
robocopy "%DATADIR%" "%BACKUP_DIR%\binlog" binlog.0* /XO /NJH /NJS /NDL /NP >> "%LOG%"
if errorlevel 8 (
    echo [%TS%] BINLOG: GAGAL menyalin >> "%LOG%"
    exit /b 1
)

rem 3. Salinan ke media kedua
if exist "%SALINAN_DIR%\" (
    robocopy "%BACKUP_DIR%\binlog" "%SALINAN_DIR%\binlog" binlog.0* /XO /NJH /NJS /NDL /NP >> "%LOG%"
    echo [%TS%] BINLOG: disalin ke %SALINAN_DIR% >> "%LOG%"
) else (
    echo [%TS%] BINLOG: salinan dilewati, %SALINAN_DIR% tidak tersedia >> "%LOG%"
)

rem 4. Rotasi binlog lama
forfiles /p "%BACKUP_DIR%\binlog" /m binlog.0* /d -%SIMPAN_HARI% /c "cmd /c echo [%TS%] BINLOG: rotasi hapus @file" >> "%LOG%" 2>nul
forfiles /p "%BACKUP_DIR%\binlog" /m binlog.0* /d -%SIMPAN_HARI% /c "cmd /c del @path" 2>nul

echo [%TS%] BINLOG: selesai >> "%LOG%"
endlocal
