jQuery(document).ready(function($) {
    // Initialize WordPress color picker for all elements with class 'epic-optimize-color-picker'
    $('.epic-optimize-color-picker').wpColorPicker();

    // Media Uploader for logo
    $(document).on('click', '.epic-optimize-upload-button', function(e) {
        e.preventDefault();

        var button = $(this);
        var targetField = $('#' + button.data('target-field'));
        var frame;

        // If the media frame already exists, reopen it.
        if (frame) {
            frame.open();
            return;
        }

        // Create a new media frame
        frame = wp.media({
            title: 'Select or Upload Company Logo',
            button: {
                text: 'Use this image'
            },
            multiple: false // Set to true to allow multiple files to be selected
        });

        // When an image is selected in the media frame...
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            targetField.val(attachment.url); // Set the URL to the input field
            // Optionally, show a preview
            var previewContainer = targetField.closest('td').find('.epic-optimize-image-preview');
            if (previewContainer.length) {
                previewContainer.html('<img src="' + attachment.url + '" style="max-width:150px; height:auto;" />');
            } else {
                targetField.closest('td').append('<div class="epic-optimize-image-preview" style="margin-top:10px;"><img src="' + attachment.url + '" style="max-width:150px; height:auto;" /></div>');
            }
        });

        // Open the media frame
        frame.open();
    });
});