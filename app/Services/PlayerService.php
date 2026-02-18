<?php

namespace App\Services;

use App\Models\Player;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use Illuminate\Support\Collection;

class PlayerService
{
  public function __construct(
    protected PlayerRepositoryInterface $playerRepository
  ) {}

  public function getAll(): Collection
  {
    return $this->playerRepository->all();
  }

  public function create(array $data): Player
  {
    return $this->playerRepository->create($data);
  }

  public function update(int $id, array $data): Player
  {
    return $this->playerRepository->update($id, $data);
  }

  public function delete(int $id): int
  {
    return $this->playerRepository->delete($id);
  }
}
