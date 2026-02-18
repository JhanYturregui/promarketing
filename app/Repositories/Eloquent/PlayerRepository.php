<?php

namespace App\Repositories\Eloquent;

use App\Models\Player;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use Illuminate\Support\Collection;

class PlayerRepository implements PlayerRepositoryInterface
{
  public function all(): Collection
  {
    return Player::latest()->get();
  }

  public function find(int $id): ?Player
  {
    return Player::findOrFail($id);
  }

  public function create(array $data): Player
  {
    return Player::create($data);
  }

  public function update(int $id, array $data): Player
  {
    $player = $this->find($id);
    $player->update($data);
    return $player;
  }

  public function delete(int $id): int
  {
    return Player::destroy($id);
  }
}
