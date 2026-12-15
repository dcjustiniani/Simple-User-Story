
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px 20px;
            color: #1e293b;
        }

        .container {
            max-width: 550px;
            margin: 30px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 15px;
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

    <h1>Edit User</h1>
    <p class="subtitle">Update the user's information below.</p>

    @if ($errors->any())
        <div style="color: #dc2626; margin-bottom: 20px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name) }}"
            required
        >
        <label for="status">Status</label>
<select
    name="status"
    id="status"
    required
    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 7px; margin-bottom: 20px; font-size: 15px;"
>
    <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>
        Active
    </option>
    <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>
        Inactive
    </option>
</select>

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            required
        >

        <div class="actions">
            <button type="submit" class="btn btn-primary">
    ✓ Update User
</button>

            <a href="{{ route('users.index') }}" class="btn btn-back">
    ← Back
</a>
        </div>

    </form>

</div>

</body>
</html>
