@echo off
cd /d "%~dp0"
set "PHPBIN=%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe"

if not exist "%PHPBIN%" (
    echo PHP 8.3 was not found in the default WinGet install path.
    echo Please install PHP first or update the PHPBIN path in this script.
    exit /b 1
)

echo Starting Life Changers Ind on http://127.0.0.1:8000
"%PHPBIN%" -S 127.0.0.1:8000 router.php
