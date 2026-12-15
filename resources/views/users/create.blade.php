
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | User Management System</title>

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
            background: linear-gradient(180deg, var(--dark-maroon), var(--maroon));
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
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

        .content {
            padding: 35px;
        }

        /* FORM CARD */

        .form-card {
            max-width: 750px;
            margin: 0 auto;
            background: white;
            padding: 35px;
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: 0 5px 20px rgba(70,20,20,.08);
        }

        .page-header {
            border-left: 5px solid var(--maroon);
            padding-left: 20px;
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: var(--maroon);
            font-size: 29px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #796565;
            font-size: 15px;
            font-style: italic;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: var(--maroon);
            font-size: 15px;
            font-weight: bold;
        }

        .required {
            color: #b42323;
        }

        input,
        select {
            display: block;
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ddcfc4;
            border-radius: 8px;
            background: #fffdfa;
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: var(--text);
            transition: .2s;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px rgba(123,17,19,.10);
        }

        input::placeholder {
            color: #a99b91;
        }

        .error {
            color: #b42323;
            font-size: 13px;
            margin-top: 7px;
            font-family: Arial, sans-serif;
        }

        .input-error {
            border-color: #b42323;
        }

        /* BUTTONS */

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,.12);
        }

        .btn-primary {
            background: var(--maroon);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-maroon);
        }

        .btn-back {
            background: #f1e8df;
            color: var(--maroon);
            border: 1px solid var(--border);
        }

        .btn-back:hover {
            background: #eadbd0;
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

            .form-card {
                padding: 22px;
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

        <a href="{{ route('users.index') }}" class="nav-link active">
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

        <div>👤 Administrator</div>
    </header>

    <div class="content">

        <div class="form-card">

            <!-- HEADER -->

            <div class="page-header">
                <h1>Add New User</h1>
                <p>Enter the required information to register a new user.</p>
            </div>

            <!-- ADD USER FORM -->

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">
                        Full Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter full name"
                        value="{{ old('name') }}"
                        class="@error('name') input-error @enderror"
                        required
                    >

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">
                        Email Address <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter email address"
                        value="{{ old('email') }}"
                        class="@error('email') input-error @enderror"
                        required
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">
                        Password <span class="required">*</span>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        class="@error('password') input-error @enderror"
                        required
                    >

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">
                        Account Status <span class="required">*</span>
                    </label>

                    <select name="status" id="status" required>
                        <option value="active"
                            {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="inactive"
                            {{ old('status') == 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- FORM BUTTONS -->

                <div class="form-actions">

                    <button type="submit" class="btn btn-primary">
                        + Save User
                    </button>

                    <a href="{{ route('users.index') }}" class="btn btn-back">
                        ← Back to Users
                    </a>

                </div>

            </form>

        </div>

        <footer class="footer">
            UNIVERSITY ADMINISTRATION
            &nbsp; | &nbsp;
            USER MANAGEMENT SYSTEM
        </footer>

    </div>

</main>

</body>
</html>
