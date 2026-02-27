<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class ItemController extends Controller
{
    public function index(Task $task)
    {
        return ItemResource::collection($task->items);
    }

    public function store(StoreItemRequest $request, Task $task)
    {
        $item = $task->items()->create($request->validated());
        // Refresh task and load items to get updated status (adding item may change status)
        $task->refresh();
        $task->load('items');
        return response()->json([
            'data' => [
                'item' => new ItemResource($item),
                'task' => new \App\Http\Resources\TaskResource($task)
            ]
        ]);
    }

    public function show(Task $task, Item $item)
    {
        return new ItemResource($item);
    }

    public function update(UpdateItemRequest $request, Task $task, Item $item)
    {
        $item->update($request->validated());
        // Refresh task and load items to get updated status
        $task->refresh();
        $task->load('items');
        return response()->json([
            'data' => [
                'item' => new ItemResource($item),
                'task' => new \App\Http\Resources\TaskResource($task)
            ]
        ]);
    }

    public function destroy(Task $task, Item $item)
    {
        $item->delete();
        // Refresh task and load items to get updated status (deleting item may change status)
        $task->refresh();
        $task->load('items');
        return response()->json([
            'data' => [
                'message' => 'Item deleted successfully',
                'task' => new \App\Http\Resources\TaskResource($task)
            ]
        ]);
    }
}
