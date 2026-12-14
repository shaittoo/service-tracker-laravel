<?php

test('the home page redirects to the service request list', function () {
    $response = $this->get('/');

    $response->assertRedirect('/service-requests');
});
