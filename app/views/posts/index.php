<link rel="stylesheet"
href="public/css/style.css">
 
<div class="navbar">
 
<div class="logo">
Travel Guide
</div>
 
<div class="nav-links">
 
<a href="?url=posts">
Home
</a>
 
<a href="?url=wishlist">
Wishlist
</a>
 
<a href="?url=profile">
Profile
</a>
 
<a href="?url=logout">
Logout
</a>
 
</div>
 
</div>
 
<div class="hero">
 
<div class="hero-content">
 
<h1>
Explore The World
</h1>
 
<p>
Discover beautiful destinations,
historical places,
mountains,
beaches,
and unforgettable adventures.
</p>
 
<a href="#postsContainer" class="btn">
Explore Destinations
</a>
 
</div>
 
</div>
 
<div class="container">
 
<div class="section-title">
 
<h2>
Popular Destinations
</h2>
 
<p>
Browse travel locations around the world.
</p>
 
</div>
 
<div class="search-box">
 
<input
id="searchInput"
type="text"
placeholder="Search by title or country">
 
<select
id="countryFilter"
onchange="applyFilters()">
 
<option value="">
All Countries
</option>
 
<option value="India">
India
</option>
 
<option value="Japan">
Japan
</option>
 
<option value="France">
France
</option>
 
</select>
 
<select
id="genreFilter"
onchange="applyFilters()">
 
<option value="">
All Genres
</option>
 
<option value="Historical">
Historical
</option>
 
<option value="Adventure">
Adventure
</option>
 
<option value="Nature">
Nature
</option>
 
</select>
 
<select
id="costFilter"
onchange="applyFilters()">
 
<option value="">
All Costs
</option>
 
<option value="low">
Low
</option>
 
<option value="medium">
Medium
</option>
 
<option value="high">
High
</option>
 
</select>
 
</div>
 
<div id="postsContainer">
 
<?php foreach($posts as $post): ?>
 
<div class="card">
 
<?php
 
$image = '';
 
if($post['title']=='Kyoto Temple'){
 
    $image =
    'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Swiss Alps'){
 
    $image =
    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Paris City'){
 
    $image =
    'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Coxs Bazar'){
 
    $image =
    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Sundarbans'){
 
    $image =
    'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Maldives Island'){
 
    $image =
    'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Great Wall'){
 
    $image =
    'https://images.unsplash.com/photo-1508804185872-d7badad00f7d?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Bali Beach'){
 
    $image =
    'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Mount Everest Base Camp'){
 
    $image =
    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=1200&auto=format&fit=crop';
}
 
elseif($post['title']=='Amazon Rainforest'){
 
    $image =
    'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=1200&auto=format&fit=crop';
}
 
?>
 
<img
src="<?= $image ?>">
 
 
<div class="card-content">
 
<h3>
<?= htmlspecialchars($post['title']) ?>
</h3>
 
<p>
<?= htmlspecialchars(substr($post['short_history'],0,120)) ?>...
</p>
 
<div class="badge country">
<?= htmlspecialchars($post['country']) ?>
</div>
 
<div class="badge <?= $post['cost_level'] ?>">
<?= ucfirst($post['cost_level']) ?> Cost
</div>
 
<br><br>
 
<a
class="btn"
href="?url=post-details&id=<?= $post['id'] ?>">
 
Read More
<br><br>
 
<a
class="btn"
href="?url=wishlist-add&id=
<?= $post['id'] ?>">
 
Add Wishlist
 
</a>
 
</a>
 
</div>
 
</div>
 
<?php endforeach; ?>
 
</div>
 
</div>
 
<div class="footer">
 
<h2>
Travel Guide Website
</h2>
 
<p>
Explore • Discover • Travel
</p>
 
</div>
 
<script src="public/js/search.js"></script>