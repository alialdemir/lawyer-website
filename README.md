# WordPress Theme Development

This project contains a custom WordPress theme developed locally using Docker.

## Project Structure

```
lawyer-website/
├── src/                 # Custom WordPress theme
└── wordpress-project/
    ├── docker-compose.yml
    ├── themes/
    └── ...
```

## Requirements

- Docker Desktop
- Docker Compose
- WordPress running in Docker

## Install Theme

Copy the custom theme into the WordPress themes directory.

```bash
cp -r /lawyer-website/src \
/lawyer-website/wordpress-project/themes/
```

## Restart WordPress

After copying the theme, restart the WordPress container.

```bash
cd /lawyer-website/wordpress-project
docker-compose restart wordpress
```

## Enable the Theme

1. Open **http://localhost:8080/wp-admin**
2. Log in to the WordPress admin panel.
3. Go to **Appearance → Themes**.
4. Activate **My Theme**.

## Development Workflow

Whenever you make changes to the theme:

```bash
cp -r /lawyer-website/src \
/lawyer-website/wordpress-project/themes/

cd /lawyer-website/wordpress-project
docker-compose restart wordpress
```

## Useful Commands

Restart WordPress:

```bash
docker-compose restart wordpress
```

Stop containers:

```bash
docker-compose down
```

Start containers:

```bash
docker-compose up -d
```

View logs:

```bash
docker-compose logs -f wordpress
```