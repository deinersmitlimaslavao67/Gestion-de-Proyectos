<?php
/**
 * Practica de Namespaces y Herencia en PHP POO (contexto Veterinaria).
 * Define una clase base "personas" y tres clases hijas que extienden sus propiedades y comportamiento.
 */

// Namespace que agrupa todas las clases de este archivo bajo "personas".
namespace personas;

// ============================================================================
// CLASE BASE: personas
// Contiene los atributos comunes (nombre, edad, documento, contacto) y metodos base.
// ============================================================================
class personas{
        // Propiedades publicas compartidas con las subclases mediante herencia.
        public string $nombre;
        public int $edad;
        public int $documento;
        public string $contacto;

        // Constructor: inicializa los datos basicos al crear una persona.
        public function __construct (
            string $nombre,
            int $edad,
            int $documento,
            string $contacto) 
        {
            $this->nombre = $nombre;
            $this->edad = $edad;
            $this->documento = $documento;
            $this->contacto = $contacto;
        }

            
        
    
        // Metodo base para saludar mostrando los datos de la persona.
        public function SaludarP(): string
        {
            return "eyyy muy buenas a todos guapisimos aqui {$this->nombre} en un nuevo directo
            programando en php usando POO, usando esta logica le dare mis datos personales
            para q saquen un prestamo a mi nombre y me endeuden con 20 prostitutas, tengo {$this->edad} años, 
            mi numero de documento es {$this->documento} y me contactas por {$this->contacto}";
        }
    
    // Metodo base para despedirse.
    public function DespedirseP(): string {
        return "nos vemos chavales";
        }
    }

    // ============================================================================
    // CLASE HIJA: veterinario (hereda de personas)
    // Agrega especialidad y jornada, reutilizando el constructor padre con parent::__construct().
    // ============================================================================
    class veterinario extends personas{
            public string $especialidad;
            public string $jornada;
            public function __construct(string $nombre,
            int $edad,
            int $documento,
            string $especialidad,
            string $jornada) {
                parent::__construct($nombre, $edad, $documento, "");
                $this->especialidad = $especialidad;
                $this->jornada = $jornada;

            
        }
    // Metodo propio de veterinario para presentarse con su especialidad y jornada.
    public function Presentarse(): string {
    return "Hola cabrones de mierda soy {$this->nombre}
        tengo unos jodidos {$this->edad} años, identificado con {$this->documento}, con especialidad
        en {$this->especialidad} y en esta mierda de veterinaria me exclavisan
        pues tengo una puta {$this->jornada} y el dia de hoy
        les traigo una creepypasta que los hara mear";
        }
    // Metodo de despedida especifico de veterinario.
    public function DespedirseV(): string {
        return "nos vemos chavales";
        }
    }
    
    // ============================================================================
    // CLASE HIJA: cliente (hereda de personas)
    // Agrega los datos propios del cliente (mascota y direccion) y el metodo Solicitar().
    // ============================================================================
    class cliente extends personas{
        public string $mascota;
        public string $direccion;
        public function __construct(
            string $nombre,
            string $mascota,
            string $direccion
        ) {
            parent::__construct($nombre, 0, 0, "");
            $this->mascota = $mascota;
            $this->direccion = $direccion;
            
        }
        // Metodo propio del cliente para solicitar una cita para su mascota.
        public function Solicitar() {
            return "Hola papi, soy {$this->nombre} y vengo a solicitar una cita para mi bebe {$this->mascota} y vivo en {$this->direccion}";
        }

    }
    // ============================================================================
    // CLASE HIJA: personal (hereda de personas)
    // Agrega oficio y jornada, y el metodo TerminarJornada().
    // ============================================================================
    class personal extends personas{
        public string $oficio;
        public string $jornada;
        public function __construct(
            string $nombre,
            string $oficio,
            string $jornada
        ) {
            parent::__construct($nombre, 0, 0, "");
            $this->oficio = $oficio;
            $this->jornada = $jornada;
        }
        // Metodo que reporta la finalizacion de la jornada laboral del personal.
        public function TerminarJornada(){
            return "Jefe, mi nombre es {$this->nombre} mi oficio en la veterinaria es {$this->oficio}, con jornada {$this->jornada} y ya termino terminó";
        }
    }
// ============================================================================
// BLOQUE DE INSTANCIACION Y PRUEBAS
// Se crea un objeto de cada clase y se imprimen sus metodos con saltos HTML (<br>).
// ============================================================================
$persona1= new personas("Vegetta777", 18, 1080293019, "vegetagaymer@gmail.com");
$veterinario1= new veterinario ("el anticristo2009", 67, 6767676767, "Caninos y roedores","de 6:07am6:07pm");
$cliente1 = new cliente("jaime Ladino","caballero", "calle 10 #10-45");
$personal1 = new personal("Julio Casanova", "mamar penes", "de 6:07pm-6:07pm" );

echo $persona1->SaludarP() . "<br>";
echo $persona1->DespedirseP() . "<br>";
echo $veterinario1->Presentarse() . "<br>";
echo $veterinario1->DespedirseV() . "<br>";
echo $cliente1->Solicitar() . "<br>";
echo $personal1->TerminarJornada() . "<br>";

