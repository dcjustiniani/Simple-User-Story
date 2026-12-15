
<!DOCTYPE html>
<html>
<head>
    <title>Archived Users</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 25px;
            background: #f8fafc;
            color: #334155;
        }

        .container {
            background: white;
            padding: 24px;
            border-radius: 10px;
        }

        h1 {
            font-size: 25px;
            margin-top: 0;
            margin-bottom: 20px;
            color: #1e293b;
        }

        .btn-back {
            display: inline-block;
            padding: 9px 14px;
            margin-bottom: 20px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        td {
            font-size: 14px;
        }

        .btn-restore {
            padding: 7px 12px;
            border: none;
            border-radius: 6px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-restore:hover {
            background: #bbf7d0;
        }

        .restore-form {
            margin: 0;
        }

        .empty {
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 700px) {
            .container {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Archived Users</h1>

    <a href="{{ route('users.index') }}" class="btn-back">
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
                        <form
                            action="{{ route('users.restore', $user->id) }}"
                            method="POST"
                            class="restore-form"
                            onsubmit="return confirm('Restore this user?')"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn-restore">
                                ↻ Restore
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        No archived users found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
