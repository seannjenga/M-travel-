@echo off
echo Deploying files to XAMPP...

set SOURCE=%~dp0
set DEST=C:\xampp\htdocs\testing

if not exist "%DEST%" (
    echo Creating directory %DEST%...
    mkdir "%DEST%"
)

echo Copying files from %SOURCE% to %DEST%...
xcopy "%SOURCE%*.*" "%DEST%\" /E /Y /D

echo.
echo Deployment complete!
echo You can now access the site at: http://localhost/testing/login.php
echo.
pause
