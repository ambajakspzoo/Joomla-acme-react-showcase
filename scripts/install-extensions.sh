#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
COMPOSE="docker compose -f $ROOT/compose.yaml"
install_package() {
  local package="$1"
  echo "Installing $package..."
  $COMPOSE exec -T joomla bash -c "
    cp /packages/$package /var/www/html/tmp/
    chown www-data:www-data /var/www/html/tmp/$package
    php /var/www/html/cli/joomla.php extension:install --path=/var/www/html/tmp/$package
  "
}
"$ROOT/scripts/build-packages.sh"
$COMPOSE up -d --force-recreate joomla
for i in $(seq 1 60); do
  $COMPOSE exec -T joomla test -f /var/www/html/configuration.php && break
  [ "$i" -eq 60 ] && echo "Timed out" >&2 && exit 1
  sleep 5
done
for package in com_hero.zip com_services.zip com_testimonials.zip com_pricing.zip com_blog.zip com_locations.zip mod_hero.zip mod_cta.zip mod_features.zip mod_newsletter.zip mod_partners.zip mod_hours.zip plg_system_acmeboot.zip plg_content_acmecta.zip plg_system_acmeseo.zip plg_content_acmeaside.zip plg_system_acmecors.zip plg_content_acmegallery.zip; do install_package "$package"; done
$COMPOSE exec -T db mysql -ujoomla -pjoomla joomla -e \
  "UPDATE joom_extensions SET enabled=1 WHERE element IN ('acmeboot','acmecta','acmeseo','acmeaside','acmecors','acmegallery');" 2>/dev/null || true
"$ROOT/scripts/configure-site.sh"
echo "Site: http://localhost:8081"
echo "Admin: admin / admin12345678"
