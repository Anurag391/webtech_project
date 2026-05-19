<link rel="stylesheet"
href="public/css/style.css">
 
<div class="navbar">
 
<div class="logo">
Travel Guide
</div>
 
</div>
 
<div class="auth-box">
 
<h1>
Create Account
</h1>
 
<form
method="POST"
enctype="multipart/form-data">
 
<input
type="text"
name="name"
placeholder="Full Name"
required>
 
<input
type="email"
name="email"
placeholder="Email"
required>
 
<input
type="password"
name="password"
placeholder="Password"
required>
 
<select name="role">
 
<option value="user">
General User
</option>
 
<option value="scout">
Scout
</option>
 
</select>
 
<input
type="file"
name="profile_picture">
 
<button type="submit">
Register
</button>
 
</form>
 
<br>
 
<p>
 
Already have an account?
 
<a href="?url=login">
Login
</a>
 
</p>
 
</div>