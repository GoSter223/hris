@extends('layout.master')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h3 class="page-title">Edit Akses Menu untuk {{ $user->name }}</h3>
        </div>

        {{-- Alert Error --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('menu-access.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            User: {{ $user->name }} ({{ $user->username }})
                        </label>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Grup Menu</th>
                                    <th>Nama Menu</th>
                                    <th class="text-center">Create</th>
                                    <th class="text-center">Read</th>
                                    <th class="text-center">Update</th>
                                    <th class="text-center">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($menus->groupBy('group_name') as $groupName => $groupedMenus)
                                    @foreach ($groupedMenus as $menu)
                                        @php
                                            $access = $userAccesses->get($menu->id);
                                            $canCreate = old('access.'.$menu->id.'.can_create', $access ? $access->can_create : false);
                                            $canRead = old('access.'.$menu->id.'.can_read', $access ? $access->can_read : false);
                                            $canUpdate = old('access.'.$menu->id.'.can_update', $access ? $access->can_update : false);
                                            $canDelete = old('access.'.$menu->id.'.can_delete', $access ? $access->can_delete : false);
                                        @endphp
                                        <tr>
                                            <td>{{ $groupName }}</td>
                                            <td>
                                                {{ $menu->menu_name }}
                                                <input type="hidden" name="access[{{ $menu->id }}][menu_id]" value="{{ $menu->id }}">
                                            </td>
                                            <td class="text-center">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="access[{{ $menu->id }}][can_create]" value="1" {{ $canCreate ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="access[{{ $menu->id }}][can_read]" value="1" {{ $canRead ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="access[{{ $menu->id }}][can_update]" value="1" {{ $canUpdate ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="access[{{ $menu->id }}][can_delete]" value="1" {{ $canDelete ? 'checked' : '' }}>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('menu-access.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
