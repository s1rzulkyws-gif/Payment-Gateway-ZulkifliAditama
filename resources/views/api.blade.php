<!DOCTYPE html>
<html>
<head>
    <title>Data API</title>
</head>
<body>

<h1>Data dari Public API</h1>

@foreach($data as $item)
    <p>{{ $item['title'] }}</p>
@endforeach

</body>
</html>