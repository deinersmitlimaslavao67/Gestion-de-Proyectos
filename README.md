# POOPHP — Prácticas de Programación Orientada a Objetos en PHP

Repositorio de ejercicios y proyectos prácticos de **Programación Orientada a Objetos (POO)** en **PHP 8+**, enfocado en los fundamentos y pilares de la POO, namespaces y carga automática PSR-4.

---

## Requisitos

- **PHP 8.0** o superior (probado en PHP 8.0.30).
- **XAMPP** (u otro servidor local como `php -S`) si deseas ejecutar los archivos desde el navegador.

---

## Estructura del repositorio

```text
POOPHP/
├── 1.php                          # Clases, propiedades y métodos (Coche)
├── 2.php                          # Manejo de estado interno (Libro)
├── 3.php                          # Encapsulamiento y validaciones (CuentaBancaria)
├── 4.php                          # Herencia básica (Animal -> Perro)
├── 5.php                          # Sobrescritura de métodos (Ave -> Pinguino)
├── 6.php                          # Clases y métodos abstractos (Electrodomestico -> Televisor)
├── 7.php                          # Interfaces y polimorfismo (MetodoPago)
├── 8.php                          # Métodos estáticos (Conversor)
├── 9.php                          # Traits (Registrable)
├── 10.php                         # Colaboración entre objetos (Documento e Impresora)
├── veterinaria.php                # Práctica de namespaces y herencia (personas -> veterinario, cliente, personal)
├── 80_SistemaGestionProyectos/    # Proyecto modular con PSR-4, namespaces y reportes desacoplados
│   ├── autoload.php
│   ├── index.php
│   └── src/
│       ├── Modelos/
│       │   ├── Integrante.php
│       │   ├── Proyecto.php
│       │   └── Tarea.php
│       └── Reportes/
│           ├── ReporteConsola.php
│           ├── ReporteHtml.php
│           └── ReporteInterface.php
└── README.md
```

---

## Contenido

### 1. Ejercicios básicos (`1.php` – `10.php`)

| Archivo | Tema principal | Clases / Elementos |
| :--- | :--- | :--- |
| `1.php` | Clases, atributos y métodos | `Coche` |
| `2.php` | Estado de objetos y métodos | `Libro` |
| `3.php` | Encapsulamiento (`private`) y validación | `CuentaBancaria` |
| `4.php` | Herencia (`extends`) | `Animal`, `Perro` |
| `5.php` | Sobrescritura de métodos | `Ave`, `Pinguino` |
| `6.php` | Abstracción (`abstract class`) | `Electrodomestico`, `Televisor` |
| `7.php` | Interfaces y polimorfismo | `MetodoPago`, `TarjetaCredito`, `PayPal` |
| `8.php` | Métodos estáticos (`static`) | `Conversor` |
| `9.php` | Reutilización con `trait` | `Registrable`, `Pedido`, `Factura` |
| `10.php` | Colaboración entre objetos | `Documento`, `Impresora` |

### 2. Práctica de Veterinaria (`veterinaria.php`)

Ejercicio de **namespaces** (`namespace personas`) y **herencia** con una clase base (`personas`) y tres subclases (`veterinario`, `cliente`, `personal`) que extienden su constructor mediante `parent::__construct()` y añaden comportamientos específicos.

### 3. Proyecto 80 — Sistema de Gestión de Proyectos (`80_SistemaGestionProyectos/`)

Sistema modular organizado con **namespaces** (`App\Modelos`, `App\Reportes`) y un **autoloader PSR-4** propio (`autoload.php`).

**Funcionalidades:**
- **Integrantes** (`id`, `nombre`, `rol`) y **Tareas** (`codigo`, `titulo`, `responsable`, `horasEstimadas > 0`, estado `Pendiente`, `En progreso` o `Completada`).
- **Proyecto** (`codigo`, `nombre`, `fechaEntrega`) que agrupa equipo y tareas.
- **Incorporación automática**: al agregar una tarea, si su responsable aún no pertenece al equipo, se añade automáticamente sin duplicados.
- **Cálculo de avance**: calcula el porcentaje de progreso del proyecto según las tareas completadas.
- **Reportes desacoplados**: interfaz `ReporteInterface` implementada por `ReporteConsola` (texto plano) y `ReporteHtml` (vista web).

**Pilares de POO aplicados en este módulo:**
- **Encapsulamiento**: propiedades privadas y validaciones en `Integrante`, `Tarea` y `Proyecto`.
- **Abstracción**: contrato desacoplado mediante `ReporteInterface`.
- **Polimorfismo**: intercambio transparente entre `ReporteConsola` y `ReporteHtml` a través de `ReporteInterface`.

---

## Cómo ejecutar

### Desde consola (PHP CLI)

```bash
# Ejecutar cualquier ejercicio básico
php 1.php
php 7.php
php veterinaria.php

# Ejecutar el Sistema de Gestión de Proyectos (salida en consola)
php 80_SistemaGestionProyectos/index.php
```

### Desde el navegador (XAMPP)

1. Inicia **Apache** en el panel de control de XAMPP.
2. Abre en tu navegador:
   - Ejercicios individuales: `http://localhost/POOPHP/1.php` (hasta `10.php`) o `http://localhost/POOPHP/veterinaria.php`
   - Sistema de Gestión de Proyectos (HTML): `http://localhost/POOPHP/80_SistemaGestionProyectos/index.php`
   - Sistema de Gestión de Proyectos (texto plano): `http://localhost/POOPHP/80_SistemaGestionProyectos/index.php?formato=consola`
