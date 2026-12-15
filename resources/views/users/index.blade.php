
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>

    <style>
        :root {
            --maroon: #7b1113;
            --dark-maroon: #560b10;
            --light-maroon: #9e2937;
            --gold: #d4af37;
            --cream: #f8f2e9;
            --white: #ffffff;
            --text: #3d3030;
            --border: #eadbd0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Palatino Linotype", Georgia, serif;
            background: var(--cream);
            color: var(--text);
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(
                180deg,
                var(--dark-maroon),
                var(--maroon)
            );
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 5px 35px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-logo {
            width: 55px;
            height: 55px;
            border: 2px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 23px;
            font-weight: bold;
        }

        .brand h2 {
            font-size: 17px;
            line-height: 1.4;
            font-weight: normal;
        }

        .brand small {
            display: block;
            color: #e7c98a;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .nav-section {
            margin-top: 30px;
        }

        .nav-title {
            color: #e4c77d;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 0 10px 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--cream);
            color: var(--maroon);
        }

        .nav-icon {
            width: 23px;
            text-align: center;
            font-size: 18px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 8px;
            border-top: 1px solid rgba(255,255,255,.2);
            color: #e9d9d0;
            font-size: 12px;
            line-height: 1.6;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            color: white;
            border-bottom: 3px solid var(--gold);
        }

        .topbar-title {
            font-size: 14px;
            letter-spacing: 2px;
        }

        .admin {
            font-size: 14px;
            color: #fff;
        }

        /* PAGE */

        .content {
            padding: 35px;
        }

        .page-card {
            background: var(--white);
            padding: 30px;
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 5px 20px rgba(70, 20, 20, .08);
        }

        .page-header {
            border-left: 5px solid var(--maroon);
            padding-left: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: var(--maroon);
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #796565;
            font-style: italic;
            font-size: 15px;
        }

        /* ALERT */

        .success {
            background: #edf6ed;
            color: #28633b;
            padding: 13px 17px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #39834e;
        }

        /* BUTTONS */

        .top-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 19px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid transparent;
            cursor: pointer;
            transition: .2s;
            font-family: Arial, sans-serif;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,.15);
        }

        .btn-primary {
            background: var(--maroon);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-maroon);
        }

        .btn-secondary {
            background: white;
            color: var(--maroon);
            border-color: var(--maroon);
        }

        .btn-secondary:hover {
            background: var(--cream);
        }

        /* TABLE */

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: var(--maroon);
            color: white;
        }

        th {
            padding: 17px 18px;
            text-align: left;
            font-size: 15px;
            font-weight: bold;
            white-space: nowrap;
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid #eee3db;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #fcf7f1;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
        }

        .status.active {
            background: #e2f2e4;
            color: #28733c;
        }

        .status.inactive {
            background: #f8e3e3;
            color: #9b2525;
        }

        /* ACTIONS */

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-buttons form {
            margin: 0;
        }

        .btn-edit,
        .btn-archive {
            padding: 8px 12px;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #f0e8d8;
            color: var(--maroon);
        }

        .btn-archive {
            background: #f8e5e5;
            color: #a32323;
        }

        .btn-edit:hover,
        .btn-archive:hover {
            opacity: .8;
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 65px 20px;
            color: var(--maroon);
        }

        .empty-icon {
            font-size: 65px;
            margin-bottom: 15px;
        }

        .empty-state h2 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #796565;
            font-size: 16px;
            font-style: italic;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            padding: 25px;
            margin-top: 30px;
            border-top: 1px solid var(--border);
            color: var(--maroon);
            font-size: 13px;
            letter-spacing: 1px;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 5px 0 25px;
            }

            .brand h2,
            .nav-title,
            .nav-link span:not(.nav-icon),
            .sidebar-footer {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .nav-icon {
                font-size: 21px;
            }

            .main {
                margin-left: 75px;
            }

            .content {
                padding: 15px;
            }

            .page-card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .topbar {
                padding: 0 15px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="brand">
        <div class="brand-logo">U</div>

        <h2>
            University
            <small>USER PORTAL</small>
        </h2>
    </div>

    <div class="nav-section">

        <div class="nav-title">MAIN MENU</div>

        <a href="{{ url('/users') }}" class="nav-link">
            <span class="nav-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/users') }}" class="nav-link active">
            <span class="nav-icon">♟</span>
            <span>Users</span>
        </a>

        <a href="{{ route('users.archived') }}" class="nav-link">
            <span class="nav-icon">▣</span>
            <span>Archived Users</span>
        </a>

    </div>

    <div class="sidebar-footer">
        <strong>USER MANAGEMENT SYSTEM</strong>
        <br>
        University Administration Portal
    </div>

</aside>

<!-- MAIN CONTENT -->

<main class="main">

    <header class="topbar">
        <div class="topbar-title">
            UNIVERSITY ADMINISTRATION
        </div>

        <div class="admin">
            👤 Administrator
        </div>
    </header>

    <div class="content">

        <div class="page-card">

            <!-- PAGE HEADER -->

            <div class="page-header">
                <h1>User Management System</h1>
                <p>Manage your users efficiently and securely.</p>
            </div>

            <!-- SUCCESS MESSAGE -->

            @if (session('success'))
                <div class="success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <!-- ACTION BUTTONS -->

            <div class="top-actions">

                <a href="{{ route('users.create') }}"
                   class="btn btn-primary">
                    + Add User
                </a>

                <a href="{{ route('users.archived') }}"
                   class="btn btn-secondary">
                    ▣ View Archived Users
                </a>

            </div>

            <!-- USERS TABLE -->

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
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
                                    <span class="status {{ $user->status === 'active' ? 'active' : 'inactive' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a href="{{ route('users.edit', $user->id) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to archive this user?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-archive">
                                                Archive
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">

                                    <div class="empty-state">

                                        <div class="empty-icon">♟</div>

                                        <h2>No users found.</h2>

                                        <p>
                                            Try adding a new user or check your filters.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- FOOTER -->

        <footer class="footer">
            UNIVERSITY ADMINISTRATION
            &nbsp; | &nbsp;
            USER MANAGEMENT SYSTEM
        </footer>

    </div>

</main>

</body>
</html>
