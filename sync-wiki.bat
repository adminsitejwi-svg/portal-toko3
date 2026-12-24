@echo off
rem Sinkron otomatis Wiki NOC dari wiki.jwi.id (token di .env: wiki.tokenId, wiki.tokenSecret).
rem Jadwalkan tiap 10 menit (jalankan sekali di CMD):
rem   schtasks /Create /TN "Portal Wiki Sync" /SC MINUTE /MO 10 /TR "wscript.exe C:\xampp\htdocs\portal-toko3\sync-wiki.vbs"
rem Hapus jadwal: schtasks /Delete /TN "Portal Wiki Sync" /F
rem Log: writable\logs\wiki-sync.log (hanya hasil terakhir)
cd /d "%~dp0"
echo ===== %date% %time% > writable\logs\wiki-sync.log
"C:\xampp\php\php.exe" spark wiki:sinkron >> writable\logs\wiki-sync.log 2>&1
