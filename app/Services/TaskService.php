<?php
namespace App\Services;
use App\Repositories\TaskRepositoryInterface;
class TaskService { protected $taskRepo; public function __construct(TaskRepositoryInterface $taskRepo){$this->taskRepo=$taskRepo;} public function getAllTasks(){return $this->taskRepo->all();} public function createTask(array $data){return $this->taskRepo->create($data);} public function updateTask(int $id,array $data){return $this->taskRepo->update($id,$data);} public function deleteTask(int $id){return $this->taskRepo->delete($id);} }