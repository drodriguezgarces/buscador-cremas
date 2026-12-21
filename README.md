# Buscador de cremas

Comparador de precios de cremas: recoge productos de tiendas online mediante web scraping para encontrar dónde está más barata cada una.

Es un proyecto personal para practicar Laravel.

## Estado actual

- [x] Base de datos SQLite con la tabla `stores`
- [x] Scraper de cremas hidratantes faciales de Primor
- [ ] Más tiendas
- [ ] Comparación de precios entre tiendas
- [ ] Interfaz de búsqueda

## Tecnologías

- PHP y Laravel
- SQLite

## Requisitos

- PHP (la versión mínima figura en `composer.json`)
- Composer

## Instalación

```bash
git clone https://github.com/drodriguezgarces/buscador-cremas.git
cd buscador-cremas
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Si `migrate` pregunta si quieres crear la base de datos SQLite, responde que sí.

## Configuración

El scraper se identifica ante las tiendas con un User-Agent que se define en `.env` y se lee desde `config/services.php`:

```env
SCRAPER_USER_AGENT="BuscadorCremas/1.0 (+https://github.com/drodriguezgarces/buscador-cremas)"
```

## Uso

```bash
php artisan scrape:primor
```

## Aviso

Proyecto con fines de aprendizaje, sin relación con las tiendas consultadas. Antes de usar el scraper, revisa el `robots.txt` y las condiciones de uso de cada web, y evita hacer peticiones masivas.