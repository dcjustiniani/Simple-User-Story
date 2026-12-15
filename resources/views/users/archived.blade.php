
<!DOCTYPE html>
<html>
<head>
    <title>Archived Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f4f4;
        }

        h1 { color: #333; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th { background: #333; color: white; }

        a {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
        }
        .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 17px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: 0.2s ease;
}

.btn-archive {
    background: #334155;
    color: white;
}

.btn-archive:hover {
    background: #1e293b;
    transform: translateY(-2px);
}

.btn-edit {
    background: #2563eb;
    color: white;
}

.btn-edit:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
}

.btn-back {
    background: #64748b;
    color: white;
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

    <h1>Archived Users</h1>

    <a href="{{ route('users.index') }}" class="btn btn-back">
    ← Back to Active Users
</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Archived At</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->deleted_at }}</td>
                    <td>
    <form action="{{ route('users.restore', $user->id) }}" method="POST"
      onsubmit="return confirm('Restore this user?')">
    @csrf
    @method('PATCH')

    <button type="submit" class="btn btn-restore">
        ↻ Restore
    </button>
</form>
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No archived users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
