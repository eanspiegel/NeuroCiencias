<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestTypesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('test_types')->insert([
            ['name' => 'VINELAND 3', 'description' => 'Este formulario contiene preguntas sobre los comportamientos adaptativos del niño(a) o adulto(a) que estás describiendo. Los comportamientos adaptativos son las cosas que la gente hace en el diario vivir para comunicarse, cuidarse a sí mismo(a) y llevarse bien con las demás personas.'],
            ['name' => 'ASQ', 'description' => 'Este formulario contiene preguntas sobre el desarrollo de su hijo(a) en las áreas de comunicación, motricidad gruesa, motricidad fina, resolución de problemas y habilidades sociales.'],
            ['name' => 'AUDIOLOGÍA', 'description' => 'Este formulario evalúa la capacidad auditiva del paciente para detectar posibles deficiencias o pérdidas auditivas que puedan afectar su comunicación y desarrollo.'],
            ['name' => 'OPTIMETRÍA', 'description' => 'Este formulario permite identificar problemas visuales mediante la evaluación de la agudeza visual y otras funciones oculares importantes para el aprendizaje y la vida diaria.'],
            ['name' => 'SCQ', 'description' => 'El Cuestionario de Comunicación Social (SCQ) evalúa comportamientos relacionados con trastornos del espectro autista en niños, especialmente en aspectos de comunicación, reciprocidad social e intereses restringidos.'],
            ['name' => 'TONI', 'description' => 'El Test de Inteligencia No Verbal (TONI) evalúa la inteligencia general mediante tareas abstractas que no requieren lenguaje, siendo útil para personas con dificultades del habla o del idioma.'],
            ['name' => 'CBCL', 'description' => 'El Cuestionario de Comportamiento Infantil (CBCL) recopila información sobre una amplia gama de problemas emocionales y conductuales en niños y adolescentes, según la percepción de los padres o cuidadores.'],
            ['name' => 'SCL-90-R', 'description' => 'El SCL-90-R es un inventario psicológico que evalúa una variedad de síntomas psicológicos y emocionales en adultos, incluyendo depresión, ansiedad, hostilidad, somatización, entre otros.'],
            ['name' => 'DAST', 'description' => 'La Prueba de Detección de Consumo de Drogas (DAST) está diseñada para identificar el abuso de sustancias no alcohólicas y sus consecuencias psicológicas y sociales.'],
            ['name' => 'AUDIT', 'description' => 'El Test de Identificación de Trastornos por Consumo de Alcohol (AUDIT) evalúa el uso de alcohol y ayuda a identificar patrones de consumo nocivos o dependientes.'],
            ['name' => 'PID', 'description' => 'El Inventario de Desregulación Emocional PID evalúa dimensiones de personalidad y patrones emocionales problemáticos que podrían estar relacionados con trastornos de la personalidad.'],
            ['name' => 'COHEN', 'description' => 'La Escala de Estrés Percibido de Cohen mide el nivel de estrés que una persona ha sentido durante el último mes, basándose en su percepción de control, sobrecarga e imprevisibilidad.'],
            ['name' => 'FAB', 'description' => 'La Batería de Evaluación Frontal (FAB) examina las funciones ejecutivas asociadas al lóbulo frontal, como la planificación, la flexibilidad mental, el control inhibitorio y la conducta motora.'],
            ['name' => 'MOCA', 'description' => 'La Evaluación Cognitiva de Montreal (MoCA) es una herramienta de detección rápida para evaluar deterioro cognitivo leve, abordando la memoria, atención, lenguaje, habilidades visuoespaciales y orientación.']
        ]);
    }
}

