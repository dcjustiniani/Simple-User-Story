
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Users | User Management System</title>

    <style>
        :root {
            --maroon: #7b1113;
            --dark-maroon: #560b10;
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
            color: white;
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
            border-bottom: 3px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            color: white;
        }

        .topbar-title {
            font-size: 14px;
            letter-spacing: 2px;
        }

        .admin {
            font-size: 14px;
        }

        /* PAGE CONTENT */

        .content {
            padding: 35px;
        }

        .page-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 5px 20px rgba(70,20,20,.08);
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

        /* SUCCESS MESSAGE */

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
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,.12);
        }

        .btn-back {
            background: var(--maroon);
            color: white;
        }

        .btn-back:hover {
            background: var(--dark-maroon);
        }

        .btn-restore {
            background: #e7f2e5;
            color: #28733c;
            padding: 9px 14px;
        }

        .btn-restore:hover {
            background: #d2e9d0;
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
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid #eee3db;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #fcf7f1;
        }

        /* ARCHIVED STATUS */

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            background: #f8e3e3;
            color: #9b2525;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
        }

        /* RESTORE FORM */

        .restore-form {
            margin: 0;
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 65px 20px;
            color: var(--maroon);
        }

        .empty-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .empty-state h2 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #796565;
            font-style: italic;
            font-size: 15px;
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

        <a href="{{ route('users.index') }}" class="nav-link">
            <span class="nav-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('users.index') }}" class="nav-link">
            <span class="nav-icon">♟</span>
            <span>Users</span>
        </a>

        <a href="{{ route('users.archived') }}" class="nav-link active">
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
                <h1>Archived Users</h1>
                <p>Manage and restore previously archived user accounts.</p>
            </div>

            <!-- SUCCESS MESSAGE -->

            @if (session('success'))
                <div class="success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <!-- BACK BUTTON -->

            <div class="top-actions">

                <a href="{{ route('users.index') }}" class="btn btn-back">
                    ← Back to Active Users
                </a>

            </div>

            <!-- ARCHIVED USERS TABLE -->

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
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

                                <td>
                                    <span class="status">
                                        Archived
                                    </span>
                                </td>

                                <td>
                                    {{ $user->deleted_at }}
                                </td>

                                <td>

                                    <form
                                        action="{{ route('users.restore', $user->id) }}"
                                        method="POST"
                                        class="restore-form"
                                        onsubmit="return confirm('Are you sure you want to restore this user?')"
                                    >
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
                                <td colspan="6">

                                    <div class="empty-state">

                                        <div class="empty-icon">▣</div>

                                        <h2>No archived users found.</h2>

                                        <p>
                                            Archived user accounts will appear here.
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
            ARCHIVED USERS
        </footer>

    </div>

</main>

</body>
</html>
