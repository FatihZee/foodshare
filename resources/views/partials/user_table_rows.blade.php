@foreach ($users as $user)
<tr>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email ?? 'Belum ada email' }}</td>
    <td>{{ $user->phone }}</td>
    <td>{{ $user->role }}</td>
</tr>
@endforeach
