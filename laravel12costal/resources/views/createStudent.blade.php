<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Add Student</h1>
    <form action="/create-student" method="post">
        @csrf
        <input type="text" placeholder="Enter your name" name="name" id=""><br><br>

        <input type="email" placeholder="Enter your email" name="email" id=""><br><br>
        <input type="text" placeholder="Enter your phone" name="phone" id=""><br><br>
        <input type="submit"  value="SUBMIT">
    </form>
</body>
</html>