<?php

// Clase Persona
class Persona {
    protected $nombre;
    protected $apellido;
    private $fechaNacimiento;
    private $genero;
    private $correo;
    private $direccion;
    private $cedula;

    public function __construct($nombre, $apellido, $fechaNacimiento, $genero, $correo, $direccion, $cedula) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->genero = $genero;
        $this->setCorreo($correo);
        $this->direccion = $direccion;
        $this->cedula = $cedula;
    }

    public function getNombreCompleto() {
        return $this->nombre . " " . $this->apellido;
    }

    public function getEdad() {
        $nacimiento = new DateTime($this->fechaNacimiento);
        $hoy = new DateTime();
        return $hoy->diff($nacimiento)->y;
    }

    public function getCedula() {
        return $this->cedula;
    }

    public function getCorreo() {
        return $this->correo;
    }

    public function setCorreo($correo) {
        if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->correo = $correo;
        } else {
            throw new InvalidArgumentException("Correo inválido: $correo");
        }
    }

    // Versión sencilla: devuelve el texto, no hace echo
    public function presentarse() {
        $nombreCompleto = $this->getNombreCompleto();
        $edad = $this->getEdad();
        $correo = $this->correo;

        $mensaje = "Hola, soy $nombreCompleto, tengo $edad años y mi correo es $correo.";
        return $mensaje;
    }

    public function __toString() {
        return $this->getNombreCompleto() . " (Cédula: " . $this->cedula . ")";
    }
}

// Clase Estudiante
class Estudiante extends Persona {
    private $codigo;
    private $carrera;

    public function __construct($nombre, $apellido, $fechaNacimiento, $genero, $correo, $direccion, $cedula, $codigo, $carrera) {
        parent::__construct($nombre, $apellido, $fechaNacimiento, $genero, $correo, $direccion, $cedula);
        $this->codigo = $codigo;
        $this->carrera = $carrera;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function getCarrera() {
        return $this->carrera;
    }

    public function presentarse() {
        // Reutilizamos el mensaje base de Persona
        $base = parent::presentarse();
        $mensaje = $base . " Soy estudiante de " . $this->carrera . " y mi código es " . $this->codigo . ".";
        return $mensaje;
    }
}

// Clase Docente
class Docente extends Persona {
    private $codigo;
    private $departamento;

    public function __construct($nombre, $apellido, $fechaNacimiento, $genero, $correo, $direccion, $cedula, $codigo, $departamento) {
        parent::__construct($nombre, $apellido, $fechaNacimiento, $genero, $correo, $direccion, $cedula);
        $this->codigo = $codigo;
        $this->departamento = $departamento;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function getDepartamento() {
        return $this->departamento;
    }

    public function presentarse() {
        $base = parent::presentarse();
        $mensaje = $base . " Soy docente del departamento de " . $this->departamento . " y mi código es " . $this->codigo . ".";
        return $mensaje;
    }
}

// Clase Materia
class Materia {
    private $codigo;
    private $nombre;
    private $docente; // Docente asignado

    public function __construct($codigo, $nombre) {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
    }

    public function asignarDocente(Docente $docente) {
        $this->docente = $docente;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function getDocente() {
        return $this->docente;
    }
}

// Año académico
class Periodo {
    private $anio;

    public function __construct($anio) {
        $this->anio = $anio;
    }

    public function getAnio() {
        return $this->anio;
    }
}

// Sección (A, B, C, etc.)
class Seccion {
    private $nombre;

    public function __construct($nombre) {
        $this->nombre = $nombre;
    }

    public function getNombre() {
        return $this->nombre;
    }
}

// Clase Matricula
class Matricula {
    private $estudiante;
    private $materia;
    private $periodo; 
    private $seccion;

    public function __construct(Estudiante $estudiante, Materia $materia, Periodo $periodo, Seccion $seccion) { 
        $this->estudiante = $estudiante;
        $this->materia = $materia;
        $this->periodo = $periodo; 
        $this->seccion = $seccion;
    }

    public function getEstudiante() {
        return $this->estudiante;
    }

    public function getMateria() {
        return $this->materia;
    }

    public function getPeriodo() { 
        return $this->periodo;
    }

    public function getSeccion() {
        return $this->seccion;
    }

    // Devuelve un texto con el detalle de la matrícula
    public function obtenerResumen() {
        $texto  = "Matrícula:\n";
        $texto .= "- Estudiante: " . $this->estudiante->getNombreCompleto() .
                  " (Cédula: " . $this->estudiante->getCedula() .
                  ", Código: " . $this->estudiante->getCodigo() . ")\n";
        $texto .= "- Materia: " . $this->materia->getNombre() .
                  " (Código: " . $this->materia->getCodigo() . ")\n";

        $docente = $this->materia->getDocente();
        if ($docente) {
            $texto .= "- Docente: " . $docente->getNombreCompleto() .
                      " (Cédula: " . $docente->getCedula() .
                      ", Código: " . $docente->getCodigo() . ")\n";
        } else {
            $texto .= "- Docente: [Sin asignar]\n";
        }

        $texto .= "- Año (Periodo): " . $this->periodo->getAnio() . "\n"; // Cambiado de Siglo a Periodo
        $texto .= "- Sección: " . $this->seccion->getNombre() . "\n";
        $texto .= "-------------------------\n";

        return $texto;
    }
}

// SISTEMA DE MATRÍCULAS

class SistemaMatriculas {
    private $estudiantes = [];
    private $docentes = [];
    private $materias = [];
    private $matriculas = [];

