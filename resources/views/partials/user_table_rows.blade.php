@foreach ($users as $user)
<tr>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email ?? 'Belum ada email' }}</td>
    <td>{{ $user->phone }}</td>
    <td>{{ $user->role }}</td>
    <td>
        {{-- Action buttons --}}
    </td>
</tr>
@endforeach
