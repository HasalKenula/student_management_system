<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <form class="mt-5" action="{{ route('student.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Enter your first name</label>
            <input type="text" class="form-control" name="firstname" placeholder="Enter your first name">
        </div>

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Enter your last name</label>
            <input type="text" class="form-control" name="lastname" placeholder="Enter your last name">
        </div>

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Enter your contact number</label>
            <input type="text" class="form-control" name="contact" placeholder="Enter your contact number">
        </div>

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Enter your address </label>
            <input type="text" class="form-control" name="address" placeholder="Enter your address">
        </div>

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Enter your  birthday</label>
            <input type="text" class="form-control" name="birthday" placeholder="Enter your birthday">
        </div>
         <button type="submit" class="btn btn-primary">Submit</button>
    </form>

</body>
</html>