@echo off
rem Sinkron otomatis NetMon ZTE (ONU & redaman semua OLT lewat SSH ke database).
rem Jadwalkan di Windows Task Scheduler tiap 5 menit, contoh (jalankan sekali di CMD):
rem   schtasks /Create /TN "Portal NetMon ZTE Sync" /SC MINUTE /MO 5 /TR "C:\xampp\htdocs\portal-toko3\sync-netmon-zte.bat"
rem Hapus jadwal:
rem   schtasks /Delete /TN "Portal NetMon ZTE Sync" /F
rem Log: writable\logs\netmonzte-sync.log
cd /d "%~dp0"
echo ===== %date% %time% >> writable\logs\netmonzte-sync.log
"C:\xampp\php\php.exe" spark netmonzte:sync >> writable\logs\netmonzte-sync.log 2>&1
