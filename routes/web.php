<?php

use App\Models\Task as ModelsTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use WpOrg\Requests\Response;
use App\Http\Requests\TaskRequest;

/*
/----------------------------------------------------------
| Web Routes
/----------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


/*----------------------------------------------------------*/
Route::get('/', function (){ 
    return redirect()->route('tasks.index');
});

Route::get('/tasks', function (){ 
    return view('index', [
        'tasks' => ModelsTask::latest()->paginate(10)
    ]);
})->name('tasks.index');

Route::view('tasks/create', 'create')
->name('tasks.create');

Route::get('/tasks/{task}/edit', function (ModelsTask $task){ 

   return view('edit', ['task' => $task]);
})->name('tasks.edit');

Route::get('/tasks/{task}', function (ModelsTask $task){ 

   return view('show', ['task' => $task]);
})->name('tasks.show');

Route::post('/tasks', function(TaskRequest $request){
    $task = ModelsTask::create($request->validated());

    return redirect()->route('tasks.show', ['task' => $task->id])
        ->with('success', 'Task created successfully!');
})->name('tasks.store');

Route::put('/tasks/{task}', function(ModelsTask $task, TaskRequest $request){
    $task->update($request->validated());

    return redirect()->route('tasks.show', ['task' => $task->id])
        ->with('success', 'Task updated successfully!');
})->name('tasks.update');

Route::delete('/tasks/{task}', function(ModelsTask $task){
  $task->delete();

    return redirect()->route('tasks.index', ['task' => $task->id])
        ->with('success', 'Task delete successfully!');

})->name('tasks.destroy');

Route::put('tasks/{task}/toggle-complete', function (ModelsTask $task) {
    $task->toggleComplete();

    return redirect()->back()->with('success', 'Task updated successfully!');
})->name('tasks.toggle-complete');

