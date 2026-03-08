<?php

interface Organismo {
    public function alimentar();     // Acción para obtener energía
    public function reproducir();    // Intento de reproducción
    public function morir();         // Cambia estado a muerto
    public function getEnergia();    // Devuelve la energía actual
}

// Trait para habilidades especiales
trait HabilidadesEspeciales {
    public function camuflaje() {
        // Aquí podríamos reducir probabilidad de ser cazado
        echo "{$this->nombre} usa camuflaje.\n";
    }

    public function migrar() {
        // Podríamos cambiar de zona dentro del ambiente
        echo "{$this->nombre} migra a otra zona.\n";
    }
}

abstract class SerVivo implements Organismo {
    protected string $nombre;
    protected int $energia;
    protected int $edad;
    protected bool $estaVivo;

    public function __construct(string $nombre, int $energiaInicial = 50) {
        $this->nombre   = $nombre;
        $this->energia  = $energiaInicial;
        $this->edad     = 0;
        $this->estaVivo = true;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getEnergia(): int {
        return $this->energia;
    }

    public function estaVivo(): bool {
        return $this->estaVivo;
    }

    public function morir() {
        $this->estaVivo = false;
        echo "{$this->nombre} ha muerto.\n";
    }

    // Envejecer un ciclo
    public function envejecer() {
        $this->edad++;
        $this->energia -= 5; // costo mínimo de vivir
        if ($this->edad > 20 || $this->energia <= 0) {
            $this->morir();
        }
    }

    // Estas dos quedan abstractas: cada tipo de ser vivo las implementa a su manera
    abstract public function alimentar();
    abstract public function reproducir();
}

class Planta extends SerVivo {
    private string $tipoPlanta;
    private int $nivelFotosintesis; // 1 a 10

    public function __construct(string $nombre, string $tipoPlanta) {
        parent::__construct($nombre, rand(20, 40)); // energía inicial aleatoria
        $this->tipoPlanta       = $tipoPlanta;
        $this->nivelFotosintesis = rand(3, 8);
    }

    public function fotosintesis() {
        // La planta gana energía según su nivel de fotosíntesis
        $ganancia = $this->nivelFotosintesis * 2;
        $this->energia += $ganancia;
        echo "{$this->nombre} realiza fotosíntesis y gana {$ganancia} de energía.\n";
    }

    public function alimentar() {
        // Para la planta, alimentarse es hacer fotosíntesis
        $this->fotosintesis();
    }

    public function reproducir() {
        // Podríamos devolver una nueva Planta si tiene bastante energía
        if ($this->energia >= 80) {
            $this->energia -= 30; // costo de reproducción
            echo "{$this->nombre} se reproduce y genera una nueva planta.\n";
            return new Planta($this->nombre . "_hijo", $this->tipoPlanta);
        }
        return null;
    }
}

class Herbivoro extends SerVivo {
    use HabilidadesEspeciales;

    private int $velocidad;
    private string $dieta; // por simplicidad, un texto

    public function __construct(string $nombre) {
        parent::__construct($nombre, rand(40, 70));
        $this->velocidad = rand(5, 10);
        $this->dieta     = "Plantas";
    }

    // Come una planta y gana energía
    public function pastar(Planta $planta) {
        if (!$this->estaVivo) return;

        $energiaComida = min(20, $planta->getEnergia());
        $this->energia += $energiaComida;
        echo "{$this->nombre} pasta sobre {$planta->getNombre()} y gana {$energiaComida} de energía.\n";
    }

    public function alimentar() {
        // La acción concreta de comer se decide en el Ambiente (a qué planta).
        // Aquí sólo dejamos un mensaje genérico.
        echo "{$this->nombre} busca plantas para comer.\n";
    }

    public function reproducir() {
        if ($this->energia >= 90 && $this->edad >= 3) {
            $this->energia -= 40;
            echo "{$this->nombre} se reproduce y nace un nuevo herbívoro.\n";
            return new Herbivoro($this->nombre . "_cria");
        }
        return null;
    }
}

class Carnivoro extends SerVivo {
    use HabilidadesEspeciales;

    private int $fuerza;
    private int $vision;

    public function __construct(string $nombre) {
        parent::__construct($nombre, rand(50, 80));
        $this->fuerza = rand(7, 10);
        $this->vision = rand(5, 10);
    }

    public function cazar(Herbivoro $presa) {
        if (!$this->estaVivo || !$presa->estaVivo()) return;

        // Lógica simple: si fuerza + visión > energía de la presa, la caza
        $poderCaza = $this->fuerza + $this->vision;
        if ($poderCaza > $presa->getEnergia()) {
            $ganancia = $presa->getEnergia();
            $this->energia += $ganancia;
            $presa->morir();
            echo "{$this->nombre} caza a {$presa->getNombre()} y gana {$ganancia} de energía.\n";
        } else {
            // La caza falla, pero gasta energía
            $this->energia -= 10;
            echo "{$this->nombre} intenta cazar a {$presa->getNombre()} pero falla.\n";
        }
    }

    public function alimentar() {
        echo "{$this->nombre} busca herbívoros para cazar.\n";
    }

    public function reproducir() {
        if ($this->energia >= 100 && $this->edad >= 4) {
            $this->energia -= 50;
            echo "{$this->nombre} se reproduce y nace un nuevo carnívoro.\n";
            return new Carnivoro($this->nombre . "_cria");
        }
        return null;
    }
}

class Descomponedor extends SerVivo {
    public function __construct(string $nombre) {
        parent::__construct($nombre, rand(30, 50));
    }

