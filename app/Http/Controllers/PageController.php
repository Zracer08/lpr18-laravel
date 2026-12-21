<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function feedbackForm()
    {
        return view('feedback');
    }

    public function feedbackSend(Request $request)
    {
        $data = $request->validate(['name' => 'nullable|string|max:80', 'message' => 'required|string|max:1000'],
            ['message.required' => 'Введите сообщение.', 'max' => 'Не более :max символов.']);
        $name = $data['name'] ?? 'Аноним';

        return to_route('feedback.form')->with('status', "Спасибо, {$name}! Сообщение получено: {$data['message']}");
    }
}
