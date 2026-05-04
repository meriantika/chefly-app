<!-- 🔥 BUTTON -->
<button onclick="openModal()" class="btn">Write Review</button>

<!-- 🔥 MODAL -->
<div id="reviewModal" class="modal">
    <div class="modal-content">

        <h3>Rate this recipe</h3>

        <!-- ⭐ STAR -->
        <div class="stars" id="stars">
            <span onclick="setRating(1)">★</span>
            <span onclick="setRating(2)">★</span>
            <span onclick="setRating(3)">★</span>
            <span onclick="setRating(4)">★</span>
            <span onclick="setRating(5)">★</span>
        </div>

        <form action="../auth/save_review.php" method="POST">
            <input type="hidden" name="rating" id="rating">
            <input type="hidden" name="recipe_id" value="1">

            <textarea name="comment" placeholder="Write your review..." required></textarea>

            <button class="btn">Submit Review</button>
        </form>

    </div>
</div>