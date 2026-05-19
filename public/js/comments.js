function addComment(postId){
 
    let content =
    document.getElementById(
        'commentContent'
    ).value.trim();
 
    if(content === ""){
 
        alert("Comment Required");
 
        return;
    }
 
    if(content.length > 500){
 
        alert(
        "Maximum 500 Characters"
        );
 
        return;
    }
 
    fetch('?url=comment-add', {
 
        method:'POST',
 
        headers:{
            'Content-Type':
            'application/x-www-form-urlencoded'
        },
 
        body:
        `post_id=${postId}&content=${encodeURIComponent(content)}`
 
    })
 
    .then(res=>res.json())
 
    .then(data=>{
 
        alert(data.message);
 
        if(data.success){
 
            location.reload();
        }
    });
}
 
function deleteComment(commentId){
 
    fetch('?url=comment-delete', {
 
        method:'POST',
 
        headers:{
            'Content-Type':
            'application/x-www-form-urlencoded'
        },
 
        body:
        `comment_id=${commentId}`
 
    })
 
    .then(res=>res.json())
 
    .then(data=>{
 
        if(data.success){
 
            location.reload();
        }
    });
}