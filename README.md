# Galería Nakano - Miku Nakano Community

Galería Nakano es una aplicación web dedicada a los fans de Miku Nakano, donde los usuarios pueden compartir, ver y gestionar imágenes relacionadas con este personaje. La plataforma permite a la comunidad subir sus propias imágenes, categorizarlas y darles "me gusta".

<img src="./resources/icon.webp" alt="Miku Nakano" width="100" height="100" />

## Características

- **Galería de imágenes**: Visualización de imágenes en una interfaz moderna y responsive.
- **Categorización**: Organización de imágenes por categorías (anime, manga, comunidad).
- **Sistema de likes**: Los usuarios pueden dar "me gusta" a sus imágenes favoritas.
- **Subida de imágenes**: Interfaz intuitiva para que los usuarios suban sus propias imágenes.
- **Panel de administración**: Gestión completa de imágenes con opciones para moderar contenido.
- **Diseño responsive**: Experiencia de usuario optimizada para dispositivos móviles y de escritorio.
- **Filtrado de contenido**: Opción para mostrar/ocultar contenido para adultos.
- **Sistema de compartir**: Comparte fácilmente las imágenes mediante url.

## Tecnologías utilizadas

- **Frontend**: HTML5, CSS3, JavaScript, TailwindCSS
- **Backend**: PHP
- **Base de datos**: MySQL
- **Librerías**: 
  - Tailwind CSS (para estilos)
  - BoxIcons (para iconografía)
  - Animate.css (para animaciones)
  - AOS - Animate On Scroll (para efectos de scroll)

## Requisitos

- PHP 8.0 o superior
- MySQL 8.0 o superior
- Servidor web (Apache, Nginx, etc.)

## Instalación

1. Clona este repositorio en tu servidor web local o remoto.
2. Importa el archivo `nakanodb.sql` en tu gestor de base de datos MySQL para crear la estructura necesaria.
3. Configura los parámetros de conexión a la base de datos en el archivo `config.php`:

```php
define('DB_HOST', 'tu_host');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('DB_NAME', 'nakanodb');
```

4. Asegúrate de que el directorio `imgns/` tenga permisos de escritura para permitir la subida de imágenes.
5. Accede a la aplicación a través de tu navegador web.

## Uso

### Para usuarios

1. **Explorar la galería**: Navega por las imágenes recientes desde la página principal.
2. **Filtrar por categorías**: Utiliza los filtros para ver imágenes específicas de anime, manga o comunidad.
3. **Subir imágenes**: Haz clic en el botón "Subir Imagen" para compartir tus propias imágenes.
4. **Dar like**: Marca tus imágenes favoritas con el botón de corazón.
5. **Ver detalles**: Haz clic en la imagen para ver más detalles sobre la imagen.
6. **Compartir**: Copia el enlace de la imagen para compartirla.

### Para administradores

1. **Acceder al panel**: Visita `/admin-login.php` e inicia sesión con tus credenciales de administrador.
2. **Gestionar imágenes**: Desde el panel de administración puedes editar o eliminar imágenes.
3. **Moderar contenido**: Controla qué imágenes son apropiadas para todo público.

## Estructura del proyecto

- `/` - Archivos principales de la aplicación
- `/api/` - Endpoints de la API para gestión de imágenes
- `/imgns/` - Directorio donde se almacenan las imágenes subidas
- `/resources/` - Recursos estáticos (CSS, JS, iconos)

## Licencia

Este proyecto está bajo la Licencia MIT. Consulta el archivo LICENSE para más detalles.

## Contacto

Esta aplicación ha sido desarrollada en PHP con el mayor cuidado posible. Sin embargo, si encuentras algún error o tienes sugerencias de mejora, no dudes en reportarlo o contactarme a través de [angel.sanchez.gom2008@outlook.com]. ¡Agradezco tus comentarios para seguir mejorando el proyecto!

---

*Galería Nakano - Creada por y para la comunidad de fans de Miku Nakano. - Versión 1.0 - AngelSg35395*