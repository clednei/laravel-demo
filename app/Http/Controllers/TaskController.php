<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private function owned(Request $request, int $id): Task
    {
        return Task::where('user_id', $request->user()->id)->findOrFail($id);
    }

    public function index(Request $request)
    {
        return Task::where('user_id', $request->user()->id)->latest('id')->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:200', 'completed' => 'sometimes|boolean']);
        return response()->json(Task::create($data + ['user_id' => $request->user()->id, 'completed' => false]), 201);
    }

    public function show(Request $request, int $task)
    {
        return $this->owned($request, $task);
    }

    public function update(Request $request, int $task)
    {
        $record = $this->owned($request, $task);
        $record->update($request->validate(['title' => 'sometimes|required|string|max:200', 'completed' => 'sometimes|boolean']));
        return $record->refresh();
    }

    public function destroy(Request $request, int $task)
    {
        $this->owned($request, $task)->delete();
        return response()->noContent();
    }
}
