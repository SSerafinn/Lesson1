<!-- form.html -->
<!DOCTYPE html>
<html>
    
<body>
    <h2>Registration Form</h2>
    <form method="POST" action="process.php">
        <label>Name:</label>
        <input type="text" name="fullname" required><br><br>
        
        <label>Email:</label>
        <input type="email" name="email" required><br><br>
        
        <label>Age:</label>
        <input type="number" name="age" min="1" max="100"><br><br>
        
        <label>Gender:</label>
        <input type="radio" name="gender" value="male"> Male
        <input type="radio" name="gender" value="female"> Female<br><br>
        
        <label>Interests:</label>
        <input type="checkbox" name="interests[]" value="sports"> Sports
        <input type="checkbox" name="interests[]" value="music"> Music
        <input type="checkbox" name="interests[]" value="reading"> Reading<br><br>
        
        <label>Country:</label>
        <select name="country">
            <option value="usa">USA</option>
            <option value="uk">UK</option>
            <option value="canada">Canada</option>
        </select><br><br>
        
        <label>Comments:</label>
        <textarea name="comments" rows="4" cols="50"></textarea><br><br>
        
        <input type="submit" value="Submit">
    </form>
</body>
</html>