    // Agregar entidades al sistema (simula "registrar en la BD")
    public function agregarEstudiante(Estudiante $estudiante) {
        $this->estudiantes[] = $estudiante;
    }

    public function agregarDocente(Docente $docente) {
        $this->docentes[] = $docente;
    }

    public function agregarMateria(Materia $materia) {
        $this->materias[] = $materia;
    }

    // Matricular estudiante en una materia
    public function matricularEstudianteEnMateria(Estudiante $estudiante, Materia $materia, Periodo $periodo, Seccion $seccion) { // Cambiado de Siglo a Periodo
        $matricula = new Matricula($estudiante, $materia, $periodo, $seccion); // Cambiado de Siglo a Periodo
        $this->matriculas[] = $matricula;
        return $matricula;
    }

    // Obtener lista de materias por estudiante
    public function obtenerMateriasPorEstudiante(Estudiante $estudiante) {
        $materias = [];

        foreach ($this->matriculas as $matricula) {
            if ($matricula->getEstudiante() === $estudiante) {
                $materias[] = $matricula->getMateria();
            }
        }

        return $materias;
    }

    // Obtener lista de estudiantes por materia
    public function obtenerEstudiantesPorMateria(Materia $materia) {
        $estudiantes = [];

        foreach ($this->matriculas as $matricula) {
            if ($matricula->getMateria() === $materia) {
                $estudiantes[] = $matricula->getEstudiante();
            }
        }

        return $estudiantes;
    }

    // Mostrar materias de un estudiante
    public function mostrarMateriasDeEstudiante(Estudiante $estudiante) {
        $materias = $this->obtenerMateriasPorEstudiante($estudiante);

        echo "Materias de " . $estudiante->getNombreCompleto() . ":\n";
        if (empty($materias)) {
            echo "- No tiene materias matriculadas.\n";
        } else {
            foreach ($materias as $materia) {
                echo "- " . $materia->getCodigo() . " - " . $materia->getNombre() . "\n";
            }
        }
        echo "-------------------------\n";
    }

    // Mostrar estudiantes de una materia
    public function mostrarEstudiantesDeMateria(Materia $materia) {
        $estudiantes = $this->obtenerEstudiantesPorMateria($materia);

        echo "Estudiantes matriculados en " . $materia->getCodigo() . " - " . $materia->getNombre() . ":\n";
        if (empty($estudiantes)) {
            echo "- No hay estudiantes matriculados.\n";
        } else {
            foreach ($estudiantes as $estudiante) {
                echo "- " . $estudiante->getCodigo() . " - " . $estudiante->getNombreCompleto() . "\n";
            }
        }
        echo "-------------------------\n";
    }

    // Opcional: mostrar todas las matrículas del sistema
    public function mostrarTodasLasMatriculas() {
        if (empty($this->matriculas)) {
            echo "No hay matrículas registradas.\n";
            return;
        }

        foreach ($this->matriculas as $matricula) {
            echo $matricula->obtenerResumen();
        }
    }
}


// EJEMPLO 


try {
    // Creamos el sistema
    $sistema = new SistemaMatriculas();

    // Creamos estudiantes
    $estudiante1 = new Estudiante("Pedro", "Lustre", "2000-05-15", "M", "pedro.lustre@example.com", "Avenida Lurigancho 1562", "12345678", "E001", "Ingeniería");
    $estudiante2 = new Estudiante("María", "Lopez", "2001-03-10", "F", "maria.lopez@example.com", "Av. El Aire 789", "23456789", "E002", "Administración");

    // Creamos docentes
    $docente1 = new Docente("Ana", "García", "1985-10-20", "F", "ana.garcia@example.com", "Av. Siempre Viva 456", "87654321", "D001", "Matemáticas");

    // Creamos materias
    $materia1 = new Materia("MAT-101", "Matemáticas I");
    $materia2 = new Materia("ADM-201", "Introducción a la Administración");

    // Asignamos docente a materia1
    $materia1->asignarDocente($docente1);

    // Registramos en el sistema
    $sistema->agregarEstudiante($estudiante1);
    $sistema->agregarEstudiante($estudiante2);
    $sistema->agregarDocente($docente1);
    $sistema->agregarMateria($materia1);
    $sistema->agregarMateria($materia2);

    // Año y sección
    $periodo2025 = new Periodo(2025); 
    $seccionA = new Seccion("A");

    // Matriculamos
    $sistema->matricularEstudianteEnMateria($estudiante1, $materia1, $periodo2025, $seccionA); 
    $sistema->matricularEstudianteEnMateria($estudiante1, $materia2, $periodo2025, $seccionA); 
    $sistema->matricularEstudianteEnMateria($estudiante2, $materia1, $periodo2025, $seccionA); 

    // Mostramos todas las matrículas
    $sistema->mostrarTodasLasMatriculas();

    // Consultas específicas
    $sistema->mostrarMateriasDeEstudiante($estudiante1);
    $sistema->mostrarEstudiantesDeMateria($materia1);

    // Presentaciones
    echo $estudiante1->presentarse() . "\n";
    echo $docente1->presentarse() . "\n";

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>