<!DOCTYPE html>
<html>
 
<head>
<title>Profile</title>
</head>
 
<body>
 
<h1>Profile</h1>
 
<form method="POST"

      enctype="multipart/form-data">
 
<input type="text"

       name="name"

       value="<?= htmlspecialchars($user['name']) ?>">
 
<br><br>
 
<input type="email"

       name="email"

       value="<?= htmlspecialchars($user['email']) ?>">
 
<br><br>
 
<input type="file"

       name="profile_picture">
 
<br><br>
 
<input type="password"

       name="current_password"

       placeholder="Current Password">
 
<br><br>
 
<input type="password"

       name="new_password"

       placeholder="New Password">
 
<br><br>
 
<button type="submit">

Update
</button>
 
</form>
 
</body>
 
</html>
 