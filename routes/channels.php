<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat_real_time', function ($user, $id) {
    return true;
});
