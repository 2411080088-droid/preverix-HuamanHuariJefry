<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/auditor/Auditor.php';

final class AuditorTest extends TestCase
{
    public function testCeldaSinEvidencia(): void
    {
        $this->assertSame(
            ['sin_evidencia', 'Sin evidencia'],
            $this->clasificar([])
        );
    }

    public function testCeldaSoloSugerida(): void
    {
        $this->assertSame(
            ['solo_sugerida', 'Solo sugerida'],
            $this->clasificar([
                ['estado_evidencia' => 'sugerido_preverix', 'estado_vigencia' => 'vigente_con_evidencia'],
            ])
        );
    }

    public function testCeldaConEvidenciaDelCliente(): void
    {
        $this->assertSame(
            ['con_evidencia_cliente', 'Con evidencia del cliente'],
            $this->clasificar([
                ['estado_evidencia' => 'confirmado_cliente', 'estado_vigencia' => 'vigente_con_evidencia'],
            ])
        );
    }

    public function testTodasLasCeldasCubiertasMuestraFraseDeCierre(): void
    {
        $this->assertSame(
            'Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos',
            Auditor::mensajeCierre(true)
        );
        $this->assertNull(Auditor::mensajeCierre(false));
    }

    private function clasificar(array $afirmaciones): array
    {
        $metodo = new ReflectionMethod(Auditor::class, 'clasificar');
        $metodo->setAccessible(true);
        $auditor = (new ReflectionClass(Auditor::class))->newInstanceWithoutConstructor();
        return $metodo->invoke($auditor, $afirmaciones);
    }
}
