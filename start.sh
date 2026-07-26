#!/bin/bash
# ============================================================
# Script de démarrage BiocarryLife
# Lance MySQL puis le serveur PHP
# ============================================================

set -e

MYSQL_DATA=/home/runner/mysql-data
MYSQL_RUN=/home/runner/mysql-run
MYSQL_LOGS=/home/runner/mysql-logs

mkdir -p "$MYSQL_DATA" "$MYSQL_RUN" "$MYSQL_LOGS"

# Initialiser MySQL si nécessaire
if [ ! -f "$MYSQL_DATA/ibdata1" ]; then
  echo "▶ Initialisation de MySQL..."
  mysqld --initialize-insecure \
    --datadir="$MYSQL_DATA" \
    --user="$(whoami)" 2>&1
  echo "✓ MySQL initialisé"
fi

# Arrêter MySQL si déjà lancé
pkill -f "mysqld.*$MYSQL_DATA" 2>/dev/null || true
sleep 1

# Lancer MySQL en arrière-plan
echo "▶ Démarrage de MySQL..."
mysqld \
  --datadir="$MYSQL_DATA" \
  --socket="$MYSQL_RUN/mysql.sock" \
  --port=3306 \
  --bind-address=127.0.0.1 \
  --skip-log-bin \
  --user="$(whoami)" \
  --log-error="$MYSQL_LOGS/error.log" &

MYSQL_PID=$!
echo "  MySQL PID=$MYSQL_PID"

# Attendre que MySQL soit prêt (max 30s)
echo "▶ Attente MySQL..."
for i in $(seq 1 30); do
  if mysql -u root --socket="$MYSQL_RUN/mysql.sock" -e "SELECT 1;" >/dev/null 2>&1; then
    echo "✓ MySQL prêt (${i}s)"
    break
  fi
  sleep 1
done

# Créer la base de données et l'utilisateur si inexistants
mysql -u root --socket="$MYSQL_RUN/mysql.sock" << 'ENDSQL' 2>/dev/null || true
CREATE DATABASE IF NOT EXISTS biocarrylife CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'biocarry'@'127.0.0.1' IDENTIFIED BY 'BioCarry@2026!';
GRANT ALL PRIVILEGES ON biocarrylife.* TO 'biocarry'@'127.0.0.1';
FLUSH PRIVILEGES;
ENDSQL

# Importer le schéma si la table admins n'existe pas encore
TABLE_EXISTS=$(mysql -u root --socket="$MYSQL_RUN/mysql.sock" biocarrylife -e "SHOW TABLES LIKE 'admins';" 2>/dev/null | wc -l)
if [ "$TABLE_EXISTS" -lt 2 ]; then
  echo "▶ Importation du schéma SQL..."
  mysql -u root --socket="$MYSQL_RUN/mysql.sock" biocarrylife < /home/runner/workspace/database.sql 2>&1 || true
  echo "✓ Schéma importé"
fi

echo "✓ Base de données prête"

# Démarrer le serveur PHP
echo "▶ Démarrage du serveur PHP sur le port 5000..."
exec php -S 0.0.0.0:5000 -t /home/runner/workspace router.php
