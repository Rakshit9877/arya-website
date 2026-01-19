$(document).ready(function () {
    $('#searchtattoo').click(function () {
        var prompt = "tattoo on arm";
       
        $('#loader').show();
        $.ajax({
            url: '/ai/search',
            type: 'POST',
            data: {
                prompt: prompt
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                console,log(response[0])
                $('#loader').hide();

            },
            error: function (xhr, status, error) {
                console.error(error);
                alert('An error occurred. Please try again.');
                $('#loader').hide();
            }
        });
    });
});