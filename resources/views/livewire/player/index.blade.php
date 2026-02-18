<div class="max-w-4xl mx-auto p-6">

  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Listado de Jugadores</h1>
  </div>

  <div class="bg-white shadow rounded overflow-hidden">
    <table class="w-full border-collapse">
      <thead class="bg-gray-100">
        <tr>
          <th class="text-left p-3 border-b">ID</th>
          <th class="text-left p-3 border-b">Name</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($players as $player)
        <tr class="hover:bg-gray-50">
          <td class="p-3 border-b">{{ $player->id }}</td>
          <td class="p-3 border-b">{{ $player->name }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="4" class="p-4 text-center text-gray-500">
            No hay jugadores registrados.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>