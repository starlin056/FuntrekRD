# FunTrek RD

Plataforma web para la comercialización y la gestión de servicios turísticos en República Dominicana. Reúne el catálogo de FunTrek RD, la gestión de reservas y las herramientas de operación de la agencia en una aplicación PHP.

- [Sitio público de FunTrek RD](https://funtrekrd.com/)
- [Manual técnico del proyecto](manual_tecnico_profesional.md)

## Funcionalidades

| Área | Alcance |
| --- | --- |
| Catálogo | Tours, excursiones y traslados, con fichas de paquetes y páginas de contacto e intermediarios. |
| Reservas | Selección de servicios individuales o desde el carrito, cantidades por tipo de pasajero y seguimiento desde el portal del cliente. |
| Operación | Gestión del catálogo, clientes, reservas, estados de pago y solicitudes de excursiones personalizadas. |
| Cotizaciones | Propuestas itemizadas con impuestos, vista imprimible y herramienta de carteles de bienvenida para aeropuertos. |
| Experiencia web | Diseño adaptable, selector de idioma, metadatos para buscadores y manifiesto de aplicación web progresiva. |

El carrito guarda la selección en la sesión del navegador. La confirmación de una reserva y el registro de su pago son estados distintos.

## Arquitectura

La aplicación usa un MVC propio. Apache entrega los recursos estáticos y dirige las rutas de la aplicación a `public/index.php`. El controlador frontal carga la configuración, inicia la sesión, resuelve la ruta y aplica el middleware de acceso. Los controladores coordinan los modelos MySQL/MariaDB y renderizan las vistas PHP.

```text
app/
  controllers/      Acciones del sitio, reservas y administración
  core/             Sesión, acceso, conexión PDO, carrito y correo
  helpers/          Utilidades de aplicación
  lang/             Recursos de idioma
  models/           Persistencia y consultas
  views/            Plantillas del sitio y los paneles
config/
  config.sample.php Plantilla de configuración
public/
  index.php         Entrada de la aplicación
  assets/           Estilos, scripts, imágenes y archivos públicos
  .htaccess         Reescritura de rutas para el entorno local
  PROD.htaccess     Plantilla de reglas para producción
  manifest.json     Metadatos de instalación de la PWA
  sw.js             Service worker
```

PHP renderiza la interfaz. Bootstrap, Font Awesome y JavaScript complementan las vistas. PHPMailer se distribuye con la aplicación en `app/core/PHPMailer/`. Para la instalación básica basta el entorno PHP y los servicios web y de base de datos.

## Requisitos

- PHP 8.1 o superior, con `pdo_mysql`, `mbstring` y sesiones habilitadas.
- Apache con `mod_rewrite` y lectura de `.htaccess`. XAMPP sirve para desarrollo en Windows.
- MySQL o MariaDB con un esquema compatible y codificación `utf8mb4`.
- Permiso de escritura para el proceso PHP en `logs/` y en los directorios de carga que utilice cada módulo.
- OpenSSL y acceso al servidor SMTP para el envío de correo autenticado.

## Instalación local en Windows

1. Inicia Apache y MySQL desde XAMPP. Clona el repositorio en `htdocs` y crea la configuración local.

   ```powershell
   Set-Location C:\xampp\htdocs
   git clone https://github.com/starlin056/FuntrekRD.git dominican_travel
   Set-Location dominican_travel
   Copy-Item config/config.sample.php config/config.php
   New-Item -ItemType Directory -Path logs -Force | Out-Null
   ```

2. Prepara una base de datos de desarrollo con un esquema autorizado de FunTrek RD. El esquema se distribuye por separado del repositorio. Para pruebas utiliza datos de demostración. Entre las tablas que usa la aplicación se encuentran `users`, `packages`, `excursions`, `transfers`, `bookings`, `custom_excursion_requests`, `quotations` y `settings`.
3. Completa `config/config.php` con los datos de esa base y la URL real de tu instalación. La plantilla distingue el entorno local según el nombre de host de la petición.
4. Abre [localhost/dominican_travel/public/](http://localhost/dominican_travel/public/). Comprueba que puedes abrir `/paquetes` y `/contacto` dentro de esa URL base.

### Configuración

| Ajuste | Uso |
| --- | --- |
| `APP_URL` | URL base de la instalación, incluyendo el subdirectorio cuando corresponda. |
| `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | Conexión MySQL/MariaDB con PDO. |
| `APP_DEBUG` | Muestra errores durante el desarrollo. Establécelo en `false` en producción. |
| `MAIL_URL`, `ADMIN_EMAIL`, `SEND_EMAILS` | URL y destinatario administrativo usados por el correo. Desactiva las notificaciones de reserva durante pruebas aisladas. |
| `SMTP_USERNAME`, `SMTP_PASSWORD` | Correo de la cuenta SMTP de Gmail y contraseña de aplicación. Defínelos en el entorno o en `config/config.php`. Sin ambos valores, el envío autenticado queda deshabilitado. |
| `PROTECTED_ROUTES` | Permisos por controlador y rol. Revisa la plantilla cuando cambie el acceso esperado a una ruta. |

Guarda los valores reales y las credenciales del entorno fuera de Git. Usa una cuenta administrativa autorizada de la base de pruebas para acceder a `/admin/dashboard`.

Los materiales cargados desde el sitio son datos de operación. La carpeta `public/assets/uploads/fotos/` recibe las fotos de portada de cada instalación. Si está vacía, se usa la imagen de portada incluida en el repositorio. Conserva los archivos cargados al actualizar y trasládalos por separado al preparar un entorno nuevo.

## Verificación local

Ejecuta el análisis de sintaxis de PHP desde la raíz del repositorio. Utiliza `C:\xampp\php\php.exe` si el ejecutable de XAMPP todavía no está en el `PATH`.

```powershell
Get-ChildItem -Path app,public,config -Filter *.php -File -Recurse | ForEach-Object {
    php -l $_.FullName
    if ($LASTEXITCODE -ne 0) {
        throw "Error de sintaxis en $($_.FullName)"
    }
}
```

La revisión funcional requiere el servidor web y la base de pruebas.

1. Abre el inicio, el catálogo y el detalle de un paquete. Verifica rutas, imágenes y menú móvil.
2. Agrega y retira servicios del carrito y comprueba los importes y las cantidades.
3. Registra una reserva de prueba sin cargo externo y revisa su estado en administración. Con una cuenta de cliente, verifica el acceso a sus propias reservas.
4. Comprueba el panel administrativo con una cuenta autorizada y valida la impresión de una cotización.
5. Para la PWA, verifica el manifiesto, los iconos y el service worker en un entorno HTTPS con la misma estructura de URL que tendrá producción.

## Despliegue en Hostinger

1. Confirma el directorio desde el que Hostinger sirve el dominio y la ubicación del `config/config.php` activo. `public/index.php` busca `app/` y `config/` en el directorio padre. En un alojamiento con `public_html`, verifica la disposición antes de reemplazar archivos.
2. Respalda la versión activa antes de subir el nuevo código. Publica los archivos de aplicación y los recursos públicos en sus ubicaciones correspondientes. Conserva la carpeta `config/` activa, los registros y los archivos operativos cargados desde la web.
3. Compara las reglas activas de Apache con `public/PROD.htaccess`. Verifica HTTPS, la reescritura de rutas y la carga de los recursos estáticos.
4. Comprueba la página pública, el detalle de un paquete, el carrito y el acceso administrativo. Revisa el registro de errores y el estado del correo con datos de prueba.

El código conserva el inicio del flujo de PayPal. El regreso al sitio deja el pago pendiente hasta que el equipo lo coteje con el proveedor y registre el estado en administración. Prueba el flujo completo en el entorno de pruebas del proveedor antes de ofrecerlo al público.

## Licencia

© 2026 Starlin (FunTrek RD). El código se rige por la [licencia incluida en el repositorio](LICENSE), que establece las condiciones de uso personal, evaluación y uso comercial.
