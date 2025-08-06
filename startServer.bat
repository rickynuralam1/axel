@echo off

:: Jalankan backend Laravel
start cmd /k "cd /d C:\xampp\htdocs\AXEL FULL backup\axel && php artisan serve"

:: Jalankan frontend Vue/React (misalnya pakai Vite)
start cmd /k "cd /d C:\xampp\htdocs\AXEL FULL backup\AXELfrontend && npm run dev"

pause
