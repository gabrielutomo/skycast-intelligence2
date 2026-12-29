# SkyCast Intelligence

**Rainfall & Flood Risk Prediction System for Bandar Lampung** powered by **Laravel 12**, **Supabase PostgreSQL**, and a custom **Weighted K-Nearest Neighbors (KNN)** engine trained on **BMKG 2025** meteorological data.

- **Live App:** https://skycast-intelligence2.vercel.app
- **Repository:** https://github.com/gabrielutomo/skycast-intelligence2

---

## Overview

SkyCast Intelligence is a full-stack weather analytics and rainfall forecasting web application built for **20 districts (*kecamatan*) in Bandar Lampung, Indonesia**. It combines historical daily climate observations from BMKG with a distance-weighted KNN prediction model to estimate rainfall intensity, weather conditions, and flood risk levels—alongside interactive data visualizations and automated PDF/Excel reporting.

---

## Key Features

- **Interactive Analytics Dashboard**
  - Monthly actual vs. predicted rainfall comparison charts powered by **Chart.js**.
  - High-risk flood area monitoring, real-time hourly rainfall summaries, and weather station status cards.
  - Location-aware micro-climate view with manual district selection across 20 Bandar Lampung districts.
- **Weighted K-Nearest Neighbors (KNN) Prediction**
  - Predicts daily rainfall (mm), weather condition (`Cerah`, `Cerah Panas`, `Berawan`, `Hujan Ringan`, `Hujan Sedang`, `Hujan Lebat`), confidence score, and flood risk level.
  - Supports both **custom meteorological inputs** (temperature, humidity, wind speed, configurable $K \in \{3, 5, 7, 9\}$) and **automatic climatological baselines** derived from historical BMKG 2025 averages per month and district.
  - Displays full **Nearest Neighbors transparency** (historical dates, station/district sources, and Euclidean distances) and hourly breakdown forecasts.
  - Persists prediction history to PostgreSQL (`predictions` table).
- **Automated Reporting & Data Export**
  - Generates formatted landscape/portrait **PDF reports** via `barryvdh/laravel-dompdf`.
  - Exports structured **Excel (`.xlsx`)** and CSV reports via `maatwebsite/excel`.
- **Authentication & Database Security**
  - Session-based authentication backed by PostgreSQL (`sessions` table) and Bcrypt password hashing.
  - Reverse-proxy trust middleware for HTTPS deployments and **Row Level Security (RLS)** enabled on all public Supabase tables.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| **Backend Framework** | Laravel 12 (PHP 8.2 / 8.3) |
| **Database** | Supabase (PostgreSQL 17, Session Pooler + RLS) |
| **Machine Learning** | Custom Weighted KNN in PHP (`App\Models\KnnAlgorithm`) |
| **Frontend & UI** | Laravel Blade, Tailwind CSS, Font Awesome, Material Icons |
| **Data Visualization** | Chart.js |
| **Document Export** | DomPDF (`barryvdh/laravel-dompdf`), Maatwebsite Excel (`maatwebsite/excel`) |
| **Deployment** | Vercel Serverless (`vercel-php@0.7.4`, Singapore `sin1`) & Docker (`Dockerfile`, `render.yaml`) |

---

## How the KNN Algorithm Works

Implemented in [`app/Models/KnnAlgorithm.php`](app/Models/KnnAlgorithm.php) and orchestrated by [`app/Http/Controllers/PredictionController.php`](app/Http/Controllers/PredictionController.php):

1. **Historical Training Dataset**
   - Loads historical meteorological records from `rainfall_data` and **365 daily BMKG 2025 observations** from `weather_data` (*Stasiun Meteorologi Maritim Panjang*, WMO ID `96293`).
2. **Min-Max Normalization**
   - Scales numerical features (`temperature_c`, `humidity_percent`, `wind_speed_kmh`, and optional elevation/slope) into $[0, 1]$ based on the observed training range.
3. **Weighted Euclidean Distance + Cyclical Month Similarity**
   - Computes weighted distance across active features plus cyclical month distance:
     $$\text{month\_dist} = \frac{\min(|m_1 - m_2|, 12 - |m_1 - m_2|)}{6}$$
4. **Inverse-Distance Weighting ($1/d$)**
   - Selects the top $K$ nearest neighbors and computes predicted rainfall using inverse-distance weighting, along with a distance-based confidence score ($100 \cdot e^{-1.5\bar{d}}$) and flood risk estimation.

---

## Dataset Coverage

- **365 daily BMKG observations (Jan–Dec 2025):** Minimum/maximum/average temperature (`tn`, `tx`, `tavg`), average relative humidity (`rh_avg`), rainfall (`rr`), sunshine duration (`ss`), and wind speed/direction (`ff_avg`, `ff_x`, `ddd_car`).
- **20 Bandar Lampung Districts:** Geolocation coordinates, area ($\text{km}^2$), population statistics, administrative centres, and baseline flood risk metadata.
- **10 Weather Stations:** Regional meteorological, climatological, and rainfall monitoring stations across Lampung.

---

## Project Structure

```text
├── api/
│   └── index.php                 # Vercel serverless entry point (/tmp storage setup)
├── app/
│   ├── Exports/RainfallExport.php
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── ExportController.php
│   │   └── PredictionController.php
│   └── Models/
│       ├── KnnAlgorithm.php      # Weighted KNN rainfall & flood risk engine
│       ├── Prediction.php
│       ├── RainfallData.php
│       └── WeatherData.php
├── database/
│   ├── migrations/               # Cross-DB compatible Laravel + PostgreSQL migrations
│   └── seeders/                  # BMKG 2025 monthly seeders, districts, stations, users
├── resources/views/
│   ├── dashboard.blade.php
│   └── layouts/predictions/knn.blade.php
├── Dockerfile                    # PHP 8.2 Apache + pdo_pgsql + gd + zip
├── docker-start.sh               # Dynamic $PORT startup & migration script
├── render.yaml                   # Render Blueprint configuration
└── vercel.json                   # Vercel Serverless PHP config (sin1 region)
```

---

## Local Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/gabrielutomo/skycast-intelligence2.git
   cd skycast-intelligence2
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your PostgreSQL / Supabase Session Pooler credentials (`DB_CONNECTION=pgsql`, `DB_PORT=5432`, `DB_SSLMODE=require`).

4. **Run migrations & seeders**
   ```bash
   php artisan migrate --seed
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

---

## Deployment

### Vercel (Serverless PHP + Supabase)
- Configured via [`vercel.json`](vercel.json) (`vercel-php@0.7.4`, `regions: ["sin1"]` to co-locate with Singapore Supabase, `outputDirectory: "public"`).
- Set `APP_KEY`, `APP_URL`, and `DB_PASSWORD` in **Vercel Project Settings → Environment Variables**.

### Docker (Render / Self-Hosted)
- Build and run using [`Dockerfile`](Dockerfile) and [`docker-start.sh`](docker-start.sh) (supports dynamic `$PORT` and automated `php artisan migrate --force`).

---

## License

This project is open-sourced under the [MIT License](https://opensource.org/licenses/MIT).
