# 📦 Sistema de Inventarios — Aromas y Fórmulas Químicas

Sistema de gestión de inventario especializado para la empresa fórmulas químicas, con control de stock en kilos y cajas, gestión de proveedores y módulo interno de preferencias de clientes.

---

## 📋 Módulos

### 🧴 Inventario de Aromas (en Kilos)
- Registro de producto con: nombre, stock mínimo, ubicación, precio y proveedor
- Control de entradas y salidas de stock
- Alertas cuando el producto baja del mínimo establecido

### 📦 Inventario de Cajas
- Mismo sistema de control aplicado a productos empacados en cajas
- Registro de mínimos, ubicación, precio y proveedor por caja

### 👥 Módulo de Clientes
- Uso interno para la empresa
- Registro de preferencias de clientes
- Historial de productos preferidos por cliente

### 🏭 Proveedores
- Registro de proveedores asociados a cada producto
- Información de contacto y productos suministrados

---

## ⚙️ Tecnologías

- **Backend:** PHP · Laravel
- **Base de datos:** MySQL
- **Frontend:** Blade Templates · CSS · JavaScript
- **Entorno local:** XAMPP

---

## 🚀 Instalación local

```bash
git clone https://github.com/yodanichang29-commits/inventario-fq.git
cd inventario-fq
composer install
cp .env.example .env
php artisan key:generate
# Configurar DB en .env
php artisan migrate
php artisan serve
```

---

## 👨‍💻 Desarrollador

**Martin Daniel Chang Aguilera**  
Estudiante de Informática Administrativa — UNAH  
📧 martindanchang@gmail.com
