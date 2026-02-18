<?php

namespace App\Repositories\Contracts;

use App\Models\Note;
use Illuminate\Support\Collection;

interface NoteRepositoryInterface
{
  public function all(): Collection;
  public function find(int $id): ?Note;
  public function create(array $data): Note;
  public function update(int $id, array $data): Note;
  public function delete(int $id): int;
}
