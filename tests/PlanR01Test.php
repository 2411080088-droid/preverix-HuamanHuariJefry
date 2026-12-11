<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/auditor/PlanR01Validator.php';

final class PlanR01Test extends TestCase
{
    private PDO $pdo;
    private PlanR01Validator $validador;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec('CREATE TABLE cargos (id INTEGER PRIMARY KEY)');
        $this->pdo->exec(
            'CREATE TABLE afirmaciones (
                id INTEGER PRIMARY KEY,
                estado_evidencia TEXT NOT NULL,
                es_historico INTEGER NOT NULL DEFAULT 0,
                fuente_id INTEGER NOT NULL
            )'
        );
        $this->pdo->exec('CREATE TABLE fuentes (id INTEGER PRIMARY KEY, es_simulada INTEGER NOT NULL)');
        $this->pdo->exec('INSERT INTO cargos (id) VALUES (1)');
        $this->pdo->exec(
            "INSERT INTO fuentes (id, es_simulada) VALUES (1, 0), (2, 1)"
        );
        $this->pdo->exec(
            "INSERT INTO afirmaciones (id, estado_evidencia, es_historico, fuente_id)
             VALUES (1, 'confirmado_cliente', 0, 1),
                    (2, 'reportado_tercero', 0, 1)"
        );
        $this->validador = new PlanR01Validator($this->pdo);
    }

    public function testPlanValidoEsAceptado(): void
    {
        $this->assertTrue($this->validador->validar($this->planValido())['ok']);
    }

    public function testPlanConPasoSinCitaEsRechazado(): void
    {
        $plan = $this->planValido();
        $plan['plan_r01'][0]['afirmaciones_citadas'] = [];

        $this->assertFalse($this->validador->validar($plan)['ok']);
    }

    public function testPlanQueMezclaPertinenciaYConfianzaEsRechazado(): void
    {
        $plan = $this->planValido();
        $plan['plan_r01'][0]['afirmaciones_citadas'] = ['AF-1', 'AF-2'];

        $this->assertFalse($this->validador->validar($plan)['ok']);
    }

    private function planValido(): array
    {
        $acciones = [
            'Registrar interés en el portal oficial',
            'Elegir la categoría de producto',
            'Identificar interlocutor en contratos',
            'Preparar presentación de FRP',
            'Evaluar requisitos y solicitar cotización',
        ];

        $pasos = [];
        foreach ($acciones as $indice => $accion) {
            $pasos[] = [
                'paso' => $indice + 1,
                'accion' => $accion,
                'cargo_o_canal' => 'Portal oficial',
                'pertinencia' => 'alta',
                'confianza' => 'confirmado_cliente',
                'afirmaciones_citadas' => ['AF-1'],
                'es_verificacion' => false,
                'simulado' => false,
            ];
        }

        return [
            'plan_r01' => $pasos,
            'vacios_que_limitan_el_plan' => [],
            'advertencia' => 'El plan no garantiza una solicitud de cotización.',
        ];
    }
}
