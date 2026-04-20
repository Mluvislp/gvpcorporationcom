<div class="gcse-searchbox-only"
     data-cr="countryGX"
     data-enableAutoComplete="true"
     data-queryParameterName="q"
     data-autoCompleteValidLanguages="en"
     data-resultsUrl="{{config('app.url')}}/faq/search">
</div>
<script>
    commands.push(function () {
        let watchCss = setInterval(function () {
            let inputHeaderSearch = $('.search-box-wrapper  input.gsc-input');
            if (inputHeaderSearch.length > 0) {
                inputHeaderSearch.attr('placeholder', "Type your keywords...");
            }
            clearInterval(watchCss);
        }, 500);
        let reRenderGsceBox = setInterval(function () {
            $('td.gsc-search-button').insertBefore($('.gsc-search-box > table > tbody > tr > .gsc-input'));
            clearInterval(reRenderGsceBox);
        }, 300);
    });
</script>