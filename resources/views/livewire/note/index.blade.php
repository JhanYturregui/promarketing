<div class="mx-auto p-6">

  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Listado Notas</h1>

    <button
      wire:click="openModal"
      class="bg-blue-600 text-white px-4 py-2 rounded">
      Nueva nota
    </button>
  </div>

  @if (session()->has('success'))
  <div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 3000)"
    x-show="show"
    x-transition
    class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
  </div>
  @endif

  <div class="bg-white shadow rounded overflow-hidden">
    <table class="w-full border-collapse">
      <thead class="bg-gray-100">
        <tr>
          <th class="text-center p-3 border-b">ID</th>
          <th class="text-center p-3 border-b">Usuario Registro</th>
          <th class="text-center p-3 border-b">Jugador</th>
          <th class="text-center p-3 border-b">Observación</th>
          <th class="text-center p-3 border-b">Fecha de creación</th>
          <th class="text-center p-3 border-b">Actions</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($notes as $note)
        <tr class="hover:bg-gray-50 text-center" wire:key="note-{{ $note->id }}">
          <td class="p-3 border-b">{{ $note->id }}</td>
          <td class="p-3 border-b">{{ $note->user->name }}</td>
          <td class="p-3 border-b">{{ $note->player->name }}</td>
          <td class="p-3 border-b">{{ $note->observation }}</td>
          <td class="p-3 border-b">{{ $note->created_at }}</td>
          <td class="p-3 border-b space-x-2">


            <button
              wire:click="openModal({{ $note->id }})"
              class="text-blue-600 hover:underline">
              Editar
            </button>

            <button
              wire:click="delete({{ $note->id }})"
              wire:confirm="¿Estás seguro que quieres eliminar esta nota?"
              class="text-blue-600 hover:underline">
              Eliminar
            </button>

          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4" class="p-4 text-center text-gray-500">
            No players found.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($showModal)
  <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">

    <div class="bg-white w-full max-w-lg p-6 rounded shadow">

      <h2 class="text-xl font-bold mb-4">Crear Nota</h2>

      <form wire:submit.prevent="save">

        <div class="mb-4">
          <label class="block mb-1">Jugador</label>
          <select wire:model="playerId" class="w-full border rounded p-2">
            <option value="0">Seleccione jugador</option>
            @foreach ($players as $player)
            <option value="{{ $player->id }}">
              {{ $player->name }}
            </option>
            @endforeach
          </select>
          @error('playerId')
          <span class="text-red-500 text-sm">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-4">
          <label class="block mb-1">Observación</label>
          <textarea wire:model="observation" class="w-full border rounded p-2"></textarea>
          @error('observation')
          <span class="text-red-500 text-sm">{{ $message }}</span>
          @enderror
        </div>

        <div class="flex justify-end space-x-2">
          <button type="button"
            wire:click="$set('showModal', false)"
            class="px-4 py-2 border rounded">
            Cancelar
          </button>

          <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded">
            Guardar
          </button>
        </div>

      </form>

    </div>
  </div>
  @endif


</div>