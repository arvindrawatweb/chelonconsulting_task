<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Services\TaskService;
class TaskController extends Controller { protected $taskService; public function __construct(TaskService $taskService){$this->taskService=$taskService;} public function index(){return response()->json($this->taskService->getAllTasks());} public function store(Request $request){return response()->json($this->taskService->createTask($request->all()));} public function update(Request $request,$id){return response()->json($this->taskService->updateTask($id,$request->all()));} public function destroy($id){return response()->json($this->taskService->deleteTask($id));} }