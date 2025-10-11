#!/bin/bash
# General setup script for Figarts Skeleton Plugin
# 
# Usage: bash setup.sh

set -e

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${BLUE}🚀 Setting up Figarts Skeleton Plugin${NC}\n"

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo -e "${YELLOW}⚠️  Composer not found. Please install Composer first.${NC}"
    exit 1
fi

echo -e "${GREEN}✓${NC} Composer found"

# Install dependencies
echo -e "${BLUE}📦 Installing dependencies...${NC}"
composer install

echo -e "${GREEN}✓${NC} Dependencies installed"

# Run code standards check
echo -e "${BLUE}🔍 Checking code standards...${NC}"
composer check

echo -e "${GREEN}✓${NC} Code standards passed"

# Run unit tests
echo -e "${BLUE}🧪 Running unit tests...${NC}"
composer test:unit

echo -e "${GREEN}✓${NC} Unit tests passed"

# Check if WordPress tests are available
if [ -d "tmp/wordpress-tests-lib" ]; then
    echo -e "${BLUE}🔗 Running WordPress integration tests...${NC}"
    composer test:wordpress
    echo -e "${GREEN}✓${NC} WordPress tests passed"
else
    echo -e "${YELLOW}⚠️  WordPress test suite not found.${NC}"
    echo -e "   To set up WordPress tests, run:"
    echo -e "   ${GREEN}TMPDIR='./tmp' bash bin/install-wp-tests.sh wordpress_test root '' localhost latest${NC}"
fi

echo -e "\n${GREEN}🎉 Setup complete!${NC}\n"

echo -e "${BLUE}📝 Available Commands:${NC}"
echo -e "   ${GREEN}composer test${NC}            # Fast unit tests"
echo -e "   ${GREEN}composer test:wordpress${NC}  # WordPress integration tests"
echo -e "   ${GREEN}composer test:all${NC}        # Run all tests"
echo -e "   ${GREEN}composer check${NC}          # Check code standards"
echo -e "   ${GREEN}composer fix${NC}            # Fix code standards\n"

echo -e "${BLUE}📖 Documentation:${NC}"
echo -e "   ${GREEN}cat README.md${NC}            # Full documentation\n"

echo -e "${GREEN}Happy coding! 🚀${NC}\n"
