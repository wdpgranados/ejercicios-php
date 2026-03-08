<?php
class Libro {
    public $titulo;
    public $autor;
    private $disponible;

    // Constructor: al crear un libro, se asume que está disponible
    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->disponible = true; // Por defecto, el libro está disponible
    }

    // Método para mostrar información del libro
    public function mostrarInfo() {
        $estado = $this->disponible ? "Disponible" : "Prestado";
        return "Título: {$this->titulo} | Autor: {$this->autor} | Estado: {$estado}";
    }

    // Método para prestar el libro
    public function prestar() {
        if ($this->disponible) {
            $this->disponible = false;
            return "✅ El libro '{$this->titulo}' ha sido prestado.";
        } else {
            return "❌ Lo siento, el libro '{$this->titulo}' ya está prestado.";
        }
    }

    // Método para devolver el libro
    public function devolver() {
        if (!$this->disponible) {
            $this->disponible = true;
            return "✅ El libro '{$this->titulo}' ha sido devuelto.";
        } else {
            return "❌ El libro '{$this->titulo}' no está prestado.";
        }
    }
}

// Crear dos libros
$libro1 = new Libro("Cien años de soledad", "Gabriel García Márquez");
$libro2 = new Libro("1984", "George Orwell");

// Mostrar información inicial
echo "<h3>📚 Estado inicial:</h3>";
echo $libro1->mostrarInfo() . "<br>";
echo $libro2->mostrarInfo() . "<br><br>";

// Prestar un libro
echo "<h3>📦 Préstamo:</h3>";
echo $libro1->prestar() . "<br>";
echo $libro1->prestar() . "<br><br>"; // Intentar prestarlo de nuevo

// Mostrar estado después del préstamo
echo "<h3>🔄 Estado después del préstamo:</h3>";
echo $libro1->mostrarInfo() . "<br>";

// Devolver el libro
echo "<h3>↩️ Devolución:</h3>";
echo $libro1->devolver() . "<br>";

// Mostrar estado final
echo "<h3>✅ Estado final:</h3>";
echo $libro1->mostrarInfo();
?>