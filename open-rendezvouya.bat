@echo off
setlocal
cd /d "%~dp0"
title Rendezvouya — Lancement Local

REM 1. Verifier si XAMPP/WAMP Apache sert deja le projet PHP MVC
powershell -NoProfile -Command "foreach ($u in @('http://localhost/rendezvouya-web/index.php','http://localhost/rendezvouya-esprit-mvc/index.php')) { try { $r = Invoke-WebRequest -Uri $u -UseBasicParsing -TimeoutSec 2; if ($r.StatusCode -lt 500) { Write-Output $u; exit 0 } } catch {} }; exit 1" > "%TEMP%\rdv_url.tmp" 2>nul
if %errorlevel%==0 (
    set /p LIVE_URL=<"%TEMP%\rdv_url.tmp"
    del "%TEMP%\rdv_url.tmp" 2>nul
    start "" "%LIVE_URL%"
    exit /b 0
)
del "%TEMP%\rdv_url.tmp" 2>nul

REM 2. Si PHP + MySQL (port 3306) sont actifs localement, lancer le serveur PHP MVC
set "PHP_BIN="
where php >nul 2>nul && set "PHP_BIN=php"
if not defined PHP_BIN if exist "C:\xampp\php\php.exe" set "PHP_BIN=C:\xampp\php\php.exe"
if not defined PHP_BIN if exist "C:\laragon\bin\php\php.exe" set "PHP_BIN=C:\laragon\bin\php\php.exe"

if defined PHP_BIN (
    powershell -NoProfile -Command "$c = New-Object System.Net.Sockets.TcpClient; try { $c.Connect('127.0.0.1', 3306); $c.Close(); exit 0 } catch { exit 1 }"
    if %errorlevel%==0 (
        start "Rendezvouya PHP MVC" /min "%PHP_BIN%" -S 127.0.0.1:8088 -t "%~dp0"
        timeout /t 1 /nobreak >nul
        start "" "http://127.0.0.1:8088/index.php"
        exit /b 0
    )
)

REM 3. Sinon, si Node est installe, servir preview.html sur http://127.0.0.1:8088
where node >nul 2>nul
if %errorlevel%==0 (
    powershell -NoProfile -Command "$c = New-Object System.Net.Sockets.TcpClient; try { $c.Connect('127.0.0.1', 8088); $c.Close(); exit 0 } catch { exit 1 }"
    if not %errorlevel%==0 (
        start "Rendezvouya Local Server" /min node -e "const h=require('http'),f=require('fs'),p=require('path');const m={'.html':'text/html; charset=utf-8','.css':'text/css','.js':'application/javascript','.png':'image/png','.svg':'image/svg+xml'};h.createServer((q,s)=>{const u=(q.url||'/').split('?')[0];const k=p.join(process.cwd(),u==='/'?'preview.html':u);if(f.existsSync(k)&&f.statSync(k).isFile()){s.writeHead(200,{'Content-Type':m[p.extname(k)]||'text/plain'});f.createReadStream(k).pipe(s);}else{s.writeHead(404);s.end('Not found');}}).listen(8088,'127.0.0.1');"
        timeout /t 1 /nobreak >nul
    )
    start "" "http://127.0.0.1:8088/preview.html"
    exit /b 0
)

REM 4. Repli universel sans aucune dependance : ouvrir preview.html directement
start "" "%~dp0preview.html"
exit /b 0
