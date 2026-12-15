```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | User Management System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
            background: #f8f2e9;
            color: #3b2525;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            border-top: 6px solid #7b1113;
            box-shadow: 0 5px 20px rgba(55, 25, 25, 0.10);
        }

        .university-label {
            color: #9b7b28;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        h1 {
            margin: 0 0 8px;
            color: #7b1113;
            font-size: 30px;
        }

        .subtitle {
            color: #806f65;
            margin-bottom: 30px;
            font-size: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #572426;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d8c9b8;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            background: #fffdf9;
            color: #3b2525;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #9b7b28;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15);
        }

        .error-box {
            background: #fff0f0;
            border-left: 4px solid #a52a2a;
            color: #a52a2a;
            padding: 12px 16px;
            margin-bottom: 22px;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        .error-box p {
            margin: 5px 0;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s ease;
            font-family: Arial, sans-serif;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background: #7b1113;
            color: white;
        }

        .btn-primary:hover {
            background: #5c0c0e;
        }

        .btn-back {
            background: #e9dfd2;
            color: #572426;
        }

        .btn-back:hover {
            background: #d9c9b7;
        }

        .footer {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #eadfce;
            text-align: center;
            color: #9b7b28;
            font-size: 12px;
            letter-spacing: 1px;
        }

        @media (max-width: 500px) {
            .container {
                padding: 25px 20px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="university-label">User Management System</div>

    <h1>Edit User</h1>
    <p class="subtitle">Update the user's information below.</p>

    @if ($errors->any())
        <div class="error-box">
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
            placeholder="Enter user's name"
            required
        >

        <label for="status">Status</label>
        <select name="status" id="status" required>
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
            placeholder="Enter email address"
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

    <div class="footer">
        UNIVERSITY-INSPIRED DESIGN
    </div>

</div>

</body>
</html>