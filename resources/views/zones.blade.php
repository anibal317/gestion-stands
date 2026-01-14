<!DOCTYPE html>
<html>
<head>
    <title>Examples</title>
</head>
<body>
    <h1>Examples</h1>
    <ul>
        @foreach($examples as $example)
            <li>{{ $example->name }}</li>
        @endforeach
    </ul>
    <form method="POST" action="{{ url('/examples') }}">
        @csrf
        <input type="text" name="name" placeholder="Name">
        <button type="submit">Add</button>
    </form>
</body>
</html>