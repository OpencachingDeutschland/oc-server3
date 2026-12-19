<?php
$cacheID = isset($_REQUEST['cacheid']) ? (int)$_REQUEST['cacheid'] : 0;
$lang = str_replace('_', '-', strtolower($_REQUEST['lang'] ?? 'de'));
?>
tinymce.init({
    selector: 'textarea:not(.mceNoEditor)',
    license_key: 'gpl',
    language: '<?= htmlspecialchars($lang) ?>',
	language_url: 'resource2/tinymce/langs/<?= $lang ?>.js',
    skin_url: 'resource2/tinymce/skins/ui/oxide',

    // define used plugins
    plugins: 'emoticons insertdatetime table link image lists charmap autolink',

    // de-/activate menu bar
    menubar: false,

    // define content of tool bars
	toolbar: [
		'undo redo | cut copy removeformat | link unlink image | hr | fontfamily fontsize',
		'bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | table | insertdatetime | forecolor backcolor | charmap emoticons',
		'visualchars'
	],
	table_toolbar: 'tableprops tablerowprops tablecellprops | tableinsertrowbefore tableinsertrowafter tabledeleterow | tableinsertcolbefore tableinsertcolafter tabledeletecol | tablemergecells tablesplitcells | tabledelete',

    // define available font types and sizes
    font_family_formats: 'Arial=arial, helvetica, sans-serif; Georgia=georgia, serif;' +
                         'Verdana=verdana, geneva, sans-serif; Courier=courier, courier-new, monospace;' +
                         'Times=times, times-new-roman, serif',
    font_size_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',

    // set default font type and size
    content_style: 'body { font-family: Arial, sans-serif; font-size: 12pt; }',   

    // define default menu (mouse right click): false (native menu), true (TinyMCE menu)
    contextmenu: false,

    // define default format for date/time and possible other options
    insertdatetime_dateformat: '%d.%m.%Y',
    insertdatetime_timeformat: '%H:%M:%S',
	insertdatetime_formats: [
		'%d.%m.%Y',
		'%Y-%m-%d',
		'%m/%d/%Y',
		'%a, %d. %B %Y',
		'%H:%M:%S'
	],

    // Link target for links, like 'same window' or 'new window'
    link_default_target: '_blank',

    // define if text area can be resized: true (only vertical), false (none), 'both' (both directions)
    resize: 'both',

    setup: function(editor) {
        editor.on('init', postEditorInit);
    },
    content_css: 'resource2/tinymce/config/content.css',

    // integrate image upload option
    file_picker_types: 'image',
    file_picker_callback: function(callback, value, meta) {
        window.open(
            '../../../../imagebrowser.php?cacheid=<?= $cacheID ?>',
            '',
            'width=450,height=550,menubar=no,scrollbars=yes,status=no,location=no,resizable=yes'
        );
        // imagebrowser.php muss nach dem Auswählen callback(url) aufrufen
        // -> siehe unten
    },
});

// imagebrowser.php muss diese Funktion aufrufen, um die URL zurückzugeben:
window.tinymceFilePickerCallback = function(url) {
    // Wird von imagebrowser.php via window.opener aufgerufen
};