<?php

namespace App\Livewire\Player;

use Livewire\Component;
use Livewire\Attributes\Layout;

use App\Services\PlayerService;
use Illuminate\Support\Collection;

#[Layout('layouts.app')]
class Index extends Component
{
  public Collection $players;

  protected PlayerService $playerService;

  public function boot(PlayerService $playerService)
  {
    $this->playerService = $playerService;
  }

  public function mount()
  {
    $this->players = $this->playerService->getAll();
  }

  public function render()
  {
    return view('livewire.player.index', ['players' => $this->players]);
  }
}
