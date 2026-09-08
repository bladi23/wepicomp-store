<?php

namespace Tests\Feature;

use JsonException;
use Tests\TestCase;

class TraceabilityDocumentationTest extends TestCase
{
    /** @throws JsonException */
    public function test_every_requirement_has_valid_traceability_references(): void
    {
        $requirements = json_decode(
            file_get_contents(base_path('docs/trazabilidad.json')),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        $this->assertNotEmpty($requirements);
        $ids = [];

        foreach ($requirements as $requirement) {
            $this->assertMatchesRegularExpression('/^(RF|RNF)-\d{3}$/', $requirement['id']);
            $this->assertNotContains($requirement['id'], $ids, "El requisito {$requirement['id']} está duplicado.");
            $this->assertSame('Verificado', $requirement['estado']);
            $this->assertNotEmpty($requirement['nombre']);
            $this->assertNotEmpty($requirement['implementacion']);
            $this->assertNotEmpty($requirement['pruebas']);

            foreach (array_merge($requirement['implementacion'], $requirement['pruebas']) as $path) {
                $this->assertFileExists(base_path($path), "La referencia {$path} de {$requirement['id']} no existe.");
            }

            $ids[] = $requirement['id'];
        }

        $this->assertContains('RNF-004', $ids);
    }
}
