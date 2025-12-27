<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todo List</title>
    <style>
        /* CSS Reset for consistency */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Root variables for easy theming */
        :root {
            --primary-color: #4CAF50; /* Green for accents */
            --secondary-color: #2196F3; /* Blue for links */
            --background-color: #f4f7fa; /* Light gray background */
            --text-color: #333; /* Dark text */
            --border-color: #ddd; /* Light borders */
            --error-color: #f44336; /* Red for errors */
            --success-color: #4CAF50; /* Green for success */
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            --font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Body and general styles */
        body {
            font-family: var(--font-family);
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto; /* Center content */
        }

        /* Headings */
        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--primary-color);
            text-align: center;
        }

        /* Links */
        a {
            color: var(--secondary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: darken(var(--secondary-color), 10%);
        }

        /* Buttons */
        button, input[type="submit"] {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }

        button:hover, input[type="submit"]:hover {
            background-color: darken(var(--primary-color), 10%);
            transform: translateY(-2px);
        }

        button:active, input[type="submit"]:active {
            transform: translateY(0);
        }

        /* Forms */
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            max-width: 600px;
            margin: 0 auto 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 1rem;
        }

        input[type="checkbox"] {
            margin-right: 5px;
        }

        /* Error messages */
        ul[style*="color: red;"] {
            background: #ffebee;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            list-style: none;
        }

        /* Success messages */
        p[style*="color: green;"] {
            background: #e8f5e9;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: var(--shadow);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background-color: var(--primary-color);
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Actions in table */
        td form {
            display: inline;
            box-shadow: none;
            padding: 0;
            margin: 0;
            background: none;
        }

        td button {
            background-color: var(--error-color);
            padding: 5px 10px;
            font-size: 0.9rem;
        }

        td button:hover {
            background-color: darken(var(--error-color), 10%);
        }

        /* Show page specific */
        body > p {
            margin-bottom: 10px;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            table {
                font-size: 0.9rem;
            }

            form {
                padding: 15px;
            }
        }

        /* Utility classes if needed */
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Todo List</h1>

    <!-- Success message from redirects -->
    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <!-- Link to create new task -->
    <a href="{{ route('tasks.create') }}">Add New Task</a>

    <!-- Table of tasks -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Completed</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->completed ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('tasks.show', $task->id) }}">View</a> |
                        <a href="{{ route('tasks.edit', $task->id) }}">Edit</a> |
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- If no tasks -->
    @if($tasks->isEmpty())
        <p>No tasks yet.</p>
    @endif
</body>
</html>
