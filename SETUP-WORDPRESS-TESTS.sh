#!/bin/bash
# Quick setup script for WordPress integration tests
# 
# Usage: bash SETUP-WORDPRESS-TESTS.sh [db_user] [db_password]

set -e

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

DB_USER=${1:-root}
DB_PASS=${2:-}
DB_NAME="wordpress_test"
DB_HOST="localhost"
TMPDIR="./tmp"

echo -e "${BLUE}🚀 Setting up WordPress Integration Tests with Pest${NC}\n"

# Check if MySQL is running
if ! command -v mysql &> /dev/null; then
    echo -e "${YELLOW}⚠️  MySQL client not found. Please install MySQL first.${NC}"
    exit 1
fi

echo -e "${GREEN}✓${NC} MySQL client found"

# Check if script exists
if [ ! -f "bin/install-wp-tests.sh" ]; then
    echo -e "${YELLOW}⚠️  Installation script not found!${NC}"
    exit 1
fi

echo -e "${GREEN}✓${NC} Installation script found\n"

# Make script executable
chmod +x bin/install-wp-tests.sh

echo -e "${BLUE}📥 Installing WordPress test suite...${NC}"
echo -e "   Database: ${DB_NAME}"
echo -e "   User: ${DB_USER}"
echo -e "   Host: ${DB_HOST}\n"

# Run installation (install to local ./tmp directory)
TMPDIR="$TMPDIR" bash bin/install-wp-tests.sh "$DB_NAME" "$DB_USER" "$DB_PASS" "$DB_HOST" latest

echo -e "\n${GREEN}✅ WordPress test suite installed!${NC}\n"

# Run unit tests first
echo -e "${BLUE}🧪 Running unit tests (fast)...${NC}"
composer test:unit

# Run WordPress integration tests
echo -e "\n${BLUE}🔗 Running WordPress integration tests...${NC}"
composer test:wordpress

echo -e "\n${GREEN}🎉 All tests passed!${NC}\n"

echo -e "${BLUE}📝 Quick Reference:${NC}"
echo -e "   ${GREEN}composer test${NC}            # Fast unit tests (0.2s)"
echo -e "   ${GREEN}composer test:wordpress${NC}  # WordPress integration (5-10s)"
echo -e "   ${GREEN}composer test:all${NC}        # Run everything\n"

echo -e "${BLUE}📖 Documentation:${NC}"
echo -e "   ${GREEN}cat PEST-WORDPRESS-TESTS.md${NC}  # Full guide"
echo -e "   ${GREEN}cat QUICK-START-TESTS.md${NC}     # Quick reference\n"

echo -e "${GREEN}Happy Testing with Pest! 🚀${NC}\n"

