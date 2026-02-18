<?php

namespace App\Repositories\Contracts;

use App\Models\Player;
use Illuminate\Support\Collection;

interface PlayerRepositoryInterface
{
  public function all(): Collection;
  public function find(int $id): ?Player;
  public function create(array $data): Player;
  public function update(int $id, array $data): Player;
  public function delete(int $id): int;
}
