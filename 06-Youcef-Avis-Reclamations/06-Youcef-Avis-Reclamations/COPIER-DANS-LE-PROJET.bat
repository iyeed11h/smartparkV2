@echo off
chcp 65001 >nul
set "SRC=%~dp0fichiers"
set "DST=C:\Users\iyeed\Documents\smartpark"
set /p "DST=Chemin du dossier smartpark [%DST%] : "
if "%DST%"=="" set "DST=C:\Users\iyeed\Documents\smartpark"

echo.
echo ============================================================
echo  MODULE : 06-Youcef-Avis-Reclamations
echo  Source      : %SRC%
echo  Destination : %DST%
echo ============================================================
echo.
if not exist "%SRC%" (
  echo ERREUR : le dossier "fichiers" est introuvable.
  pause
  exit /b 1
)
if not exist "%DST%\index.php" (
  echo ERREUR : index.php introuvable dans "%DST%".
  echo Verifie le chemin du projet smartpark.
  pause
  exit /b 1
)
xcopy "%SRC%\*" "%DST%\" /E /I /Y
echo.
echo Copie terminee. Ouvre Git Bash dans le projet.
pause