@echo off
setlocal
chcp 65001 >nul
pushd "%~dp0"
if not exist "C:\xampp\php\php.exe" (
    echo C:\xampp\php\php.exe bulunamadi.
    goto son
)
"C:\xampp\php\php.exe" tools\kurulum.php
if errorlevel 1 goto son
if not exist "C:\xampp\htdocs\saka" (
    mklink /J "C:\xampp\htdocs\saka" "%CD%\public"
    if errorlevel 1 goto son
)
powershell.exe -NoProfile -Command "$p=Get-Item -LiteralPath 'C:\xampp\htdocs\saka'; if ($p.Target -ne (Resolve-Path '.\public').Path) {exit 1}"
if errorlevel 1 (
    echo C:\xampp\htdocs\saka baska bir klasore ait. Mevcut klasore dokunulmadi.
) else (
    echo Apache acikken http://localhost/saka/ adresini ziyaret edin.
)
:son
popd
pause
