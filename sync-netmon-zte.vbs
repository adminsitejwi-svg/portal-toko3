' Menjalankan sync-netmon-zte.bat tanpa jendela CMD (dipakai Task Scheduler tiap 5 menit).
' Hapus jadwal: schtasks /Delete /TN "Portal NetMon ZTE Sync" /F
Set fso = CreateObject("Scripting.FileSystemObject")
CreateObject("WScript.Shell").Run """" & fso.GetParentFolderName(WScript.ScriptFullName) & "\sync-netmon-zte.bat""", 0, True
