@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">👥 Kelola User</h2>
        <a href="{{ route('users.create') }}" class="btn btn-success">+ Tambah User</a>
    </div>

    @if($users->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Album</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $user->username }}</strong></td>
                        <td>{{ $user->nama_lengkap }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span style="background: #e9ecef; padding: 5px 10px; border-radius: 20px;">{{ $user->albums_count }}</span></td>
                        <td><span style="background: #e9ecef; padding: 5px 10px; border-radius: 20px;">{{ $user->fotos_count }}</span></td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('users.show', $user->user_id) }}" class="btn" style="padding: 6px 12px; font-size: 0.8em;">👁️</a>
                                <a href="{{ route('users.edit', $user->user_id) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8em;">✏️</a>
                                <form method="POST" action="{{ route('users.destroy', $user->user_id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.8em;">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $users->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px;">
            <p>📭 Belum ada user</p>
            <a href="{{ route('users.create') }}" class="btn" style="margin-top: 15px;">Tambah User Pertama</a>
        </div>
    @endif
</div>
@endsection
