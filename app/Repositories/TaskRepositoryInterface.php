<?php
namespace App\Repositories;
use App\Models\Task;
interface TaskRepositoryInterface { public function all(); public function find(int $id); public function create(array $data); public function update(int $id,array $data); public function delete(int $id); }