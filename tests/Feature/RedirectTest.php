<?php

test('the application redirects on visiting root path', function () {
    $this->get('/')
        ->assertRedirect('/home');
});
