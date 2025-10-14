// public/js/profile.js

$(document).ready(function() {
    // Note: The logic for showing/hiding all ratings/wishlist/reviews can be simplified.
    // Instead of hiding/showing different divs, a better approach is to load the "all"
    // content via an AJAX call when the user clicks "View All".
    // For now, this preserves your original show/hide functionality.
    $('#alllratings, #allwishlist, #alllreviews').hide();
    $('#backFromRatings, #backFromWishlist, #backFromReviews').addClass('d-none');

    $('#viewAllRatings').click(() => {
        $('#alllratings').show();
        $('#ratings-section').hide();
        $('#backFromRatings').removeClass('d-none');
    });
    $('#backFromRatings').click(() => {
        $('#alllratings').hide();
        $('#ratings-section').show();
        $('#backFromRatings').addClass('d-none');
    });

    // --- AJAX for removing a book from the wishlist ---
    $('.remove-wishlist-btn').click(function(e) {
        e.preventDefault();
        const bookId = $(this).data('book-id');
        $.ajax({
            url: '/ajax/wishlist/toggle', // NEW AJAX ROUTE
            method: 'POST',
            data: { book_id: bookId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'removed') {
                    // Instead of reloading the whole page, just remove the element
                    $(e.target).closest('.col-md-3').fadeOut();
                }
            }
        });
    });

    // --- Review Modal and Submission ---
    // This is the same logic from book_details.js for opening/submitting the review modal.
    // You could move this to a shared `app.js` file to avoid repetition.
    $('#openReviewModal').click(() => $('#reviewModal').fadeIn());
    $('#closeReviewModal').click(() => $('#reviewModal').fadeOut());

    $('#postReviewForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: '/ajax/review/post', // NEW AJAX ROUTE
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    location.reload();
                } else {
                    alert(response.message || 'An error occurred.');
                }
            }
        });
    });
});