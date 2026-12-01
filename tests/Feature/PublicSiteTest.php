<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_portfolio_home_page_is_successful(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('PublicSite/Home')
            ->missing('page')
            ->has('institution')
            ->where('isPublicSite', true)
        );
    }

    public function test_legacy_home_url_redirects_to_the_portfolio(): void
    {
        $this->get('/home')->assertRedirect('/');
    }

    public function test_contact_form_validates_and_returns_success(): void
    {
        $this->from('/')
            ->post('/contact', [
                'name' => 'Sara Ahmed',
                'email' => 'sara@example.com',
                'phone' => '+92 300 1234567',
                'subject' => 'Project enquiry',
                'message' => 'I would like to discuss a new Laravel project.',
            ])
            ->assertRedirect('/')
            ->assertSessionHas('success');
    }

    public function test_contact_form_requires_all_fields(): void
    {
        $this->from('/')
            ->post('/contact', [])
            ->assertRedirect('/')
            ->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'message']);
    }
}
