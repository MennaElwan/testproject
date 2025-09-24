

<div class="container mt-4">

    <h1 class="mb-4">users</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif


    <form action="{{ route('users.destroyAll') }}" method="POST" onsubmit="return confirm('مسح جميع المستخدمين؟');" class="mb-3">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Delete All</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->usertype }}</td> 
                <td>
                    <a href="{{ route('users.edit',$user->id) }}" class="btn btn-sm btn-info">Edit</a>

                    <form action="{{ route('users.destroy',$user->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('حذف هذا المستخدم؟');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">no users</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

