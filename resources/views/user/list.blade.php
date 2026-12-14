@extends ('common.main')

@section('content')

   <table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">First</th>
            <th scope="col">Last</th>
            <th scope="col">Username</th>
            <th scope="col">City</th>
            <th scope="col">Zip</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($users as $user)
            <tr>
                <th scope="row">{{ $user->id }}</th>
                <td>{{ $user->first_name }}</td>
                <td>{{ $user->last_name }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->city }}</td>
                <td>{{ $user->zip }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No users found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection