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
 
        <a href="?url=my-requests">

            My Requests
</a>
 
        <a href="?url=logout">

            Logout
</a>
 
    </div>
 
</div>
 
<section class="hero-section">
 
    <div class="hero-overlay">
 
        <h1>

            Create Travel Request
</h1>
 
        <p>

            Share beautiful destinations and travel experiences with the world.
</p>
 
    </div>
 
</section>
 
<div class="form-wrapper">
 
    <div class="form-card">
 
        <h2>

            Destination Information
</h2>
 
        <form

        method="POST">
 
            <div class="input-group">
 
                <label>

                    Destination Title
</label>
 
                <input

                type="text"

                name="title"

                placeholder="Enter destination name"

                required>
 
            </div>
 
            <div class="input-group">
 
                <label>

                    Short History
</label>
 
                <textarea

                name="short_history"

                rows="5"

                placeholder="Write destination history..."

                required></textarea>
 
            </div>
 
            <div class="form-grid">
 
                <div class="input-group">
 
                    <label>

                        Country
</label>
 
                    <select name="country">
 
                        <option>

                            Bangladesh
</option>
 
                        <option>

                            Japan
</option>
 
                        <option>

                            Switzerland
</option>
 
                        <option>

                            France
</option>
 
                        <option>

                            Maldives
</option>
 
                        <option>

                            Brazil
</option>
 
                    </select>
 
                </div>
 
                <div class="input-group">
 
                    <label>

                        Genre
</label>
 
                    <select name="genre">
 
                        <option>

                            Historical
</option>
 
                        <option>

                            Nature
</option>
 
                        <option>

                            Beach
</option>
 
                        <option>

                            Adventure
</option>
 
                        <option>

                            Cultural
</option>
 
                    </select>
 
                </div>
 
            </div>
 
            <div class="form-grid">
 
                <div class="input-group">
 
                    <label>

                        Cost Level
</label>
 
                    <select name="cost_level">
 
                        <option>

                            Low
</option>
 
                        <option>

                            Medium
</option>
 
                        <option>

                            High
</option>
 
                    </select>
 
                </div>
 
                <div class="input-group">
 
                    <label>

                        Travel Medium
</label>
 
                    <input

                    type="text"

                    name="travel_medium_info"

                    placeholder="Flight, Bus, Ship etc"

                    required>
 
                </div>
 
            </div>
 
            <button

            type="submit"

            class="btn-primary">
 
                Submit Request
 
            </button>
 
        </form>
 
    </div>
 
</div>
 