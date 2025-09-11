<table class="table table-hover">
  <thead class="bg-light">
    <tr>
      <th>
        <a class="text-dark text-decoration-none" href="{{ route('auth_management.profiles.index', array_merge(request()->all(), ['sort' => 'id', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}">
          ID
        </a>
      </th>
      <th>
        <a class="text-dark text-decoration-none" href="{{ route('auth_management.profiles.index', array_merge(request()->all(), ['sort' => 'name', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}">
          Nombre
        </a>
      </th>
      <th>
        <a class="text-dark text-decoration-none" href="{{ route('auth_management.profiles.index', array_merge(request()->all(), ['sort' => 'is_active', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}">
          Estado
        </a>
      </th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($profiles as $profile)
      <tr>
        <td>{{ $profile->id }}</td>
        <td>{{ $profile->name }}</td>
        <td>{!! $profile->state_html !!}</td>
        <td>
          <div class="btn-group btn-group-sm" role="group">
            <a class="btn btn-light" href="{{ route('auth_management.profiles.show', $profile) }}" title="Ver">
              <i class="fas fa-eye"></i>
            </a>
            <a class="btn btn-light" href="{{ route('auth_management.profiles.edit', $profile) }}" title="Editar">
              <i class="fas fa-pen"></i>
            </a>
            <a class="btn btn-light" href="{{ route('auth_management.profiles.delete', $profile) }}" title="Eliminar">
              <i class="fas fa-trash"></i>
            </a>
          </div>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<div class="d-flex justify-content-center mt-3">
  {{ $profiles->links() }}
</div>
