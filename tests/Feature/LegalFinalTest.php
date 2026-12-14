<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalFinalTest extends TestCase
{
    public function test_final_legal_pages_carry_no_draft_labels(): void
    {
        config(['site.legal' => [
            'entity' => 'Hanzalah Sohail', 'address' => 'Karachi, Pakistan', 'email' => 'privacy@hizflow.tech', 'hosting' => 'Render',
            'hosting_country' => 'Germany (Frankfurt)', 'mail_provider' => 'Brevo (Sendinblue SAS, France)', 'law' => 'Pakistan',
            'price' => 'Agreed in writing', 'refund' => 'Pro-rata', 'final' => true,
        ]]);

        foreach (['/privacy', '/terms', '/dpa', '/'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('(draft)')->assertDontSee('draft-banner', false)->assertDontSee('to be confirmed');
        }
        $this->get('/privacy')->assertSee('privacy@hizflow.tech');
    }

    public function test_pages_stay_marked_draft_until_every_fact_is_set(): void
    {
        config(['site.legal.email' => null, 'site.legal.final' => true]);
        $this->get('/privacy')->assertOk()->assertSee('Privacy policy (draft)');
    }
}
