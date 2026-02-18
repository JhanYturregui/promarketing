## DESCARGAR Y LEVANTAR EL PROYECTO

1. Descargar el proyecto:

```
git clone git@github.com:JhanYturregui/promarketing.git
```

2. Instalar dependencias

```
composer install
```

3. Crear un archivo .env basado en .env.template

4. Abrir docker desktop y en la raíz del proyecto levantar la bd

```
docker compose up -d --build
```

5. Correr las migraciones

```
php artisan migrate
```

6. Ejecutar el seeder para jugadores

```
php artisan db:seed --class=PlayerSeeder
```

7. Generar llave

```
php artisan key:generate
```

8. Levantar servidor de vite

```
npm install
npm run dev
```

9. Levantar el proyecto

```
php artisan serve
```
