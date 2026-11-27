Unregister-ScheduledTask -TaskName "UniSysServe" -Confirm:$false -ErrorAction SilentlyContinue
Register-ScheduledTask -TaskName "UniSysServe" `
  -Trigger (New-ScheduledTaskTrigger -AtLogOn) `
  -Action (New-ScheduledTaskAction -Execute "wscript.exe" -Argument '"C:\laragon\www\UniSys\serve.vbs"') `
  -Settings (New-ScheduledTaskSettingsSet -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries) `
  -RunLevel Highest `
  -Force
Write-Host "Done"
