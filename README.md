# Reading World

Comunidad literaria online: descubre libros, sigue noticias del mundo editorial, reserva citas con autores y gestiona tu perfil de lectora/lector.

> **Estado: en desarrollo.** La portada, la conexión a base de datos y la navegación ya funcionan; las vistas de noticias, citas y perfil están planificadas (estructura de datos lista en PHP) pero aún no implementadas.

## Stack

- **PHP** (vanilla, sin framework) — includes/views con PDO para acceso a datos
- **MySQL** — vía PDO (`includes/db.php`)
- **Bootstrap 5** + Bootstrap Icons + Font Awesome (CDN)
- Google Fonts: Cinzel, Playfair Display, Merriweather

## Estructura

```
reading_world/
├── index.php              # Portada: hero, estadísticas y accesos a las secciones
├── includes/
│   ├── db.php             # Conexión PDO a MySQL
│   └── navbar.php         # Navegación común
├── views/
│   ├── news.php           # Noticias literarias — pendiente
│   ├── appointments.php   # Reserva de citas con autores — pendiente
│   └── profile.php        # Perfil de usuario — pendiente
└── assets/images/         # Portadas de libros
```

## En progreso

- [x] Portada y navegación
- [x] Conexión a MySQL (PDO)
- [ ] Noticias literarias
- [ ] Gestión de citas con autores
- [ ] Perfil de usuario y preferencias de lectura
- [ ] Registro e inicio de sesión

## Cómo ejecutarlo en local

1. Crea una base de datos MySQL llamada `reading_world`.
2. Ajusta las credenciales en `includes/db.php` si no usas `root` sin contraseña en `localhost`.
3. Sirve la carpeta `reading_world/` con PHP (por ejemplo `php -S localhost:8000` desde ese directorio).

## Autora

Saray Ortiz Cordero — [github.com/sarayortizcordero](https://github.com/sarayortizcordero)
