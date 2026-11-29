$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$php = 'C:\xampp\php\php.exe'
$mysql = 'C:\xampp\mysql\bin\mysql.exe'

Get-ChildItem -Path $root -Recurse -Filter '*.php' | ForEach-Object {
  & $php -l $_.FullName
  if ($LASTEXITCODE -ne 0) { throw "PHP syntax check failed: $($_.FullName)" }
}

$checks = Get-Content (Join-Path $root 'database\acceptance_checks.sql') -Raw
$results = $checks | & $mysql -u root --batch --skip-column-names truck_rental
if ($LASTEXITCODE -ne 0) { throw 'Database checks failed to run. Import the schema/migration and check the MySQL connection.' }
if (@($results | Where-Object { $_ -ne '0' }).Count -gt 0) {
  throw "Integrity checks returned non-zero values: $($results -join ', ')"
}
Write-Output 'PHP syntax and rental integrity checks passed.'
