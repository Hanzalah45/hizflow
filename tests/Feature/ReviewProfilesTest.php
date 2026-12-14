<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReviewProfilesTest extends TestCase
{
    public function test_without_links_the_section_says_there_are_no_reviews_yet(): void
    {
        config(['site.reviews' => []]);
        $this->get('/')->assertOk()->assertSee('id="reviews"', false)->assertSee('No reviews yet')->assertDontSee('out of 5')->assertDontSee('rev-stars', false)->assertSee('From the blog');
    }

    public function test_a_link_shows_the_card_without_a_made_up_rating(): void
    {
        config(['site.reviews' => [['key' => 'TRUSTPILOT', 'name' => 'Trustpilot', 'url' => 'https://www.trustpilot.com/review/hizflow.tech', 'rating' => null, 'count' => null]]]);
        $this->get('/')->assertOk()->assertSee('id="reviews"', false)->assertSee('Leave a review')->assertDontSee('out of 5')->assertSee('Review us on Trustpilot');
    }

    public function test_rating_shows_only_when_copied_in(): void
    {
        config(['site.reviews' => [['key' => 'TRUSTPILOT', 'name' => 'Trustpilot', 'url' => 'https://www.trustpilot.com/review/hizflow.tech', 'rating' => '4.8', 'count' => '12']]]);
        $this->get('/')->assertOk()->assertSee('id="reviews"', false)->assertSee('4.8 out of 5 from 12 reviews');
    }
}
