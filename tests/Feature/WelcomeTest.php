<?php

it('returns 200 on the welcome page', function (): void {
    $response = $this->get('/');

    $response->assertStatus(200);
});
