## Project Summary
**சிகரம் News (Sigaram News)** is an advanced Tamil news portal built with Laravel. It features a modern CMS, real-time news publishing, SEO optimization, and a mobile-responsive design tailored for Tamil readers.

## Tech Stack
- **Backend**: Laravel 12.x, PHP 8.5+
- **Database**: MySQL 9.x
- **CMS**: Filament v3 (Advanced Admin Panel)
- **Frontend**: Tailwind CSS, Blade/Livewire
- **Typography**: Tamil Unicode support with optimized fonts (e.g., Mukta Malar, Hind Madurai)
- **Caching**: File/Redis for performance

## Architecture
- **MVC Pattern**: Core logic in Models, Views, and Controllers.
- **Service/Repository Layer**: For complex news fetching and caching logic.
- **Media**: Laravel Media Library (optional) or custom storage for article images.

## User Preferences
- **Theme**: Red + White + Dark theme (Professional news style).
- **Layout**: Clean modern Tamil typography, news-card layout.
- **Performance**: Fast loading (<2s), lazy loading images.

## Project Guidelines
- **Tamil Support**: Ensure full Unicode support in all inputs and outputs.
- **SEO**: Auto-generate slugs, meta tags, and Open Graph data for all articles.
- **Responsive**: Mobile-first approach for all frontend views.

## Common Patterns
- **Filament Resources**: Used for managing categories, articles, and users.
- **Blade Components**: For reusable UI elements like news cards and tickers.
- **Livewire**: For interactive features like comments and infinite scroll.