    public function descomponer(SerVivo $organismoMuerto) {
        // Convierte restos en energía para el descomponedor
        if ($organismoMuerto->estaVivo()) return;

        $ganancia = 15;
        $this->energia += $ganancia;
        echo "{$this->nombre} descompone a {$organismoMuerto->getNombre()} y gana {$ganancia} de energía.\n";
    }

    public function alimentar() {
        echo "{$this->nombre} busca organismos muertos para descomponer.\n";
    }

    public function reproducir() {
        if ($this->energia >= 70) {
            $this->energia -= 25;
            echo "{$this->nombre} se reproduce y nace un nuevo descomponedor.\n";
            return new Descomponedor($this->nombre . "_hijo");
        }
        return null;
    }
}

class Ambiente {
    /** @var Organismo[] */
    private array $organismos = [];
    private string $clima;
    private int $recursos; // por ejemplo, nutrientes en el suelo

    public function __construct(string $clima = "Templado", int $recursos = 100) {
        $this->clima    = $clima;
        $this->recursos = $recursos;
    }

    public function agregarOrganismo(Organismo $organismo) {
        $this->organismos[] = $organismo;
    }

    // Filtra organismos por tipo y estado (vivos/muertos)
    private function filtrarPorTipo(string $tipo, bool $soloVivos = true): array {
        return array_filter($this->organismos, function($org) use ($tipo, $soloVivos) {
            if (!($org instanceof $tipo)) return false;
            if ($soloVivos && $org instanceof SerVivo && !$org->estaVivo()) return false;
            return true;
        });
    }

    public function simularCiclo() {
        echo "=============================\n";
        echo "   NUEVO CICLO DE SIMULACIÓN\n";
        echo "=============================\n";

        // 1. Plantas → fotosíntesis
        $plantas = $this->filtrarPorTipo(Planta::class);
        foreach ($plantas as $planta) {
            /** @var Planta $planta */
            $planta->alimentar();
        }

        // 2. Herbívoros → comen plantas
        $herbivoros = $this->filtrarPorTipo(Herbivoro::class);
        foreach ($herbivoros as $herbivoro) {
            /** @var Herbivoro $herbivoro */
            $herbivoro->alimentar();
            // Buscar una planta al azar
            $plantasVivas = $this->filtrarPorTipo(Planta::class);
            if (!empty($plantasVivas)) {
                $plantaObjetivo = $plantasVivas[array_rand($plantasVivas)];
                $herbivoro->pastar($plantaObjetivo);
            }
        }

        // 3. Carnívoros → cazan herbívoros
        $carnivoros = $this->filtrarPorTipo(Carnivoro::class);
        foreach ($carnivoros as $carnivoro) {
            /** @var Carnivoro $carnivoro */
            $carnivoro->alimentar();
            $herbivorosVivos = $this->filtrarPorTipo(Herbivoro::class);
            if (!empty($herbivorosVivos)) {
                $presa = $herbivorosVivos[array_rand($herbivorosVivos)];
                $carnivoro->cazar($presa);
            }
        }

        // 4. Envejecer, reproducirse y marcar muertos
        $nuevosOrganismos = [];
        foreach ($this->organismos as $organismo) {
            if ($organismo instanceof SerVivo && $organismo->estaVivo()) {
                $organismo->envejecer();
                $hijo = $organismo->reproducir();
                if ($hijo instanceof Organismo) {
                    $nuevosOrganismos[] = $hijo;
                }
            }
        }

        // 5. Descomponedores → absorben energía de muertos
        $descomponedores = $this->filtrarPorTipo(Descomponedor::class);
        $muertos = array_filter($this->organismos, function($org) {
            return $org instanceof SerVivo && !$org->estaVivo();
        });

        foreach ($descomponedores as $des) {
            /** @var Descomponedor $des */
            foreach ($muertos as $muerto) {
                $des->descomponer($muerto);
                $this->recursos += 5; // nutrientes devueltos al ambiente
            }
        }

        // Eliminar muertos del arreglo principal (opcional)
        $this->organismos = array_filter($this->organismos, function($org) {
            return !($org instanceof SerVivo) || $org->estaVivo();
        });

        // Agregar nuevos nacidos
        foreach ($nuevosOrganismos as $nuevo) {
            $this->agregarOrganismo($nuevo);
        }

        // Mostrar resumen del ciclo
        echo "Resumen del ciclo:\n";
        foreach ($this->organismos as $org) {
            if ($org instanceof SerVivo) {
                echo "- {$org->getNombre()} (" . get_class($org) . ") | Energía: {$org->getEnergia()}\n";
            }
        }
        echo "Recursos del ambiente: {$this->recursos}\n\n";
    }
}

// ===================
// EJEMPLO DE USO
// ===================
$ambiente = new Ambiente("Templado", 100);

// Nacimiento inicial: energía y características aleatorias
$ambiente->agregarOrganismo(new Planta("Arbol1", "Árbol"));
$ambiente->agregarOrganismo(new Planta("Pasto1", "Pasto"));
$ambiente->agregarOrganismo(new Herbivoro("Ciervo1"));
$ambiente->agregarOrganismo(new Herbivoro("Conejo1"));
$ambiente->agregarOrganismo(new Carnivoro("Lobo1"));
$ambiente->agregarOrganismo(new Descomponedor("Hongo1"));

// Simulamos 3 ciclos
for ($i = 1; $i <= 3; $i++) {
    echo "CICLO {$i}\n";
    $ambiente->simularCiclo();
}

?>
