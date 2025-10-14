// public/js/book_details.js

$(document).ready(function() {
    // --- Modal Handling ---
    $('#openReviewModal').click(() => $('#reviewModal').fadeIn());
    $('#closeReviewModal').click(() => $('#reviewModal').fadeOut());

    // --- AJAX Form Submission for Reviews ---
    $('#postReviewForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            // NEW ROUTE for posting a review
            url: '/ajax/review/post',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    location.reload(); // Refresh page to show the new/updated review
                } else {
                    alert(response.message || 'An error occurred.');
                }
            }
        });
    });

    // --- AJAX for Wishlist Toggle ---
    $('#wishlistHeart').click(function() {
        const bookId = $(this).data('book-id');
        const heart = $(this);
        $.ajax({
            // NEW ROUTE for toggling wishlist item
            url: '/ajax/wishlist/toggle',
            method: 'POST',
            data: { book_id: bookId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'added') {
                    heart.html('&#9829;'); // Filled heart
                } else if (response.status === 'removed') {
                    heart.html('&#9825;'); // Outlined heart
                }
            }
        });
    });

    // --- Rating Modal & Submission ---
    let selectedRating = 0;
    
    // Open modal
    $('.rate-btn, .your-rating').click(function(e) {
        e.preventDefault();
        const bookId = $(this).data('book-id');
        $('#rateModal').data('book-id', bookId).fadeIn();
        // You could pre-fetch the user's current rating here if needed
    });

    // Close modal
    $('#closeRateModal').click(() => $('#rateModal').fadeOut());

    // Star interaction
    $('.star').hover(
        function() { /* Hover-in: highlight stars */
            const value = $(this).data('value');
            $('.star').each(function() {
                $(this).css('color', $(this).data('value') <= value ? '#ffc107' : '#ccc');
            });
        },
        function() { /* Hover-out: reset to selected rating */
            $('.star').each(function() {
                $(this).css('color', $(this).data('value') <= selectedRating ? '#ffc107' : '#ccc');
            });
        }
    );

    $('.star').click(function() {
        selectedRating = $(this).data('value');
        $('#selectedRatingText').text(selectedRating + '/10');
    });

    $('#submitRating').click(function() {
        const bookId = $('#rateModal').data('book-id');
        if (selectedRating > 0) {
            $.ajax({
                // NEW ROUTE for submitting a rating
                url: '/ajax/rating/submit',
                method: 'POST',
                data: { book_id: bookId, rating: selectedRating },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        location.reload();
                    }
                }
            });
        }
    });
});