@echo off
rem Щодобове резервне копіювання БД zoofarm у Windows (Планувальник завдань, щодня о 02:30)
set MYSQL_BIN="C:\Program Files\MySQL\MySQL Server 8.0\bin"
set DIR=D:\backup\zoofarm
set STAMP=%date:~6,4%-%date:~3,2%-%date:~0,2%
if not exist %DIR% mkdir %DIR%
%MYSQL_BIN%\mysqldump --defaults-extra-file=C:\zoofarm\backup.cnf --single-transaction --routines --triggers --events --no-tablespaces --databases zoofarm zoofarm_secure > %DIR%\zoofarm_%STAMP%.sql
forfiles /p %DIR% /m zoofarm_*.sql /d -14 /c "cmd /c del @path"
