#!/bin/sh
mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" <<SQL
CREATE USER IF NOT EXISTS 'grafana_ro'@'%' IDENTIFIED BY '${GRAFANA_DB_PASSWORD}';
GRANT SELECT ON librenms.* TO 'grafana_ro'@'%';
FLUSH PRIVILEGES;
SQL
