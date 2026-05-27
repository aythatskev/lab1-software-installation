<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rectangle Area Calculator</title>
</head>
<body>

    <h1>Rectangle Area Calculator</h1>
    <h2>Author: Kevin Garcia</h2>
    <p>Formula: Area = Length × Width</p>
    <p>This web app calculates the area of a rectangle using Python as the backend.</p>

    <form method="POST" action="">
        <label for="length">Length:</label>
        <input type="text" id="length" name="length">
        <br><br>

        <label for="width">Width:</label>
        <input type="text" id="width" name="width">
        <br><br>

        <input type="submit" name="submit" value="Calculate Area">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $length = $_POST["length"];
        $width = $_POST["width"];

        // Prepare the command to run the Python script
        $command = escapeshellcmd("python3 area.py $length $width");

        // Execute the Python script and capture the output
        $output = shell_exec($command);

        // Display the result
        echo "<h3>Result from Python script:</h3>";
        echo "<p>$output</p>";
    }
    ?>

</body>
</html>


