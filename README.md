# XR3 - Sistema de Gestión Empresarialxr3t.cl


Sistema web integral para la gestión de recursos humanos, calidad, productividad y administración de proyectos.

**Nota:** Proyecto portfolio sanitizado. Credenciales y datos son ejemplos ficticios.

## Stack Tecnológico

- PHP 7.4+ con CodeIgniter 3.1
- MySQL 5.7+
- Bootstrap 4 + jQuery
- Dompdf para generación de PDFs

## Instalación

```bash
# 1. Clonar repositorio
git clone https://github.com/ricardohernandez/xr3t.git
cd xr3t

# 2. Instalar dependencias
composer install

# 3. Configurar base de datos
mysql -u root -p
CREATE DATABASE xr3_demo CHARACTER SET utf8 COLLATE utf8_spanish_ci;
EXIT;

# 4. Configurar credenciales en application/config/database.php

# 5. Acceder a http://localhost/xr3t
```

## Características

- Gestión de recursos humanos
- Control de calidad y productividad
- Sistema de checklist (FTTH, HFC, Herramientas)
- Gestión de AST (Análisis Seguro de Trabajo)
- Sistema de liquidaciones
- Reportes PDF personalizados
- Dashboard con métricas
