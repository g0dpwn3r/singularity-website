# Singularity Website

This repository contains the Singularity website (Laravel) and a simple Docker Compose setup for local development.

## Quick start (development)

1. Build and start containers:

```bash
# from repository root
docker-compose up --build -d
```

2. If you see a permission error about `storage/logs` not existing, create it and ensure it's writable by the PHP container. The easiest way (development) is to create it from inside the app container:

```bash
# create logs dir inside container (runs as root when used with -u 0)
docker exec -u 0 laravel_app bash -lc "mkdir -p /var/www/storage/logs && chmod -R 0777 /var/www/storage"
```

Or on the host (requires sudo):

```bash
sudo chown -R $(id -u):$(id -g) ./storage
chmod -R 0755 ./storage
```

3. Visit http://localhost in your browser.

## Useful commands

- Tail nginx logs from the webserver container:

```bash
docker logs -f laravel_webserver
```

- Tail PHP-FPM logs from the app container:

```bash
docker exec -it laravel_app bash -lc "tail -f /var/www/storage/logs/laravel.log"
```

## Notes

- The repository's `docker-compose.yml` mounts the project directory into containers. File ownership between host and container can cause permission issues for the `storage` and `bootstrap/cache` directories. For development we recommend permissive permissions to avoid friction; in production, set stricter ownership and permissions.

- If you want containers to create files as your host user, add `user: "${UID}:${GID}"` to the `app` service in `docker-compose.yml` and export `UID` and `GID` in your shell before starting containers.

## License

This project is provided under the MIT License. See the `LICENSE` file for details.
