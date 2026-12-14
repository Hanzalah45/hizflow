<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReviewProfilesTest extends TestCase
{
    public function test_no_review_section_without_real_reviews(): void
    {
        config(['site.reviews' => []]);
        $this->get('/')->assertOk()->assertDontSee('id="reviews"', false)->assertDontSee('No reviews yet')->assertSee('From the blog');
    }

    public function test_a_link_alone_shows_only_in_the_footer(): void
    {
        config(['site.reviews' => [['key' => 'TRUSTPILOT', 'name' => 'Trustpilot', 'url' => 'https://www.trustpilot.com/review/hizflow.tech', 'rating' => null, 'count' => null]]]);
        $this->get('/')->assertOk()->assertDontSee('id="reviews"', false)->assertSee('Review us on Trustpilot');
    }

    public function test_rating_shows_only_when_copied_in(): void
    {
        config(['site.reviews' => [['key' => 'TRUSTPILOT', 'name' => 'Trustpilot', 'url' => 'https://www.trustpilot.com/review/hizflow.tech', 'rating' => '4.8', 'count' => '12']]]);
        $this->get('/')->assertOk()->assertSee('id="reviews"', false)->assertSee('Rating across 12 reviews on Trustpilot');
    }
}
