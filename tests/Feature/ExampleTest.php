<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_catalog(): void
    {
        $this->get('/')->assertRedirect('/catalog');
        $this->get('/catalog/airport')->assertSee('Алматы');
        $this->get('/catalog/airport/Алматы')->assertSee('KC104')->assertDontSee('DV723');
        $this->get('/catalog/stats')->assertSee('89950');
        $this->get('/catalog/code/DV-0723')->assertSee('DV723');
        $this->get('/catalog/abc')->assertNotFound();
        $this->get('/hello/Ахат')->assertSee('Привет, Ахат!');
    }

    public function test_feedback(): void
    {
        $this->followingRedirects()->post('/feedback', ['message' => '<b>жирный</b>'])
            ->assertSee('<b>жирный</b>')->assertDontSee('<b>жирный</b>', false);
    }
}
