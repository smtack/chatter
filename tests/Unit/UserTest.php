<?php

use App\Models\User;

test('it formats the users full name', function () {
    $user = new User([
        'name' => 'John',
        'surname' => 'Smith',
    ]);

    expect($user->full_name)->toBe('John Smith');
});
