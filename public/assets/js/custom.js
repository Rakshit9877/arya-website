//follow
$(document).ready(function () {
    $('.followBtn').click(function () {
        showLoader()
        var button = $(this);
        if (!isAuthenticated) {
            toastr.error('For Follow Please login')
            hideLoader();
        }else{
        var userIdToFollow = $(this).data('user-id');
        var type = $(this).data('type');
        $.ajax({
            url: '/follow',
            type: 'POST',
            data: {
                user_to: userIdToFollow,
                type: type
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (type === 1) {
                    toastr.success(response.message)
                }else{
                    toastr.error(response.message)

                }
                if (type === 1) {
                    button.text('Following');
                    button.addClass('bg_theme')
                    button.removeClass('Follow')

                    button.data('type', 0);

                } else {
                    button.text('Follow');
                    button.removeClass('bg_theme')
                    button.addClass('Follow')
                    button.data('type', 1);
                }
                var currentCount = parseInt($('#follower-count').text(), 10);
                if (type === 1) {
                    $('#follower-count').text(currentCount + 1);
                } else {
                    $('#follower-count').text(currentCount - 1);
                }
                hideLoader()
            },
            error: function (xhr, status, error) {
                hideLoader()

            }
        });
    }
    });
});
