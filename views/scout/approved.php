<!DOCTYPE html>
<html>
 
<head>
<title>Approved Posts</title>
</head>
 
<body>
 
<h1>Approved Posts</h1>
 
<?php foreach($posts as $post): ?>
 
<div style="border:1px solid black;

padding:20px;

margin:20px;">
 
<h2>
<?= htmlspecialchars($post['title']) ?>
</h2>
 
<p>
<?= htmlspecialchars($post['country']) ?>
</p>
 
<a href="?url=request-changes&post_id=<?= $post['id'] ?>">

Request Changes
</a>
 
</div>
 
<?php endforeach; ?>
 
</body>
 
</html>
 