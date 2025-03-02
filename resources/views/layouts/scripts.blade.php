@auth
    <script type="text/javascript" src="/js/tinymce/tinymce.min.js"></script>
    <script type="text/javascript" src="/js/tinymce/ar.js"></script>
@endauth
<script>
    @if(auth()->check())
    var temp_file_selector = document.getElementById('temp_file_selector') !== null ? document.getElementById('temp_file_selector').value : null;

    tinymce.init({
        selector: '.editor, #editor', // Target elements with class .editor or ID #editor
        plugins: 'advlist image media autolink code codesample directionality table wordcount quickbars link lists emoticons textcolor colorpicker contextmenu autolink', // Add 'emoticons' plugin
        toolbar: 'emoticons | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | codesample code| forecolor backcolor', // Add emoji button to the toolbar
        images_upload_url: "{{route('admin.upload.image',['_token' => csrf_token() ])}}&temp_file_selector=" + temp_file_selector,
        file_picker_types: 'file image media',
        image_caption: true,
        image_dimensions: true,
        directionality: 'rtl', // Right-to-left text direction
        language: 'ar', // Arabic language
        quickbars_selection_toolbar: 'bold italic | h1 h2 h3 h4 h5 h6 | formatselect | quicklink blockquote | numlist bullist',
        entity_encoding: "raw",
        verify_html: false,
        object_resizing: 'img',
        textcolor_map: [
            "000000", "Black",
            "FFFFFF", "White",
            "FFFF00", "Yellow",
            "FF0000", "Red",
            "00FF00", "Green",
            "0000FF", "Blue",
            "800080", "Purple",
            "FFC0CB", "Pink",
            "808080", "Gray",
            "C0C0C0", "Silver",
            "FFA500", "Orange",
            "FFD700", "Gold",
            "008000", "Green",
            "000080", "Navy",
            "800000", "Maroon",
            "FF00FF", "Fuchsia",
            "FFC0CB", "Pink",
            "808080", "Gray",
            "C0C0C0", "Silver",
            "FFA500", "Orange",
            "FFD700", "Gold",
            "008000", "Green",
            "000080", "Navy",
            "800000", "Maroon",
            "FF00FF", "Fuchsia",
        ],
        emoticons_database: 'emojis', // Use the default emoji database
        emoticons_append: {
            custom_emojis: {
                name: 'Custom Emojis', // Optional: Add custom emojis
                emojis: [
                    {code: '😊', desc: 'Smiling Face'},
                    {code: '❤️', desc: 'Heart'},
                    {code: '🚀', desc: 'Rocket'},
                    {code: '🌟', desc: 'Star'},
                    {code: '🎉', desc: 'Party'},
                    {code: '🌈', desc: 'Rainbow'},
                    {code: '🌺', desc: 'Cherry Blossom'},
                    {code: '🌳', desc: 'Pine Tree'},
                    {code: '🌴', desc: 'Palm Tree'},
                    {code: '🌵', desc: 'Cactus'},
                    {code: '🌷', desc: 'Tulip'},
                    {code: '🌸', desc: 'Rose'},
                    {code: '🌹', desc: 'Lily'},
                    {code: '🌺', desc: 'Cherry Blossom'},
                    {code: '🌻', desc: 'Sunflower'},
                    {code: '🌼', desc: 'Blossom'},
                    {code: '🌽', desc: 'Ear of Corn'},
                    {code: '🌾', desc: 'Sheaf of Rice'},
                    {code: '🌿', desc: 'Herb'},
                    {code: '🍀', desc: 'Four Leaf Clover'},
                    {code: '🍁', desc: 'Maple Leaf'},
                    {code: '🍂', desc: 'Falling Leaf'},
                    {code: '🍃', desc: 'Leaf Fluttering in Wind'},
                    {code: '🍄', desc: 'Mushroom'},
                    {code: '🍅', desc: 'Tomato'},
                    {code: '🍆', desc: 'Eggplant'},
                    {code: '🍇', desc: 'Grapes'},
                    {code: '🍈', desc: 'Watermelon'},
                    {code: '🍉', desc: 'Tangerine'},
                    {code: '🍊', desc: 'Orange'},
                    {code: '🍋', desc: 'Lemon'},
                    {code: '🍌', desc: 'Banana'},
                    {code: '🍍', desc: 'Pineapple'},
                    {code: '🍎', desc: 'Red Apple'},
                    {code: '🍏', desc: 'Green Apple'},
                    {code: '🍐', desc: 'Pear'},
                    {code: '🍑', desc: 'Peach'},
                    {code: '🍒', desc: 'Cherries'},
                    {code: '🍓', desc: 'Strawberry'},
                ]
            }
        }
    });
    @else
    /* Guest Js */


    @endif

</script>
<script type="module">
    // Create a multi file upload component
    const ponds = document.querySelectorAll('.filepond');

    // Loop through each element and create a FilePond instance
    ponds.forEach(pondElement => {
        FilePond.create(pondElement, {
            multiple: true, // Allow multiple files
            //name: 'filepond' ,// Set the name attribute for the input field
            allowReorder: true,
            storeAsFile: true,
            onreorderfiles: (files) => {
                var reordered = files.map(file => file);
                //console.log(reordered);
            }
        });
    });
    /*
    const pond = FilePond.create(document.querySelectorAll('.filepond'),{
        multiple: true,
        name: 'filepond'
    });*/

    toastr.options = {"positionClass": "toast-top-left"};
    @if($errors->any())
    @foreach($errors->all() as $error)
    toastr.info("{{ $error }}");
    @endforeach
    @endif
</script>
<script src="{{ asset('site/assets/js/lib/intlTelInput.js') }}"></script>
