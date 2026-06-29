$('#block').on('change', function () {
    let selectedBlock = $(this).val();
    if (selectedBlock) {
        $.ajax({
            type: 'POST',
            url: '', // or same page if you're keeping all-in-one
            data: { block: selectedBlock },
            success: function (response) {
                $('#slot').html(response);
            }
        });
    } else {z
        $('#slot').html('<option value="">Select Slot</option>');
    }
});
