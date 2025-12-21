# Environment & Setup Log

## 1. System Overview
- **OS**: Ubuntu Linux (approx. based on paths)
- **Web Server**: Apache
- **Database**: MySQL/MariaDB
- **PHP**: Installed

## 2. WordPress Installation
- **Location**: `/var/www/html/cssinsights`
- **URL**: `http://cssinsights.local`
- **Admin**: `http://cssinsights.local/wp-admin`

## 3. Database Credentials (Reference)
*As per Epic 1 Plan (Verify actuals if different)*
- **DB Name**: `cssinsights_local`
- **User**: `cssuser`
- **Password**: [User defined]

## 4. Project Structure (Local)
- **Project Root**: `~/projects/cssinsights`
- **Theme Source**: `~/projects/cssinsights/wp-content/themes/cssinsights-theme`
- **Docs**: `~/projects/cssinsights/docs`

## 5. Deployment / Sync
- Theme files are deployed to `/var/www/html/cssinsights/wp-content/themes/cssinsights-theme`.
- currently manually copied or symlinked.

## 6. VHost Configuration
- **Domain**: `cssinsights.local`
- **DocumentRoot**: `/var/www/html/cssinsights`
