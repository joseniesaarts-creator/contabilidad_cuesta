# Contabilidad Cuesta — Aplicación Web PHP + PostgreSQL

## Descripción
Sistema web para administrar las cuotas anuales de una colonia/fraccionamiento.  
Permite gestionar 49 domicilios (del 101 al 162), registrar pagos por año, llevar
un libro de caja y visualizar gráficas de recaudación.

---

## Estructura del Proyecto

```
contabilidad-cuesta/
├── index.php          ← Aplicación SPA principal (UI)
├── api.php            ← API REST (endpoints JSON)
├── includes/
│   └── config.php     ← Configuración BD y utilidades
└── sql/
    └── schema.sql     ← Esquema + datos iniciales
```

---

## Requisitos

| Componente | Versión mínima |
|------------|----------------|
| PHP        | 8.0+           |
| PostgreSQL  | 13+            |
| Extensión  | php-pgsql / PDO_PGSQL |

---

## Instalación

### 1. Crear la base de datos PostgreSQL

```bash
# Conectarse a PostgreSQL
psql -U postgres

# Crear la base de datos
CREATE DATABASE contabilidad_cuesta;
\q

# Cargar el esquema y datos
psql -U postgres -d contabilidad_cuesta -f sql/schema.sql
```

### 2. Configurar la conexión

Editar `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'contabilidad_cuesta');
define('DB_USER', 'postgres');
define('DB_PASS', 'tu_password');  // ← Cambiar esto
```

### 3. Desplegar en servidor web

#### Con Apache (Linux/macOS)
```bash
# Copiar carpeta a DocumentRoot
sudo cp -r contabilidad-cuesta/ /var/www/html/

# Acceder en navegador
http://localhost/contabilidad-cuesta/
```

#### Con PHP Built-in Server (desarrollo)
```bash
cd contabilidad-cuesta/
php -S localhost:8080
# Abrir: http://localhost:8080
```

#### Con XAMPP / WAMP (Windows)
```
Copiar carpeta a: C:\xampp\htdocs\contabilidad-cuesta\
URL: http://localhost/contabilidad-cuesta/
```

---

## Funcionalidades

### 📊 Dashboard
- Estadísticas en tiempo real por año
- Número de casas pagadas, parciales, sin pago y con saldo a favor
- Total recibido vs esperado
- Resumen de caja (ingresos, egresos, saldo)
- Gráfica donut de estado de pagos
- Gráfica de barras comparativa por año

### 💰 Pagos / Cuotas
- Tabla de todos los domicilios con estado de pago
- Filtro de búsqueda por número de domicilio
- Selector de año
- Barra de progreso visual por casa
- Edición rápida de cualquier pago

### 📝 Movimientos Contables
- Registro de ingresos y egresos
- Resumen de saldo de caja
- Historial de todos los movimientos
- Eliminación de movimientos

### 📈 Gráficas
- **Gráfica de Pastel**: Distribución de estados de pago por año
- **Gráfica de Línea**: Recaudación vs esperada a lo largo de los años
- **Gráfica de Barras Apiladas**: Monto recibido vs faltante por domicilio

### ⚙ Configuración
- Agregar nuevos años con su cuota correspondiente
- Agregar nuevos domicilios/casas
- Instrucciones de instalación SQL

---

## Datos Precargados

El script SQL incluye:
- **49 domicilios** (101–162, números pares e impares según el Excel)
- **Datos completos de 2025** (28 pagos cubiertos, 4 saldo favor, 17 adeudos)
- **Datos completos de 2026** (6 pagos cubiertos al momento)
- **Movimientos iniciales**: Saldo Inicial $7,225 + Pago anualidad $180

---

## API Endpoints

| Acción              | Método | Descripción                        |
|---------------------|--------|------------------------------------|
| `dashboard`         | GET    | Estadísticas generales por año     |
| `pagos`             | GET    | Lista de pagos por año             |
| `save_pago`         | POST   | Crear/actualizar pago              |
| `movimientos`       | GET    | Lista de movimientos               |
| `save_movimiento`   | POST   | Registrar movimiento               |
| `delete_movimiento` | DELETE | Eliminar movimiento                |
| `anios`             | GET    | Años configurados                  |
| `save_anio`         | POST   | Crear/actualizar año               |
| `casas`             | GET    | Lista de casas                     |
| `save_casa`         | POST   | Agregar casa                       |
| `comparativa`       | GET    | Datos para gráfica comparativa     |
| `distribucion`      | GET    | Distribución de estados por año    |

---

## Tecnologías

- **Backend**: PHP 8 + PDO + PostgreSQL
- **Frontend**: HTML5 + CSS3 + Vanilla JS (sin frameworks)
- **Gráficas**: Chart.js 4.4
- **Base de datos**: PostgreSQL 13+
