<link rel="stylesheet"
href="public/css/style.css">
 
<div class="container">
 
<div class="card">
 
<h1>
 
<?= htmlspecialchars($post['title']) ?>
 
</h1>
 
<p>
 
Country :
<?= htmlspecialchars($post['country']) ?>
 
</p>
 
<p>
 
Genre :
<?= htmlspecialchars($post['genre']) ?>
 
</p>
 
<p>
 
Cost Level :
<?= htmlspecialchars($post['cost_level']) ?>
 
</p>
 
<p>
 
<?= htmlspecialchars($post['short_history']) ?>
 
</p>
 
<p>
 
<?= htmlspecialchars($post['travel_medium_info']) ?>
 
</p>
 
</div>
 
<div class="card">
 
<h2>Estimated Cost</h2>
 
<input
type="number"
id="travelers"
placeholder="Travelers">
 
<input
type="number"
id="days"
placeholder="Days">
 
<button onclick="calculateCost()">
 
Calculate
 
</button>
 
<h3 id="totalCost"></h3>
 
</div>
 
<div class="card">
 
<h2>Comments</h2>
 
<div id="commentsSection">
 
<?php while($comment=$comments->fetch(PDO::FETCH_ASSOC)): ?>
 
<div style="margin-bottom:20px;">
 
<h4>
 
<?= htmlspecialchars($comment['name']) ?>
 
</h4>
 
<p>
 
<?= htmlspecialchars($comment['content']) ?>
 
</p>
 
<small>
 
<?= htmlspecialchars($comment['created_at']) ?>
 
</small>
 
<?php if(
isset($_SESSION['user_id']) &&
$_SESSION['user_id']==$comment['user_id']
): ?>
 
<br><br>
 
<button
class="btn-red"
onclick="deleteComment(
<?= $comment['id'] ?>
)">
 
Delete
 
</button>
 
<?php endif; ?>
 
</div>
 
<hr>
 
<?php endwhile; ?>
 
</div>
 
<?php if(
isset($_SESSION['role']) &&
$_SESSION['role']=='user' &&
$_SESSION['is_verified']==1
): ?>
 
<textarea
id="commentContent"
placeholder="Write Comment"></textarea>
 
<button onclick="addComment(
<?= $post['id'] ?>
)">
 
Post Comment
 
</button>
 
<?php endif; ?>
 
</div>
 
</div>
 
<script>
const baseCostMap = {
    low:500,
    medium:1500,
    high:3000
};
 
const costLevel =
"<?= $post['cost_level'] ?>";
</script>
 
<script src="public/js/comments.js"></script>
 
<script src="public/js/calculator.js"></script>