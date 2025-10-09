#!/bin/bash

# Figarts Skeleton Lite Setup Script
# This script helps customize the lite skeleton plugin for your project

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}🚀 Figarts Skeleton Lite Setup${NC}"
echo "=================================="

# Get user input
read -p "Enter your plugin name (e.g., My Awesome Plugin): " PLUGIN_NAME
read -p "Enter your plugin slug (e.g., my-awesome-plugin): " PLUGIN_SLUG
read -p "Enter your namespace (e.g., MyCompany\\MyPlugin): " NAMESPACE
read -p "Enter your constant prefix (e.g., MY_PLUGIN): " CONSTANT_PREFIX
read -p "Enter your author name: " AUTHOR_NAME
read -p "Enter your author email: " AUTHOR_EMAIL
read -p "Enter your author URL: " AUTHOR_URL

# Convert namespace to use backslashes
NAMESPACE=$(echo $NAMESPACE | sed 's/\\/\\\\/g')

echo -e "\n${YELLOW}📝 Updating files...${NC}"

# Update main plugin file
if [ -f "figarts-skeleton.php" ]; then
    sed -i.bak "s/Plugin Name: Figarts Skeleton/Plugin Name: $PLUGIN_NAME/g" figarts-skeleton.php
    sed -i.bak "s/Text Domain: figarts-skeleton/Text Domain: $PLUGIN_SLUG/g" figarts-skeleton.php
    sed -i.bak "s/Author: Figarts/Author: $AUTHOR_NAME/g" figarts-skeleton.php
    sed -i.bak "s|Author URI: https://figarts.com|Author URI: $AUTHOR_URL|g" figarts-skeleton.php
    rm figarts-skeleton.php.bak
fi

# Update constants in main plugin file
if [ -f "figarts-skeleton.php" ]; then
    echo "Updating constants: FIGARTS_SKELETON_ -> ${CONSTANT_PREFIX}_"
    sed -i.bak "s/FIGARTS_SKELETON_/${CONSTANT_PREFIX}_/g" figarts-skeleton.php
    sed -i.bak "s/figarts-skeleton/$PLUGIN_SLUG/g" figarts-skeleton.php
    rm -f figarts-skeleton.php.bak
    echo "Constants updated. Checking result:"
    grep "^define" figarts-skeleton.php | head -2
fi

# Update constant references in all PHP files
echo "Updating constant references throughout the project..."
find . -name "*.php" -type f -exec sed -i.bak "s/FIGARTS_SKELETON_/${CONSTANT_PREFIX}_/g" {} \;

# Update namespace in all PHP files
find . -name "*.php" -type f -exec sed -i.bak "s/namespace Figarts\\\\Skeleton/namespace $NAMESPACE/g" {} \;
find . -name "*.php" -type f -exec sed -i.bak "s/use Figarts\\\\Skeleton/use $NAMESPACE/g" {} \;
find . -name "*.php" -type f -exec sed -i.bak "s/\\\\Figarts\\\\Skeleton\\\\Application/\\\\$NAMESPACE\\\\Application/g" {} \;
find . -name "*.php" -type f -exec sed -i.bak "s/\\\\Figarts\\\\Skeleton/\\\\$NAMESPACE/g" {} \;

# Remove backup files
find . -name "*.bak" -type f -delete

# Update config file
if [ -f "config/app.php" ]; then
    sed -i.bak "s/'name' => 'Figarts Skeleton'/'name' => '$PLUGIN_NAME'/g" config/app.php
    sed -i.bak "s/'namespace' => 'Figarts\\\\\\\\Skeleton'/'namespace' => '$NAMESPACE'/g" config/app.php
    rm config/app.php.bak
fi

# Update README
if [ -f "README.md" ]; then
    sed -i.bak "s/# Figarts Skeleton Plugin - Lite Version/# $PLUGIN_NAME/g" README.md
    sed -i.bak "s/figarts-skeleton/$PLUGIN_SLUG/g" README.md
    rm README.md.bak
fi

# Update composer.json
if [ -f "composer.json" ]; then
    sed -i.bak "s/\"name\": \"figarts\/skeleton-plugin\"/\"name\": \"$PLUGIN_SLUG\/plugin\"/g" composer.json
    sed -i.bak "s/\"description\": \"A premium modern WordPress skeleton plugin with Laravel-inspired architecture for Figarts projects.\"/\"description\": \"$PLUGIN_NAME\"/g" composer.json
    sed -i.bak "s/\"authors\": \[/\"authors\": [\n        {\n            \"name\": \"$AUTHOR_NAME\",\n            \"email\": \"$AUTHOR_EMAIL\"\n        },/g" composer.json
    sed -i.bak "s/\"Figarts\\\\\\\\Skeleton\\\\\\\\\": \"app\/\"/\"$NAMESPACE\\\\\\\\\": \"app\/\"/g" composer.json
    rm composer.json.bak
fi

# Rename main plugin file
if [ -f "figarts-skeleton.php" ]; then
    mv figarts-skeleton.php "$PLUGIN_SLUG.php"
fi

# Update any remaining references
find . -name "*.php" -type f -exec sed -i.bak "s/figarts-skeleton/$PLUGIN_SLUG/g" {} \;
find . -name "*.md" -type f -exec sed -i.bak "s/figarts-skeleton/$PLUGIN_SLUG/g" {} \;
find . -name "*.json" -type f -exec sed -i.bak "s/figarts-skeleton/$PLUGIN_SLUG/g" {} \;

# Remove backup files
find . -name "*.bak" -type f -delete

# Run composer install
echo -e "\n${BLUE}📦 Running composer install...${NC}"
if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader
    echo -e "${GREEN}✅ Composer dependencies installed${NC}"
else
    echo -e "${YELLOW}⚠️  Composer not found. Please run 'composer install' manually.${NC}"
fi

echo -e "\n${GREEN}✅ Setup complete!${NC}"
echo -e "\n${YELLOW}📋 Summary:${NC}"
echo "Plugin Name: $PLUGIN_NAME"
echo "Plugin Slug: $PLUGIN_SLUG"
echo "Namespace: $NAMESPACE"
echo "Constant Prefix: $CONSTANT_PREFIX"
echo "Author: $AUTHOR_NAME"
echo "Author Email: $AUTHOR_EMAIL"
echo "Author URL: $AUTHOR_URL"

echo -e "\n${BLUE}🎉 Your lite skeleton plugin is ready!${NC}"
echo "You can now start developing your WordPress plugin with Laravel-inspired architecture."
echo -e "\n${YELLOW}💡 Next steps:${NC}"
echo "1. Create your service providers in app/Providers/"
echo "2. Add your services in app/Services/"
echo "3. Register your providers in app/Application.php"
