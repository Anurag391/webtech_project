<link rel="stylesheet"
href="public/css/style.css">
 
<div class="navbar">
 
<div class="logo">
Travel Guide
</div>
 
<div class="nav-links">
 
<a href="index.php">
Home
</a>
 
<a href="?url=create-request">
Create Request
</a>
 
<a href="?url=logout">
Logout
</a>
 
</div>
 
</div>
 
<div class="container">
 
<div class="section-title">
 
<h2>
My Requests
</h2>
 
<p>
Manage your submitted travel requests.
</p>
 
</div>
 
<table>
 
<tr>
 
<th>ID</th>
<th>Title</th>
<th>Status</th>
<th>Action</th>
 
</tr>
 
<?php foreach($requests as $request): ?>
 
<tr>
 
<td>
<?= $request['id'] ?>
</td>
 
<td>
 
<?php
 
$data =
json_decode(
$request['post_data'],
true
);
 
echo htmlspecialchars(
$data['title']
);
 
?>
 
</td>
 
<td>
<?= htmlspecialchars($request['status']) ?>
</td>
 
<td>
 
<a
class="btn btn-red"
href="?url=delete-request&id=
<?= $request['id'] ?>">
 
Cancel
 
</a>
 
</td>
 
</tr>
 
<?php endforeach; ?>
 
</table>
 
</div>