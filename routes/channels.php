<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('testing-channel', function () {
    return true;
});
