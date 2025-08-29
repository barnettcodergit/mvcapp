<!DOCTYPE html>
<html lang="en">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact View</title>
</head>
<body>
    <div class="card">
        <form method="post" action="{{ route('saveContact') }}" accept-charset="UTF-8" id="contact">
            @csrf
            <h2>Contact Form</h2>
            <label for="name">Name:</label><br />
            <input type="text" id="name" name="name"><br />
            
            <label for="email">Email address:</label><br />
            <input type="text" id="email" name="email"><br />

            <label for="message">Request Comment:</label><br />
            <input type="text" id="message" name="message"><br />

            <button type="submit">Save</button>
        </form>
        <div id="response"></div>
    </div>   
</body>
</html>