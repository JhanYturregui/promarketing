<?php

namespace App\Repositories\Eloquent;

use App\Models\Note;
use App\Repositories\Contracts\NoteRepositoryInterface;
use Illuminate\Support\Collection;

class NoteRepository implements NoteRepositoryInterface
{
  public function all(): Collection
  {
    return Note::latest()->get();
  }

  public function find(int $id): ?Note
  {
    return Note::findOrFail($id);
  }

  public function create(array $data): Note
  {
    return Note::create($data);
  }

  public function update(int $id, array $data): Note
  {
    $note = $this->find($id);
    $note->update($data);
    return $note;
  }

  public function delete(int $id): int
  {
    return Note::destroy($id);
  }
}
