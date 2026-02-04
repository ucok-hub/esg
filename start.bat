@echo off
echo ========================================
echo    WIKA ESG - Starting Development Server
echo ========================================
echo.

:: Check if Docker is running
docker info >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Docker is not running!
    echo Please start Docker Desktop and try again.
    echo.
    pause
    exit /b 1
)

echo [OK] Docker is running
echo.
echo Starting the server...
echo.

:: Start the container
docker-compose up -d

echo.
echo ========================================
echo    Server is running!
echo    Open: http://localhost:8080
echo ========================================
echo.
echo Press any key to open in browser...
pause >nul
start http://localhost:8080
