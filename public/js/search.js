const searchInput =

document.getElementById(

    'searchInput'

);
 
if(searchInput){
 
    searchInput.addEventListener(

        'keyup',

        function(){
 
            let query = this.value;
 
            fetch(

            `?url=api-search&q=${query}`

            )
 
            .then(res=>res.json())
 
            .then(data=>{
 
                renderPosts(data);
 
            });

        }

    );

}
 
function applyFilters(){
 
    let country =

    document.getElementById(

        'countryFilter'

    ).value;
 
    let genre =

    document.getElementById(

        'genreFilter'

    ).value;
 
    let cost =

    document.getElementById(

        'costFilter'

    ).value;
 
    fetch(

    `?url=api-filter&country=${country}&genre=${genre}&cost=${cost}`

    )
 
    .then(res=>res.json())
 
    .then(data=>{
 
        renderPosts(data);
 
    });

}
 
function renderPosts(posts){
 
    let container =

    document.getElementById(

        'postsContainer'

    );
 
    container.innerHTML = "";
 
    posts.forEach(post => {
 
        container.innerHTML += `
 
        <div class="card">
 
            <h2>${post.title}</h2>
 
            <p>

            ${post.country}
</p>
 
            <p>

            ${post.genre}
</p>
 
            <p>

            ${post.cost_level}
</p>
 
            <a href="?url=post-details&id=${post.id}">
 
            Read More
 
            </a>
 
        </div>

        `;

    });

}
 