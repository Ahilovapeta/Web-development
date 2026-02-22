mysql -u root -p 

CREATE DATABASE webdip_performance;

CREATE USER 'WebDiP_perform'@'localhost' IDENTIFIED BY 'FOI';

GRANT DELETE, INSERT, SELECT, UPDATE
  ON `webdip_performance`.*
  TO 'WebDiP_perform'@'localhost' IDENTIFIED BY 'FOI';

exit - izlaz iz MySQL

mysql -u root -p webdip_performance < world.sql
mysql -u root -p webdip_performance < WebDiP_korisnici.sql
