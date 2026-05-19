<!DOCTYPE html>
<html>
 
<head>
<title>Edit Request</title>
</head>
 
<body>
 
<h1>Edit Request</h1>
 
<form method="POST">
 
<input type="text"
       name="title"
       value="<?= htmlspecialchars($postData['title']) ?>">
 
<br><br>
 
<textarea name="short_history"><?= htmlspecialchars($postData['short_history']) ?></textarea>
 
<br><br>
 
<input type="text"
       name="country"
       value="<?= htmlspecialchars($postData['country']) ?>">
 
<br><br>
 
<input type="text"
       name="genre"
       value="<?= htmlspecialchars($postData['genre']) ?>">
 
<br><br>
 
<input type="text"
       name="cost_level"
       value="<?= htmlspecialchars($postData['cost_level']) ?>">
 
<br><br>
 
<textarea name="travel_medium_info"><?= htmlspecialchars($postData['travel_medium_info']) ?></textarea>
 
<br><br>
 
<button type="submit">
Update
</button>
 
</form>
 
</body>
 
</html>