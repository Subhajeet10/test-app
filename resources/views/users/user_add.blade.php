<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add user</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

@include('common.leftnav')
@include('common.header', ['title' => 'Add user'])

<main class="content">

    <div class="panel form-panel">
        <form action="{{ url('/users/add') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Full name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Enter full name" autocomplete="off" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="name@example.com" autocomplete="off" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="admin_type" class="form-label">Admin type</label>
                    <select id="admin_type" name="admin_type"
                            class="form-select @error('admin_type') is-invalid @enderror" required>
                        <option value="">Select admin type</option>
                        @foreach(['Super Admin', 'Common Admin'] as $type)
                            <option value="{{ $type }}" @selected(old('admin_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('admin_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Enter password" autocomplete="new-password" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Add user</button>
                <a href="{{ url('/users') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>