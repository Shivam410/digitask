<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Task Manager' }}</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #172033;
            --muted: #667085;
            --primary: #0e7490;
            --danger: #b42318;
            --border: #d0d5dd;
            --success-bg: #ecfdf3;
            --success-text: #027a48;
            --error-bg: #fef3f2;
            --error-text: #b42318;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: linear-gradient(180deg, #eef4ff 0%, var(--bg) 100%);
        }
        .container {
            width: min(1080px, 92%);
            margin: 24px auto;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 10px 20px rgba(16, 24, 40, 0.04);
        }
        .topbar {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        .btn {
            border: 1px solid var(--primary);
            background: var(--primary);
            color: #fff;
            border-radius: 8px;
            padding: 9px 14px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-outline {
            background: #fff;
            color: var(--primary);
        }
        .btn-danger {
            background: #fff;
            color: var(--danger);
            border-color: var(--danger);
        }
        .input, select, textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
        }
        .label { display: block; margin-bottom: 6px; font-size: 13px; color: var(--muted); }
        .grid { display: grid; gap: 12px; }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .alert {
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 14px;
            font-size: 14px;
        }
        .alert-success { background: var(--success-bg); color: var(--success-text); }
        .alert-error { background: var(--error-bg); color: var(--error-text); }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }
        .muted { color: var(--muted); font-size: 13px; }
        nav[role="navigation"] {
            margin-top: 10px;
        }
        nav[role="navigation"] > div {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        nav[role="navigation"] a,
        nav[role="navigation"] span {
            font-size: 13px;
            line-height: 1;
        }
        nav[role="navigation"] svg {
            width: 16px;
            height: 16px;
        }
        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
            .topbar { flex-direction: column; align-items: flex-start; }
            table, thead, tbody, th, td, tr { display: block; }
            th { display: none; }
            td { border: 0; padding: 8px 0; }
            tr { border-bottom: 1px solid var(--border); padding: 10px 0; }
        }
    </style>
</head>
<body>
<div class="container">
    @if(auth()->check())
        <div class="topbar">
            <div>
                <strong>Task Manager</strong>
                <div class="muted">Signed in as {{ auth()->user()->name }}</div>
            </div>
            <div class="nav-links">
                <a href="{{ route('tasks.index') }}" class="btn btn-outline">Tasks</a>
                <a href="{{ route('external.posts') }}" class="btn btn-outline">External Posts</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
