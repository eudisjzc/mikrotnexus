<?php
/**
 * MikrotNexus - Documentación API
 * Documentación completa para integración de desarrolladores
 * Basado en la identidad corporativa de MikrotCloud
 */

$site_name = "MikrotNexus";
// URLs genéricas para la documentación - se deben reemplazar en producción
$api_recepcion_url = "https://mikrotnexus.com/api_recepcion.php";
$node_api_url = "https://mikrotnexus.com:3001";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentación API | <?php echo $site_name; ?></title>
    <meta name="description" content="Documentación completa de la API MikrotNexus para integración con WhatsApp Gateway">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/github-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/highlight.min.js"></script>
    <script>hljs.highlightAll();</script>
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --code-bg: #1e1e1e;
            --code-text: #d4d4d4;
        }
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .docs-sidebar {
            position: sticky;
            top: 20px;
            height: calc(100vh - 40px);
            overflow-y: auto;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .docs-content {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .nav-link.docs-nav {
            color: #495057;
            border-left: 3px solid transparent;
            padding: 8px 15px;
            margin: 2px 0;
            transition: all 0.2s;
        }
        .nav-link.docs-nav:hover, .nav-link.docs-nav.active {
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            background-color: rgba(13, 110, 253, 0.05);
        }
        .endpoint-badge {
            font-family: monospace;
            font-size: 0.85rem;
        }
        .badge-get { background-color: #0dcaf0; }
        .badge-post { background-color: #198754; }
        .badge-put { background-color: #fd7e14; }
        .badge-delete { background-color: #dc3545; }
        
        pre {
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        code {
            border-radius: 4px;
            padding: 2px 6px;
            background-color: #f8f9fa;
            color: #e83e8c;
        }
        
        .http-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .http-2xx { background-color: #d1e7dd; color: #0f5132; }
        .http-4xx { background-color: #f8d7da; color: #842029; }
        .http-5xx { background-color: #f8d7da; color: #842029; }
        
        .code-example {
            background: var(--code-bg);
            color: var(--code-text);
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            overflow-x: auto;
        }
        
        .copy-btn {
            position: absolute;
            right: 10px;
            top: 10px;
            background: rgba(255,255,255,0.1);
            border: none;
            color: #aaa;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .copy-btn:hover {
            background: rgba(255,255,255,0.2);
            color: #fff;
        }
        
        .anchor-link {
            color: inherit;
            text-decoration: none;
            margin-left: 10px;
            opacity: 0;
            transition: opacity 0.2s;
        }
        h2:hover .anchor-link, h3:hover .anchor-link, h4:hover .anchor-link {
            opacity: 0.5;
        }
        .anchor-link:hover {
            opacity: 1 !important;
        }
        
        .response-table {
            font-size: 0.9rem;
        }
        .response-table th {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#docs-nav" data-bs-offset="100">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand text-primary" href="index.php">
            <i class="fa-brands fa-whatsapp me-2"></i><?php echo $site_name; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="planes.php">Planes</a></li>
                <li class="nav-item"><a class="nav-link active" href="documentacion.php">API Docs</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-primary px-4" href="admin/">
                        <i class="fa fa-lock me-2"></i>Zona Clientes
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 mb-4">
            <div class="docs-sidebar">
                <h5 class="fw-bold mb-3">Documentación API</h5>
                <nav id="docs-nav" class="nav flex-column">
                    <a class="nav-link docs-nav" href="#introduccion">Introducción</a>
                    <a class="nav-link docs-nav" href="#autenticacion">Autenticación</a>
                    <a class="nav-link docs-nav" href="#endpoints">Endpoints</a>
                    <a class="nav-link docs-nav" href="#estados-http">Estados HTTP</a>
                    <a class="nav-link docs-nav" href="#ejemplos">Ejemplos de Código</a>
                    <a class="nav-link docs-nav" href="#faq">Preguntas Frecuentes</a>
                    <a class="nav-link docs-nav" href="#soporte">Soporte Técnico</a>
                    
                    <hr class="my-3">
                    
                    <h6 class="fw-bold mt-3 mb-2">Endpoints Rápidos</h6>
                    <a class="nav-link docs-nav" href="#endpoint-texto">Enviar Texto</a>
                    <a class="nav-link docs-nav" href="#endpoint-imagen">Enviar Imagen</a>
                    <a class="nav-link docs-nav" href="#endpoint-render">Renderizar HTML</a>
                    <a class="nav-link docs-nav" href="#endpoint-status">Verificar Estado</a>
                </nav>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="docs-content">
                
                <!-- Introducción -->
                <section id="introduccion">
                    <h1 class="fw-bold mb-4">
                        Documentación de la API MikrotNexus
                        <a href="#introduccion" class="anchor-link"><i class="fas fa-link"></i></a>
                    </h1>
                    
                    <p class="lead">
                        La API de MikrotNexus permite a los desarrolladores integrar el envío de mensajes de WhatsApp directamente en sus aplicaciones. 
                        Con soporte para texto, imágenes, documentos y renderizado de HTML.
                    </p>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Base URLs:</strong><br>
                        • <strong>API de Recepción:</strong> <code>https://mikrotnexus.com/api_recepcion.php</code><br>
                        • <strong>API Node.js (Verificación):</strong> <code>https://mikrotnexus.com:3001</code><br>
                        <small>Nota: Reemplaza "mikrotnexus.com" con tu dominio en producción.</small>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h5><i class="fas fa-bolt text-primary me-2"></i>Rápido</h5>
                                    <p class="small">Respuestas en menos de 2 segundos para la mayoría de las solicitudes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h5><i class="fas fa-shield-alt text-primary me-2"></i>Seguro</h5>
                                    <p class="small">Autenticación por API Key con validación de licencia en tiempo real.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h5><i class="fas fa-language text-primary me-2"></i>Multilenguaje</h5>
                                    <p class="small">Soporte para PHP, Python, JavaScript, Java, C# y más.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <hr class="my-5">
                
                <!-- Autenticación -->
                <section id="autenticacion">
                    <h2 class="fw-bold mb-4">
                        Autenticación
                        <a href="#autenticacion" class="anchor-link"><i class="fas fa-link"></i></a>
                    </h2>
                    
                    <p>Todas las solicitudes a la API requieren autenticación mediante una API Key. Puedes obtener tu API Key desde el panel de administración una vez que tengas una licencia activa.</p>
                    
                    <h4 class="mt-4">Métodos de Autenticación</h4>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="card border-primary h-100">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-key me-2"></i>Método 1: Header Authorization
                                </div>
                                <div class="card-body">
                                    <p>Incluye tu API Key en el header <code>Authorization</code>:</p>
                                    <div class="code-example position-relative">
                                        <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
                                        <pre><code class="language-http">Authorization: Bearer TU_API_KEY_AQUI</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-primary h-100">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-key me-2"></i>Método 2: Parámetro GET/POST
                                </div>
                                <div class="card-body">
                                    <p>Envía tu API Key como parámetro en la solicitud:</p>
                                    <div class="code-example position-relative">
                                        <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
                                        <pre><code class="language-http">?api_key=TU_API_KEY_AQUI</code></pre>
                                    </div>
                                    <p class="mt-2 small text-muted">También puedes usar <code>token</code> como nombre del parámetro.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning mt-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Importante:</strong> Nunca expongas tu API Key en código del lado del cliente (JavaScript frontend). Siempre úsala desde el backend de tu aplicación.
                    </div>
                </section>
                
                <hr class="my-5">
                
                <!-- Endpoints -->
                <section id="endpoints">
                    <h2 class="fw-bold mb-4">
                        Endpoints Disponibles
                        <a href="#endpoints" class="anchor-link"><i class="fas fa-link"></i></a>
                    </h2>
                    
                    <!-- Enviar Texto -->
                    <div id="endpoint-texto" class="endpoint-section mb-5">
                        <h3 class="fw-bold mb-3">
                            <span class="badge badge-post bg-success endpoint-badge me-2">POST</span>
                            Enviar Mensaje de Texto
                            <a href="#endpoint-texto" class="anchor-link"><i class="fas fa-link"></i></a>
                        </h3>
                        
                        <p>Envía un mensaje de texto a un número de WhatsApp específico.</p>
                        
                        <h5 class="mt-3">Parámetros Requeridos:</h5>
                        <table class="table table-bordered response-table">
                            <thead>
                                <tr>
                                    <th>Parámetro</th>
                                    <th>Tipo</th>
                                    <th>Descripción</th>
                                    <th>Ejemplo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>number</code></td>
                                    <td>String</td>
                                    <td>Número de teléfono destino (con código de país, sin espacios ni símbolos)</td>
                                    <td>584241234567</td>
                                </tr>
                                <tr>
                                    <td><code>message</code></td>
                                    <td>String</td>
                                    <td>Mensaje de texto a enviar (hasta 4096 caracteres)</td>
                                    <td>"Hola, tu factura está lista"</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <h5 class="mt-3">Ejemplo de Solicitud:</h5>
                        <div class="code-example position-relative">
                            <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
                            <pre><code class="language-bash">curl -X POST "https://mikrotnexus.com/api_recepcion.php" \
-H "Authorization: Bearer TU_API_KEY_AQUI" \
-H "Content-Type: application/json" \
-d '{
  "number": "584241234567",
  "message": "Hola cliente, este es un mensaje de prueba"
}'</code></pre>
                        </div>
                    </div>
                    
                    <!-- Enviar Imagen -->
                    <div id="endpoint-imagen" class="endpoint-section mb-5">
                        <h3 class="fw-bold mb-3">
                            <span class="badge badge-post bg-success endpoint-badge me-2">POST</span>
                            Enviar Mensaje con Imagen
                            <a href="#endpoint-imagen" class="anchor-link"><i class="fas fa-link"></i></a>
                        </h3>
                        
                        <p>Envía una imagen con un pie de foto opcional a un número de WhatsApp.</p>
                        
                        <h5 class="mt-3">Parámetros Requeridos:</h5>
                        <table class="table table-bordered response-table">
                            <thead>
                                <tr>
                                    <th>Parámetro</th>
                                    <th>Tipo</th>
                                    <th>Descripción</th>
                                    <th>Ejemplo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>number</code></td>
                                    <td>String</td>
                                    <td>Número de teléfono destino</td>
                                    <td>584241234567</td>
                                </tr>
                                <tr>
                                    <td><code>mediaData</code></td>
                                    <td>String (Base64)</td>
                                    <td>Imagen en formato base64 (JPEG, PNG, hasta 5MB)</td>
                                    <td>"data:image/jpeg;base64,/9j/4AAQSkZJRg..."</td>
                                </tr>
                                <tr>
                                    <td><code>message</code></td>
                                    <td>String</td>
                                    <td>Pie de foto opcional</td>
                                    <td>"Aquí tienes tu factura"</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <h5 class="mt-3">Ejemplo de Solicitud:</h5>
                        <div class="code-example position-relative">
                            <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
<pre><code class="language-javascript">fetch("https://mikrotnexus.com/api_recepcion.php", {
  method: "POST",
  headers: {
    "Authorization": "Bearer TU_API_KEY_AQUI",
    "Content-Type": "application/json"
  },
  body: JSON.stringify({
    number: "584241234567",
    message: "Tu factura del mes de enero",
    mediaData: "data:image/jpeg;base64,/9j/4AAQSkZJRg..."
  })
});</code></pre>
                        </div>
                    </div>
                    
                    <!-- Renderizar HTML -->
                    <div id="endpoint-render" class="endpoint-section mb-5">
                        <h3 class="fw-bold mb-3">
                            <span class="badge badge-post bg-success endpoint-badge me-2">POST</span>
                            Renderizar y Enviar HTML
                            <a href="#endpoint-render" class="anchor-link"><i class="fas fa-link"></i></a>
                        </h3>
                        
                        <p>Renderiza un documento HTML a imagen y lo envía por WhatsApp. Ideal para facturas, reportes y documentos.</p>
                        
                        <h5 class="mt-3">Parámetros Requeridos:</h5>
                        <table class="table table-bordered response-table">
                            <thead>
                                <tr>
                                    <th>Parámetro</th>
                                    <th>Tipo</th>
                                    <th>Descripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>number</code></td>
                                    <td>String</td>
                                    <td>Número de teléfono destino</td>
                                </tr>
                                <tr>
                                    <td><code>action</code></td>
                                    <td>String</td>
                                    <td>Debe ser <code>"render"</code> para esta funcionalidad</td>
                                </tr>
                                <tr>
                                    <td><code>htmlContent</code></td>
                                    <td>String (HTML)</td>
                                    <td>Código HTML completo a renderizar (hasta 50MB)</td>
                                </tr>
                                <tr>
                                    <td><code>message</code></td>
                                    <td>String</td>
                                    <td>Pie de foto opcional</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <h5 class="mt-3">Ejemplo de HTML Básico para Factura:</h5>
                        <div class="code-example position-relative">
                            <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
<pre><code class="language-html">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;style&gt;
        body { font-family: Arial, sans-serif; }
        .factura { width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; }
        .header { text-align: center; margin-bottom: 30px; }
        .detalle { margin: 20px 0; }
        .total { font-weight: bold; font-size: 1.2em; }
    &lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;div class="factura"&gt;
        &lt;div class="header"&gt;
            &lt;h2&gt;FACTURA #001-2024&lt;/h2&gt;
            &lt;p&gt;Fecha: 15 Enero 2024&lt;/p&gt;
        &lt;/div&gt;
        &lt;div class="detalle"&gt;
            &lt;p&gt;Cliente: Juan Pérez&lt;/p&gt;
            &lt;p&gt;Servicio: Internet 50MB&lt;/p&gt;
            &lt;p&gt;Monto: $50.00 USD&lt;/p&gt;
        &lt;/div&gt;
        &lt;div class="total"&gt;TOTAL: $50.00 USD&lt;/div&gt;
    &lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
                        </div>
                    </div>
                    
                    <!-- Verificar Estado -->
                    <div id="endpoint-status" class="endpoint-section mb-5">
                        <h3 class="fw-bold mb-3">
                            <span class="badge badge-get bg-info endpoint-badge me-2">GET</span>
                            Verificar Estado de API Key
                            <a href="#endpoint-status" class="anchor-link"><i class="fas fa-link"></i></a>
                        </h3>
                        
                        <p>Verifica si tu API Key es válida y obtén información sobre tu licencia.</p>
                        
                        <h5 class="mt-3">Endpoint Especial:</h5>
                        <div class="alert alert-secondary">
                            <code>GET https://mikrotnexus.com:3001/verify-api-key/TU_API_KEY_AQUI</code>
                        </div>
                        
                        <h5 class="mt-3">Respuesta Exitosa:</h5>
                        <div class="code-example position-relative">
                            <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
<pre><code class="language-json">{
  "status": true,
  "encontrada": true,
  "cliente": {
    "id": 1,
    "nombre_empresa": "Mi Empresa S.A.",
    "estado": "ACTIVO",
    "fecha_vencimiento": "2024-12-31",
    "api_key_abreviada": "4b803865572a..."
  },
  "validez": {
    "estado_valido": true,
    "no_vencida": true,
    "dias_restantes": 285
  },
  "mensaje": "API Key válida y activa"
}</code></pre>
                        </div>
                    </div>
                </section>
                
                <hr class="my-5">
                
                <!-- Estados HTTP -->
                <section id="estados-http">
                    <h2 class="fw-bold mb-4">
                        Códigos de Estado HTTP
                        <a href="#estados-http" class="anchor-link"><i class="fas fa-link"></i></a>
                    </h2>
                    
                    <p>La API utiliza códigos de estado HTTP estándar para indicar el resultado de las solicitudes.</p>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Estado</th>
                                    <th>Descripción</th>
                                    <th>Acción Recomendada</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="http-status http-2xx">200</span></td>
                                    <td>OK</td>
                                    <td>Solicitud exitosa. El mensaje fue enviado o procesado correctamente.</td>
                                    <td>Continuar normalmente</td>
                                </tr>
                                <tr>
                                    <td><span class="http-status http-4xx">400</span></td>
                                    <td>Bad Request</td>
                                    <td>La solicitud es inválida o faltan parámetros requeridos.</td>
                                    <td>Verificar los parámetros enviados</td>
                                </tr>
                                <tr>
                                    <td><span class="http-status http-4xx">401</span></td>
                                    <td>Unauthorized</td>
                                    <td>API Key no proporcionada o inválida.</td>
                                    <td>Verificar la API Key y método de autenticación</td>
                                </tr>
                                <tr>
                                    <td><span class="http-status http-4xx">402</span></td>
                                    <td>Payment Required</td>
                                    <td>Licencia vencida o cliente con estado MOROSO.</td>
                                    <td>Renovar la licencia desde el panel</td>
                                </tr>
                                <tr>
                                    <td><span class="http-status http-4xx">403</span></td>
                                    <td>Forbidden</td>
                                    <td>API Key no tiene permisos para esta acción o cliente SUSPENDIDO.</td>
                                    <td>Contactar soporte técnico</td>
                                </tr>
                                <tr>
                                    <td><span class="http-status http-4xx">429</span></td>
                                    <td>Too Many Requests</td>
                                    <td>Se ha excedido el límite de solicitudes por minuto.</td>
                                    <td>Reducir la frecuencia de envíos</td>
                                </tr>
                                <tr>
                                    <td><span class="http-status http-5xx">500</span></td>
                                    <td>Internal Server Error</td>
                                    <td>Error interno del servidor.</td>
                                    <td>Intentar nuevamente en unos minutos</td>
                                </tr>
                                <tr>
                                    <td><span class="http-status http-5xx">503</span></td>
                                    <td>Service Unavailable</td>
                                    <td>Servicio de WhatsApp temporalmente no disponible.</td>
                                    <td>Esperar y reintentar más tarde</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
                
                <hr class="my-5">
                
                <!-- Ejemplos de Código -->
                <section id="ejemplos">
                    <h2 class="fw-bold mb-4">
                        Ejemplos de Código
                        <a href="#ejemplos" class="anchor-link"><i class="fas fa-link"></i></a>
                    </h2>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <i class="fab fa-php me-2"></i>PHP (cURL)
                                </div>
                                <div class="card-body">
                                    <div class="code-example position-relative">
                                        <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
<pre><code class="language-php"><?php echo htmlspecialchars('<?php
$apiKey = "TU_API_KEY_AQUI";
$apiUrl = "https://mikrotnexus.com/api_recepcion.php";

$data = [
    "number" => "584241234567",
    "message" => "Hola, tu servicio ha sido activado",
    "action" => "send"
];

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $apiKey,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);
if ($httpCode == 200 && $result[\'status\']) {
    echo "Mensaje enviado exitosamente";
} else {
    echo "Error: " . ($result[\'msg\'] ?? \'Error desconocido\');
}
?>'); ?></code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-warning text-dark">
                                    <i class="fab fa-js-square me-2"></i>JavaScript (Node.js)
                                </div>
                                <div class="card-body">
                                    <div class="code-example position-relative">
                                        <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
<pre><code class="language-javascript">const axios = require('axios');

const apiKey = 'TU_API_KEY_AQUI';
const apiUrl = 'https://mikrotnexus.com/api_recepcion.php';

async function sendWhatsAppMessage(number, message) {
    try {
        const response = await axios.post(apiUrl, {
            number,
            message,
            action: 'send'
        }, {
            headers: {
                'Authorization': `Bearer ${apiKey}`,
                'Content-Type': 'application/json'
            }
        });
        
        console.log('✅ Mensaje enviado:', response.data);
        return response.data;
    } catch (error) {
        console.error('❌ Error:', error.response?.data || error.message);
        throw error;
    }
}

// Uso
sendWhatsAppMessage('584241234567', 'Recordatorio de pago');</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <i class="fab fa-python me-2"></i>Python (requests)
                                </div>
                                <div class="card-body">
                                    <div class="code-example position-relative">
                                        <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
<pre><code class="language-python">import requests
import json

api_key = "TU_API_KEY_AQUI"
api_url = "https://mikrotnexus.com/api_recepcion.php"

def send_whatsapp_message(number, message):
    headers = {
        "Authorization": f"Bearer {api_key}",
        "Content-Type": "application/json"
    }
    
    data = {
        "number": number,
        "message": message,
        "action": "send"
    }
    
    try:
        response = requests.post(api_url, headers=headers, 
                                data=json.dumps(data), timeout=10)
        response.raise_for_status()
        result = response.json()
        
        if result.get('status'):
            print("✅ Mensaje enviado exitosamente")
        else:
            print(f"❌ Error: {result.get('msg', 'Error desconocido')}")
            
        return result
    except requests.exceptions.RequestException as e:
        print(f"❌ Error de conexión: {e}")
        return None

# Uso
send_whatsapp_message("584241234567", "Factura disponible")</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-dark text-white">
                                    <i class="fab fa-java me-2"></i>Java (HttpClient)
                                </div>
                                <div class="card-body">
                                    <div class="code-example position-relative">
                                        <button class="copy-btn" onclick="copyCode(this)">Copiar</button>
<pre><code class="language-java">import java.net.URI;
import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpResponse;
import java.net.http.HttpRequest.BodyPublishers;

public class MikrotNexusClient {
    private static final String API_KEY = "TU_API_KEY_AQUI";
    private static final String API_URL = "https://mikrotnexus.com/api_recepcion.php";
    
    public static String sendMessage(String number, String message) {
        HttpClient client = HttpClient.newHttpClient();
        
        String json = String.format(
            "{\"number\":\"%s\",\"message\":\"%s\",\"action\":\"send\"}",
            number, message
        );
        
        HttpRequest request = HttpRequest.newBuilder()
            .uri(URI.create(API_URL))
            .header("Authorization", "Bearer " + API_KEY)
            .header("Content-Type", "application/json")
            .POST(BodyPublishers.ofString(json))
            .build();
        
        try {
            HttpResponse<String> response = client.send(
                request, HttpResponse.BodyHandlers.ofString()
            );
            
            return response.body();
        } catch (Exception e) {
            e.printStackTrace();
            return "{\"status\":false,\"msg\":\"" + e.getMessage() + "\"}";
        }
    }
}</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <hr class="my-5">
                
                <!-- Preguntas Frecuentes -->
                <section id="faq">
                    <h2 class="fw-bold mb-4">
                        Preguntas Frecuentes (FAQ)
                        <a href="#faq" class="anchor-link"><i class="fas fa-link"></i></a>
                    </h2>
                    
                    <div class="accordion" id="accordionFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    ¿Cuánto tiempo tarda en llegar un mensaje?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Normalmente, los mensajes se envían en menos de 5 segundos. En casos de alta demanda o problemas de red, podría tomar hasta 30 segundos. Todos los envíos son asíncronos y se procesan en segundo plano.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    ¿Hay límites de envío?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Sí, por razones de seguridad y para evitar bloqueos de WhatsApp:
                                    <ul>
                                        <li><strong>Plan Emprendedor:</strong> 1,000 mensajes/mes</li>
                                        <li><strong>Plan ISP Profesional:</strong> Ilimitado (con límites razonables)</li>
                                        <li><strong>Plan Corporativo:</strong> Ilimitado con prioridad</li>
                                    </ul>
                                    Además, hay un límite de 60 solicitudes por minuto por API Key.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    ¿Puedo enviar mensajes a números internacionales?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Sí, la API soporta envíos internacionales. Solo necesitas incluir el código de país al inicio del número (por ejemplo, 58 para Venezuela, 34 para España, 1 para EE.UU./Canadá). El número debe estar en formato E.164 sin espacios ni símbolos.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    ¿Cómo manejo los errores de envío?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Siempre verifica el código de estado HTTP y la respuesta JSON. Implementa reintentos con retroceso exponencial para errores temporales (429, 500, 503). Para errores permanentes (401, 402, 403), debes corregir el problema antes de reintentar. Recomendamos guardar un log de todos los envíos fallidos.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    ¿Qué formatos de imagen soporta?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Soporta los formatos más comunes: JPEG, PNG, GIF, WebP. El tamaño máximo es de 5MB por imagen. Para mejores resultados, recomendamos:
                                    <ul>
                                        <li>JPEG para fotografías (calidad 80-90%)</li>
                                        <li>PNG para gráficos con transparencia</li>
                                        <li>Resolución recomendada: 800x600 a 1200x900 píxeles</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                    ¿Cómo me registro para obtener una API Key?
                                </button>
                            </h2>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    <ol>
                                        <li>Visita <a href="planes.php">nuestra página de planes</a> y elige el que mejor se adapte a tus necesidades</li>
                                        <li>Regístrate en el panel de administración</li>
                                        <li>Completa el pago de tu licencia</li>
                                        <li>En la sección "Configuración del Sistema", encontrarás tu API Key única</li>
                                        <li>¡Listo! Puedes comenzar a integrar la API en tu sistema</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <hr class="my-5">
                
                <!-- Soporte Técnico -->
                <section id="soporte">
                    <h2 class="fw-bold mb-4">
                        Soporte Técnico
                        <a href="#soporte" class="anchor-link"><i class="fas fa-link"></i></a>
                    </h2>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h5><i class="fas fa-life-ring text-primary me-2"></i>Soporte por Plan</h5>
                                    <ul>
                                        <li><strong>Emprendedor:</strong> Soporte por correo (respuesta en 48h)</li>
                                        <li><strong>ISP Profesional:</strong> Soporte prioritario (respuesta en 24h)</li>
                                        <li><strong>Corporativo:</strong> Soporte 24/7 con acceso directo</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body">
                                    <h5><i class="fas fa-book text-primary me-2"></i>Recursos Adicionales</h5>
                                    <ul>
                                        <li><a href="https://github.com/ejemplo/mikrotnexus-examples" target="_blank">Repositorio de ejemplos</a></li>
                                        <li><a href="#" data-bs-toggle="modal" data-bs-target="#postmanModal">Colección Postman</a></li>
                                        <li><a href="admin/" target="_blank">Panel de administración</a></li>
                                        <li><a href="mailto:soporte@mikrotnexus.com">soporte@mikrotnexus.com</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-success mt-4">
                        <i class="fas fa-rocket me-2"></i>
                        <strong>¿Listo para comenzar?</strong> 
                        <a href="admin/" class="btn btn-success ms-3">Regístrate ahora</a> 
                        o 
                        <a href="planes.php" class="btn btn-outline-success ms-1">Consulta nuestros planes</a>
                    </div>
                </section>
                
            </div>
        </div>
    </div>
</div>

<!-- Modal Colección Postman -->
<div class="modal fade" id="postmanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Colección Postman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Importa esta colección en Postman para probar rápidamente la API:</p>
                <div class="code-example">
<pre><code class="language-json">{
  "info": {
    "name": "MikrotNexus API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Enviar Mensaje de Texto",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{api_key}}",
            "type": "text"
          },
          {
            "key": "Content-Type",
            "value": "application/json",
            "type": "text"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"number\": \"584241234567\",\n  \"message\": \"Mensaje de prueba\",\n  \"action\": \"send\"\n}"
        },
        "url": {
          "raw": "https://mikrotnexus.com/api_recepcion.php",
          "protocol": "http"
        }
      }
    }
  ],
  "variable": [
    {
      "key": "api_key",
      "value": "TU_API_KEY_AQUI"
    }
  ]
}</code></pre>
                </div>
                <p class="mt-3">Pasos:</p>
                <ol>
                    <li>Descarga Postman si no lo tienes</li>
                    <li>Crea una nueva colección</li>
                    <li>Importa este JSON</li>
                    <li>Configura la variable <code>api_key</code> con tu clave real</li>
                    <li>¡Prueba los endpoints!</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<footer class="bg-white border-top py-4 mt-5">
    <div class="container text-center">
        <p class="text-muted mb-0">
            &copy; <?php echo date('Y'); ?> <strong><?php echo $site_name; ?></strong>. Todos los derechos reservados.
            <br>
            <small>Documentación API v1.2 • Última actualización: <?php echo date('d/m/Y'); ?></small>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Función para copiar código
function copyCode(button) {
    const codeElement = button.parentElement.querySelector('code');
    const text = codeElement.textContent;
    
    navigator.clipboard.writeText(text).then(() => {
        const originalText = button.textContent;
        button.textContent = '¡Copiado!';
        button.style.background = '#198754';
        button.style.color = 'white';
        
        setTimeout(() => {
            button.textContent = originalText;
            button.style.background = '';
            button.style.color = '';
        }, 2000);
    });
}

// Scroll spy para la navegación
const scrollSpy = new bootstrap.ScrollSpy(document.body, {
    target: '#docs-nav'
});

// Auto-highlight en carga de página
document.addEventListener('DOMContentLoaded', () => {
    // Resaltar la sección actual en la navegación
    const navLinks = document.querySelectorAll('#docs-nav .nav-link');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }, { threshold: 0.5 });
    
    // Observar todas las secciones
    document.querySelectorAll('section[id]').forEach(section => {
        observer.observe(section);
    });
});
</script>
</body>
</html>