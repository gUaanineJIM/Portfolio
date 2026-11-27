<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_journal_renders_every_chapter_without_database_access(): void
    {
        config(['database.default' => 'unconfigured', 'session.driver' => 'file', 'cache.default' => 'file']);
        $this->withoutVite()->get('/')->assertOk()
            ->assertSee('Behind the code.')->assertSee('Tools of the trade.')
            ->assertSee('From idea to application.')->assertSee('A journey in progress.')
            ->assertSee('Room to keep growing.')->assertSee('The story at a glance.')
            ->assertSee('Let’s write what’s next.')->assertSee('Open My Portfolio')
            ->assertSee('iKwenta')->assertSee('HRIS');
    }

    public function test_missing_personal_links_and_resume_are_explicit_placeholders(): void
    {
        config(['portfolio.email' => null, 'portfolio.github' => null, 'portfolio.linkedin' => null, 'portfolio.resume' => 'files/missing-test-resume.pdf']);
        $this->withoutVite()->get('/')->assertOk()->assertSee('Résumé not available yet')
            ->assertSee('Not added yet')->assertDontSee('href="mailto:', false)->assertDontSee('Download Résumé');
    }

    public function test_configured_links_are_safe_and_email_becomes_actionable(): void
    {
        config(['portfolio.email' => 'developer@example.com', 'portfolio.github' => 'https://github.com/example', 'portfolio.linkedin' => 'javascript:alert(1)']);
        $this->withoutVite()->get('/')->assertOk()->assertSee('href="mailto:developer@example.com"', false)
            ->assertSee('href="https://github.com/example"', false)->assertSee('rel="noopener noreferrer"', false)
            ->assertDontSee('href="javascript:', false);
    }

    public function test_pdf_open_and_download_links_enable_when_resume_file_exists(): void
    {
        $fixture = public_path('files/resume-test-fixture.pdf');
        file_put_contents($fixture, "%PDF-1.4\n% Test fixture\n%%EOF");
        try {
            config(['portfolio.resume' => 'files/resume-test-fixture.pdf']);
            $this->withoutVite()->get('/')->assertOk()->assertSee('Open résumé PDF')->assertSee('Download Résumé')->assertSee('type="application/pdf"', false)->assertSee('download', false);
        } finally {
            unlink($fixture);
        }
    }
}
