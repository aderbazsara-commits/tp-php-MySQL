#!/usr/bin/env bash
# Usage : ./push.sh https://github.com/<utilisateur>/php-mysql-tps.git
set -e
git remote add origin "$1" 2>/dev/null || git remote set-url origin "$1"
git push -u origin --all
