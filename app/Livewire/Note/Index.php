<?php

namespace App\Livewire\Note;

use App\Models\Note;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

use App\Services\NoteService;
use App\Services\PlayerService;
use Illuminate\Support\Collection;

#[Layout('layouts.app')]

class Index extends Component
{
  public Collection $notes;
  public Collection $players;

  public ?int $noteId = null;
  public ?int $playerId = null;
  public string $observation = '';

  public bool $showModal = false;

  protected $rules = [
    'observation' => 'required|string',
    'playerId' => 'required|exists:players,id',
  ];

  protected NoteService $noteService;
  protected PlayerService $playerService;

  public function boot(NoteService $noteService, PlayerService $playerService)
  {
    $this->noteService = $noteService;
    $this->playerService = $playerService;
  }

  public function mount()
  {
    $this->notes = $this->noteService->getAll();
    $this->players = $this->playerService->getAll();
  }

  public function render()
  {
    return view('livewire.note.index', ['notes' => $this->notes, 'players' => $this->players]);
  }

  public function openModal(?int $noteId = null): void
  {
    $this->noteId = $noteId;

    if ($noteId) {
      $note = $this->noteService->find($noteId);
      $this->noteId = $note->id;
      $this->playerId = $note->player_id;
      $this->observation = $note->observation;
    } else {
      $this->reset(['observation', 'playerId']);
      $this->noteId = null;
    }
    $this->showModal = true;
  }

  public function save()
  {
    $this->validate();

    $messageSuccess = '';

    if ($this->noteId) {
      $this->noteService->update($this->noteId, ['player_id' => $this->playerId, 'observation' => $this->observation]);

      $messageSuccess = 'Nota actualizada correctamente.';
    } else {
      $this->noteService->create([
        'observation' => $this->observation,
        'user_id' => Auth::user()->id,
        'player_id' => $this->playerId,
      ]);

      $messageSuccess = 'Nota creada correctamente.';
    }

    session()->flash('success', $messageSuccess);
    $this->showModal = false;
    $this->notes = $this->noteService->getAll();
  }

  public function delete(int $id): void
  {
    $this->noteService->delete($id);
    $this->notes = $this->noteService->getAll();
  }
}
