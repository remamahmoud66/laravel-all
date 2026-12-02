<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2> {{$name}} </h2>
    <h2>colors:</h2>
    @foreach ($colors as $color)
        <p>{{$color}}</p>
    @endforeach 

    <h2>product:</h2>
    <p>name: {{$product->name}}</p>
    <p>price: {{$product->price}}</p>
</body>
</html>