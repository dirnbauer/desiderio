#!/usr/bin/env bash
# Resolve Desiderio independently of any host TYPO3 installation or local lock.
set -euo pipefail
cd "$(dirname "$0")/../.."
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
tar --exclude='Build/Functional/document-root/typo3temp' -cf - \
    Build Classes Configuration ContentBlocks Resources Tests composer.json ext_*.php ext_tables.sql \
    | tar -xf - -C "$work"
cd "$work"
# The parent lab excludes Build/Functional from its DDEV sync.
mkdir -p Build/Functional/document-root
touch Build/Functional/document-root/index.php
export PHP="${PHP:-php}"
composer_bin=$(command -v composer)
filter='AddressCacheTagsTest|JobLocationsCacheTagsTest'
"$PHP" "$composer_bin" update --no-interaction --no-progress --prefer-dist
"$PHP" -r '
    require "vendor/autoload.php";
    foreach (["friendsoftypo3/tt-address", "itx/jobapplications"] as $package) {
        if (Composer\InstalledVersions::isInstalled($package)) {
            throw new RuntimeException("Expected $package to be absent in the standalone install.");
        }
    }
'
Build/Scripts/runFunctionalTests.sh --filter "$filter" --fail-on-empty-test-suite --display-skipped
"$PHP" "$composer_bin" require --dev --no-interaction --no-progress --prefer-dist \
    'friendsoftypo3/tt-address:^10.0.1' 'itx/jobapplications:^5.1.2'
Build/Scripts/runFunctionalTests.sh --filter "$filter" --fail-on-empty-test-suite --fail-on-skipped
