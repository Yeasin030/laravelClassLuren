<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />

    <title>Document</title>
</head>
<body>
    <a href="/create">New Student</a><br><br>
   
        <table border="1" style="width: 500px;">
            <tr>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>PHONE</th>
            </tr>
             @foreach ($studentData as $students)
            <tr>
                <td>{{$students->name}}</td>
                <td>{{$students->email}}</td>
                <td>{{$students->phone}}</td>
            </tr>
            
            @endforeach
        </table>

    <!-- @include("notification") -->
    @if(session('success'))
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endif
</body>
</html>