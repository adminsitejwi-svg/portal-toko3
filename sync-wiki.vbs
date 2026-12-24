' Menjalankan sync-wiki.bat tanpa jendela CMD (dipakai Task Scheduler).
Set fso = CreateObject("Scripting.FileSystemObject")
CreateObject("WScript.Shell").Run """" & fso.GetParentFolderName(WScript.ScriptFullName) & "\sync-wiki.bat""", 0, True
