
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 40px;
        }

        .container {
            background: white;
            padding: 25px;
            max-width: 500px;
            margin: auto;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #198754;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 14px;
        }
        .btn-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 20px;
    background: #64748b;
    color: white;
    border-radius: 7px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    transition: 0.2s ease;
}

.btn-back:hover {
    background: #475569;
    transform: translateY(-2px);
}
/* General button design */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: Arial, sans-serif;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

.btn:active {
    transform: translateY(0);
}

/* Add and Save */
.btn-primary {
    background: #2563eb;
    color: white;
}

.btn-primary:hover {
    background: #1d4ed8;
}

/* Edit */
.btn-edit {
    background: #e0f2fe;
    color: #0369a1;
}

.btn-edit:hover {
    background: #bae6fd;
}

/* Restore */
.btn-restore {
    background: #16a34a;
    color: white;
}

.btn-restore:hover {
    background: #15803d;
}

/* Archive */
.btn-archive {
    background: #dc2626;
    color: white;
}

.btn-archive:hover {
    background: #b91c1c;
}

/* Back */
.btn-back {
    background: #64748b;
    color: white;
}

.btn-back:hover {
    background: #475569;
}

/* View Archived */
.btn-secondary {
    background: #334155;
    color: white;
}

.btn-secondary:hover {
    background: #1e293b;
}
    </style>
</head>
<body>

<div class="container">

    <h1>Add New User</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">

        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Password</label>
        <input type="password" name="password">
        <div class="form-group">
    <label for="status">Status</label>
    <select
    name="status"
    id="status"
    required
    style="display: block; width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 7px; margin-bottom: 30px; font-size: 15px;"
>
        <option value="active" selected>Active</option>
        <option value="inactive">Inactive</option>
    </select>
</div>

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary">
    + Save User
</button>

        <a href="{{ route('users.index') }}" class="btn btn-back">
    ← Back
</a>
    </form>

</div>

</body>
</html>
