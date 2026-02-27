#!/bin/bash
# Test Suite para Task Manager Laravel
# Ejecutar dentro del contenedor: docker compose exec app bash /var/www/html/test-suite.sh

set -e

echo "=========================================="
echo "    Task Manager - Test Suite"
echo "=========================================="
echo ""

# Colores
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Contadores
PASSED=0
FAILED=0

# Función para test
test_step() {
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ PASS${NC}: $1"
        ((PASSED++))
    else
        echo -e "${RED}✗ FAIL${NC}: $1"
        ((FAILED++))
    fi
}

echo "[1/8] Verificando PHP..."
php -v > /dev/null 2>&1
test_step "PHP instalado"

echo ""
echo "[2/8] Verificando extensiones PHP..."
php -m | grep -q pdo_pgsql
test_step "Extensión pdo_pgsql"

php -m | grep -q zip
test_step "Extensión zip"

echo ""
echo "[3/8] Verificando Composer..."
composer --version > /dev/null 2>&1
test_step "Composer instalado"

echo ""
echo "[4/8] Verificando dependencias..."
[ -d "vendor" ]
test_step "Vendor directory existe"

echo ""
echo "[5/8] Verificando configuración Laravel..."
[ -f ".env" ]
test_step "Archivo .env existe"

php artisan --version > /dev/null 2>&1
test_step "Laravel CLI funciona"

echo ""
echo "[6/8] Verificando base de datos..."
php artisan migrate:status > /dev/null 2>&1
test_step "Conexión a PostgreSQL"

echo ""
echo "[7/8] Verificando rutas..."
php artisan route:list | grep -q "tasks.index"
test_step "Ruta tasks.index existe"

php artisan route:list | grep -q "api/tasks"
test_step "Ruta API /api/tasks existe"

echo ""
echo "[8/8] Verificando vistas..."
[ -f "resources/views/tasks/index.blade.php" ]
test_step "Vista index.blade.php existe"

echo ""
echo "=========================================="
echo "    RESULTADOS"
echo "=========================================="
echo -e "Pasados: ${GREEN}$PASSED${NC}"
echo -e "Fallidos: ${RED}$FAILED${NC}"
echo ""

if [ $FAILED -eq 0 ]; then
    echo -e "${GREEN}✓ TODOS LOS TESTS PASARON${NC}"
    exit 0
else
    echo -e "${RED}✗ ALGUNOS TESTS FALLARON${NC}"
    exit 1
fi
