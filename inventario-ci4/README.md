# Inventario Hot Wheels · Juguetería PETUS (CodeIgniter 4)

Versión para tu propio sitio de la app de inventario que hicimos en claude.ai.
Pensada para **https://bixosdement.com/inventario-hotwheels/**.

## Qué incluye

- **Inventario** (solo administrador): foto con recorte al producto, nombre escrito a mano, precio,
  precio antes (descuento), dueño **L** (Lupita) / **V** (Victor), serie, número, color, año, cantidad y notas.
  Aviso de repetidos al escribir el nombre ("Es el mismo: sumar" / "Es otro: guardar aparte").
  Filtros: Sin nombre, Con repetidos, Sin precio, Agotados, Lupita, Victor.
- **Vender** (administrador y vendedores): buscar, confirmar, agregar varios productos a la
  "Venta actual", total y **Registrar venta**. Deshacer la venta. Cada venta guarda quién la hizo.
- **Catálogo público** (`/catalogo`): sin cuenta. Portada Juguetería PETUS, buscador fijo,
  filtros (Lo más vendido, Novedades, Descuentos, Precio más bajo/alto, rangos de precio)
  y **PDF descargable**.
- **Jornadas**: al entrar, cada vendedor indica si lleva cambio (y cuánto) o sin cambio. Sus ventas
  se suman en "Mi jornada" (cambio, vendido y total en caja por separado). Con **Finalizar jornada**
  se envía el resumen por Telegram (y correo si está configurado) con el nombre del vendedor.
  **Historial de ventas por día** con el total de cada día y el detalle de cada jornada.
- **Vendedores** también pueden **agregar productos** (no editarlos ni borrarlos).
- **Pedidos del catálogo**: los clientes arman su pedido y te llega por Telegram/correo/WhatsApp.
  Los atendidos pasan al historial; los cancelados se eliminan.
- **Código de barras**: con la cámara del celular (lector del navegador o ZXing incluido en
  `public/assets/vendor`, licencia Apache 2.0) o con un lector USB/Bluetooth. Al agregar, si el
  código ya existe rellena los datos; al vender, escanear → confirmar → agregar, en cadena.
- **Leer el blister (OCR gratuito)**: Tesseract.js corre en el navegador (archivos en
  `public/assets/vendor/tesseract`, licencias Apache 2.0/MIT; la foto no sale del sitio).
  Sugiere el nombre de productos nuevos y reconoce productos existentes para
  **Registrar código de barras** (foto → elegir producto → escanear código).
- **Vista previa**: tocar la foto abre la imagen en grande (catálogo y panel).
- **Usuarios**: tú eres administrador; los vendedores (Jonathan, María Guadalupe) entran con
  su usuario y contraseña y solo ven Vender y el Catálogo.
- **Importar** el inventario de la app de claude.ai (botón "Exportar para mi sitio (ZIP)").

La lectura automática del blister con IA no está incluida: el nombre se escribe a mano.

Requisitos: PHP 8.2 o más nuevo con las extensiones `intl`, `mbstring`, `gd`, `zip`, `mysqli`;
MySQL o MariaDB; HTTPS (la cámara del celular solo funciona con el candado).

Los pasos para subirlo están en **[INSTALAR.md](INSTALAR.md)**.
