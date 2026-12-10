<?php

namespace Tests\Feature;

use Tests\TestCase;

class PdfWorkspaceTest extends TestCase
{
    public function test_the_pdf_workspace_lists_all_browser_tools(): void
    {
        $response = $this->withoutVite()->get('/');

        $response->assertOk()
            ->assertSee('Merge PDFs')
            ->assertSee('Split a PDF')
            ->assertSee('Password protect')
            ->assertSee('Add a watermark')
            ->assertSee('Reorder pages')
            ->assertSee('Rotate pages')
            ->assertSee('your files are never uploaded');
    }
}