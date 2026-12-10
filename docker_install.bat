@echo off
echo Mulai instalasi Docker Desktop...
"C:\Program Files (x86)\WindowsApps\winget.exe" install -e --id Docker.DockerDesktop --accept-package-agreements --accept-source-agreements
echo.
echo Selesai winget.
exit /b %ERRORLEVEL%
