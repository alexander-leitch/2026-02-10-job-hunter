# Job Hunter 🔍

A premium Laravel-based tool to track job applications and discover new opportunities by scanning job boards against your target skills.

## Features
- **Dashboard**: Track your applications, status, and matched skills.
- **Job Sources**: Add custom search URLs for automated scanning.
- **Skill Management**: Configure the skills you want to highlight. Matches are highlighted automatically.
- **Scraper Service**: Extensible service to collect data from job boards.
- **Docker Ready**: Managed via Laravel Sail for easy local setup.

## Setup
1. **Start Containers**:
   ```bash
   ./vendor/bin/sail up -d
   ```
2. **Setup Database**:
   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```
3. **Access the App**:
   Visit [http://localhost:8081](http://localhost:8081)

## Usage
- Add your target skills in the **Skills** tab.
- Add search URLs from your favorite job boards in the **Sources** tab.
- Click **Scan New Jobs** to find opportunities matching your skills.

## Architecture
- **Framework**: Laravel 12
- **Database**: MySQL 8.4
- **Styling**: Vanilla CSS with modern aesthetics (glassmorphism, dark mode).
- **Service**: `JobScraperService` handles data collection and filtering.
