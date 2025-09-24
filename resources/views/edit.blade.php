
<div class="container">
    <h1>edit</h1>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>
    @endif

    <form action="{{ route('users.update',$user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name" value="{{ old('name',$user->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email',$user->email) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الدور</label>
            <input type="text" name="role" value="{{ old('role',$user->usertype) }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">حفظ</button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>

