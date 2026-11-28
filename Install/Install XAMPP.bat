@rem Read XAMPP location from registry
set "xampp="
for /f "tokens=2,*" %%A in ('reg query "HKLM\SOFTWARE\xampp" /v Location 2^>nul ^| find /i "Location"') do set "xampp=%%B"

if not defined xampp (
   echo XAMPP location not found in registry: HKEY_LOCAL_MACHINE\SOFTWARE\xampp\Location
   pause
   exit /b 1
)

echo XAMPP location: %xampp%

if not exist "%xampp%\htdocs\IT Inventory" md "%xampp%\htdocs\IT Inventory"

robocopy "..\IT Inventory" "%xampp%\htdocs\IT Inventory" /MIR

C:\xampp\mysql\bin\mysql -u root -p < Install.sql

@pause