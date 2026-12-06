@echo off
chcp 65001 >nul
setlocal
title SmartPark - lanceur

rem ==========================================================
rem  Dossier du projet (chemin absolu, fiable)
rem  Si ce .bat est place dans le projet, on utilise son dossier.
rem  Sinon (ex: Bureau), on utilise le chemin ci-dessous.
rem ==========================================================
set "PROJET=C:\Users\iyeed\Documents\smartpark"
if exist "%~dp0index.php" set "PROJET=%~dp0"

rem Enlever un eventuel backslash final
if "%PROJET:~-1%"=="\" set "PROJET=%PROJET:~0,-1%"

rem --- Localiser PHP : XAMPP d'abord, puis PATH ---
set "PHP=C:\xampp\php\php.exe"
if not exist "%PHP%" set "PHP="
for /f "delims=" %%P in ('where php 2^>nul') do if not defined PHP set "PHP=%%P"
if not defined PHP if exist "C:\php\php.exe" set "PHP=C:\php\php.exe"

if not defined PHP (
  echo.
  echo  PHP est introuvable sur ce PC.
  echo  Installe XAMPP ^(C:\xampp^) ou ajoute php.exe au PATH.
  echo.
  pause
  exit /b 1
)

if not exist "%PROJET%\index.php" (
  echo.
  echo  ERREUR : index.php introuvable dans "%PROJET%".
  echo  Verifie le chemin du projet dans la variable PROJET de ce .bat.
  echo.
  pause
  exit /b 1
)

set "PORT=8000"
set "URL=http://127.0.0.1:%PORT%/"

rem --- Si le port est deja utilise, on previent ---
netstat -ano | findstr /r /c:":%PORT% .*LISTENING" >nul
if not errorlevel 1 (
  echo.
  echo  Un serveur ecoute deja sur le port %PORT%.
  echo  Si la page affiche une erreur, ferme d'abord la fenetre
  echo  "SmartPark - serveur" deja ouverte, puis relance ce fichier.
  echo  Ouverture de %URL%
  start "" "%URL%"
  timeout /t 3 /nobreak >nul
  exit /b 0
)

echo.
echo  ============================================
echo   SmartPark - demarrage du site en local
echo  ============================================
echo   Dossier : %PROJET%
echo   PHP     : %PHP%
echo   Adresse : %URL%
echo.

start "SmartPark - serveur" /min "%PHP%" -S 127.0.0.1:%PORT% -t "%PROJET%"
timeout /t 2 /nobreak >nul
start "" "%URL%"

echo   Le site est lance dans le navigateur.
echo   Pour l'arreter : ferme la fenetre "SmartPark - serveur".
echo.
timeout /t 5 /nobreak >nul
endlocal
