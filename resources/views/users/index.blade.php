
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f4f4;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .add-btn {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        .success {
            background: #d1e7dd;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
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
.top-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}
    </style>
</head>
<body>

<div class="container">

    <h1>User Management System</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="top-actions">
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        + Add User
    </a>

    <a href="{{ route('users.archived') }}" class="btn btn-secondary">
        📁 View Archived Users
    </a>
</div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-edit">
                        ✏️ Edit
                        </a>

                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to archive this user?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-archive">
                           🗄 Archive
                        </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
