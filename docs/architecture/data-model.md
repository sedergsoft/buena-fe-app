# Arquitectura de datos — Buena Fe

## 1. Objetivo

Definir el modelo lógico inicial del MVP antes de crear migraciones físicas. El backend será una API REST Yii2 con MySQL 8, InnoDB y utf8mb4.

## 2. Principios

- Separar contenido editorial, catálogo musical, eventos y recursos multimedia.
- Usar claves primarias BIGINT UNSIGNED y claves foráneas explícitas.
- Guardar fechas en UTC; presentar la zona horaria local en el cliente.
- Usar `slug` único para recursos públicos que necesiten URL estable.
- No almacenar archivos binarios en MySQL: guardar URL, tipo MIME, tamaño y metadatos.
- Mantener estado editorial (`draft`, `published`, `archived`) y marcas de creación/actualización.
- No guardar letras, audio, fotografías ni vídeos protegidos sin autorización. Priorizar enlaces a proveedores oficiales.

## 3. Entidades del MVP

### Administración
- `admin_users`: usuarios del panel, correo único, hash de contraseña, estado y último acceso.
- `admin_roles` y `admin_user_roles`: roles y asignaciones para separar permisos.

### Identidad artística
- `artists`: integrantes y artistas relacionados; nombre público, slug, biografía, imagen destacada y orden.
- `artist_profiles`: datos biográficos ampliados opcionales si el contenido editorial requiere separar perfiles.

### Música
- `albums`: título, slug, descripción, año, fecha de lanzamiento, portada, tipo y estado editorial.
- `tracks`: álbum, título, duración en segundos, número de pista, enlace externo y estado.
- `album_artists`: relación N:M entre álbumes y artistas.
- `track_artists`: relación N:M entre canciones y artistas.

### Contenido editorial
- `news`: título, slug, resumen, cuerpo, imagen, autor administrativo, fecha de publicación y estado.
- `news_categories` y `news_category_map`: clasificación de noticias.

### Eventos
- `events`: título, slug, descripción, recinto, ciudad, país, dirección, inicio/fin UTC, imagen, URL externa de entradas y estado.
- No procesar pagos ni vender entradas en el MVP; enlazar al proveedor autorizado.

### Multimedia
- `media_assets`: URL, proveedor, tipo (image/video/audio), MIME, texto alternativo, crédito, autorización/derechos, metadatos y estado.
- Las relaciones entre recursos y noticias, eventos, álbumes o artistas se gestionarán con tablas puente específicas para conservar integridad referencial.

## 4. Favoritos y preferencias

Los favoritos del MVP se guardarán localmente en Android (DataStore/Room), sin exigir registro. Si más adelante se habilita sincronización, se añadirán `users`, `user_favorites` y consentimiento de cuenta en una fase separada.

## 5. Índices y restricciones

- Índices únicos: `admin_users.email`, y `slug` de cada entidad pública.
- Índices: estado editorial + fecha de publicación; fecha de inicio de eventos; álbum + número de pista.
- Claves foráneas con reglas explícitas; evitar borrado en cascada de contenido publicado sin política editorial.
- Validar URLs externas y limitar esquemas a HTTPS.

## 6. API propuesta

- `GET /v1/health`
- `GET /v1/artists`, `GET /v1/artists/{slug}`
- `GET /v1/albums`, `GET /v1/albums/{slug}`
- `GET /v1/tracks`, `GET /v1/tracks/{id}`
- `GET /v1/news`, `GET /v1/news/{slug}`
- `GET /v1/events`, `GET /v1/events/{slug}`
- `GET /v1/media`

Los endpoints públicos devolverán únicamente contenido publicado. Las rutas administrativas requerirán autenticación y autorización, a implementar posteriormente.

## 7. Decisiones pendientes antes de migraciones

1. Confirmar si se requiere soporte multidioma en el primer lanzamiento.
2. Confirmar si el equipo autoriza alojar imágenes o solo enlazarlas.
3. Definir quién administra y valida los derechos de cada recurso.
4. Acordar política de borrado, archivo y auditoría editorial.

Este documento define el modelo lógico; no representa todavía migraciones ejecutables ni una base de datos desplegada.
