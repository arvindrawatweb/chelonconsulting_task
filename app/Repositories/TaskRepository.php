<?php
namespace App\Repositories;
use App\Models\Task;
class TaskRepository implements TaskRepositoryInterface { public function all(){return Task::all();} public function find(int $id){return Task::findOrFail($id);} public function create(array $data){return Task::create($data);} public function update(int $id,array $data){$task=$this->find($id); return $task->update($data);} public function delete(int $id){$task=$this->find($id);return $task->delete();} }