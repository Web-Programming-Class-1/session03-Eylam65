<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bootstrap</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <button>Primary</button>
    
    <button class="btn btn-primary">Primary</button>

    <div class="container">
        <div class="row">
            <div class="col-3">
                Kolom 1
            </div>
            <div class="col-6"><img src="{{ asset('images/dummy-200x200.png')}}" alt=""></div>
            <div class="col-3">Kolom 3</div>
        </div>
        
    </div>

</body>
</html>