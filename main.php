<?php

class Estudiante { //se crea la clase padre con los datos a heredar a cada subclase

    protected static $contadorMatriculas = 1;
    protected $nombre;
    protected $edad;
    protected $carrera;
    protected $matricula;

    public function __construct($nombre, $edad, $carrera)
    {
        $this->matricula = self::$contadorMatriculas;
        self::$contadorMatriculas++;

        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->carrera = $carrera;
    }

    public function datos(){
        return "Matricula: " . $this->matricula .
        " | Nombre: " . $this->nombre .
        " | Edad: " . $this->edad .
        " | Carrera: " . $this->carrera;
    }
}

class EstudianteLicenciatura extends Estudiante { //se crea la primer subclase, se le agregan atributos

    private $tetramestre;

    public function __construct($nombre,$edad,$carrera,$tetramestre){
        parent::__construct($nombre,$edad,$carrera);
        $this->tetramestre = $tetramestre;
    }

    public function datos(){
        return parent::datos() . " | Tetramestre: " . $this->tetramestre.
        " | Tipo: Licenciatura";
    }
}

class EstudianteMaestria extends Estudiante { //se crea una segunda subclase e igual se le agregan atributos

    private $semestre;

    public function __construct($nombre,$edad,$carrera,$semestre){
        parent::__construct($nombre,$edad,$carrera);
        $this->semestre = $semestre;
    }

    public function datos(){
        return parent::datos() . " | Semestre: " . $this->semestre.
        " | Tipo: Maestria";
    }
}

$estudiantes = [];

for ($i = 0; $i < 2; $i++) {

    echo "\n--- Registro de estudiante Licenciatura ---\n";

    $nombre = readline("Ingresa el nombre: ");
    $edad = readline("Ingresa la edad: ");
    $carrera = readline("Ingresa la carrera: ");
    $tetramestre = readline("Ingresa el tetramestre: ");

    $estudiantes[] = new EstudianteLicenciatura($nombre,$edad,$carrera,$tetramestre);
}

echo "\n--- Registro de estudiante Maestria---\n";

$nombre = readline("Ingresa el nombre: ");
$edad = readline("Ingresa la edad: ");
$carrera = readline("Ingresa la carrera: ");
$semestre = readline("Ingresa el semestre: ");

$estudiantes[] = new EstudianteMaestria($nombre,$edad,$carrera,$semestre);

echo "\nLista de estudiantes\n";

foreach ($estudiantes as $est) {
    echo $est->datos() . "\n";
}