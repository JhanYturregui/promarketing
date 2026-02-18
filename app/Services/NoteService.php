<?php

namespace App\Services;

use App\Models\Note;
use App\Repositories\Contracts\NoteRepositoryInterface;
use Illuminate\Support\Collection;

class NoteService
{
  public function __construct(
    protected NoteRepositoryInterface $noteRepository
  ) {}

  public function getAll(): Collection
  {
    return $this->noteRepository->all();
  }

  public function find(int $id): ?Note
  {
    return $this->noteRepository->find($id);
  }

  public function create(array $data): Note
  {
    return $this->noteRepository->create($data);
  }

  public function update(int $id, array $data): Note
  {
    return $this->noteRepository->update($id, $data);
  }

  public function delete(int $id): int
  {
    return $this->noteRepository->delete($id);
  }
}
