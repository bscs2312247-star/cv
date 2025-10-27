<html>
    <head>
        <title>CV Form</title>
    </head>
    <body>
        <h1>Enter your CV Details</h1>
        <form action="process.php" method="post">
            Name: 
            <input type="text" name="Name" id="name" required></input><br><br>

            Age:
            <input type="text" name="Age" id="age" required><br><br>

            Gender:
            <input type="text" name="Gender" id="gender" required><br><br>

            Email:
            <input type="text" name="Email" id="email" required><br><br>

            Phone:
            <input type="text" name="Phone" id="phone" required><br><br>

            Qualification:
            <input type="text" name="Qualification" id="qualification" required><br><br>

            Skills:
            <input type="text" name="Skills" id="skills" placeholder="For e.g: HTML, JavaScript" required><br><br>

            Experience:
            <textarea name="Experience" rows="4" cols="50" id="experience" placeholder="Enter your experience (if any)"></textarea><br><br>

            <button type="submit">Submit CV</button><br>
        </form>
    </body>
</html>