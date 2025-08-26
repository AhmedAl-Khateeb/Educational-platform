<?php

namespace App\Services\Api;

use App\Models\Homework;

class HomeworkService
{
    public function index()
    {
        return Homework::with('questions.answers')->where('status', true)->paginate(10);
    }

    public function store(array $data)
    {
        return Homework::create($data);
    }

    public function show($id)
    {
        return Homework::with('questions.answers')->where('status', true)->findOrFail($id);
    }

    public function update(array $data, $id)
    {
        $homework = Homework::findOrFail($id);
        $homework->update($data);
        return $homework;
    }

    public function destroy($id)
    {
        Homework::findOrFail($id)->delete();
        return response()->json(['message' => 'Homework deleted']);
    }
}
