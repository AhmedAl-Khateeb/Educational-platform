<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MessageRequest;
use App\Models\Message;
use App\Traits\HttpResponse;

class MessageController extends Controller
{
    use HttpResponse;

    public function store(MessageRequest $request)
    {
        Message::create($request->validated());
        return $this->okResponse(message: translate_success_message('message', 'created'));
    }
}
