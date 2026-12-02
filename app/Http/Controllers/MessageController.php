<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Http\Requests\StoreMessageRequest;

class MessageController extends Controller
{
public function store(StoreMessageRequest $request)
{
Message::create(
$request->validated()
);

return redirect()
    ->route('admin.dashboard')
    ->with(
        'success',
        'Message sent successfully!'
    );
}
}