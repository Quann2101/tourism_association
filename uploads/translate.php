<div id="google_translate_element" style="display:none"></div>

<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement(
        { pageLanguage: 'vi' },
        'google_translate_element'
    );
}

function doGTranslate(langPair){

    var lang = langPair.split('|')[1];

    var interval = setInterval(function(){

        var select = document.querySelector('.goog-te-combo');

        if(select){

            select.value = lang;
            select.dispatchEvent(new Event('change'));

            clearInterval(interval);
        }

    },500);
}
</script>

<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>